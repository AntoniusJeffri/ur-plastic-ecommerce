<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Promo;
use App\Models\User;
use App\Services\OrderPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function __construct(private OrderPayment $payments)
    {
    }

    public function shipping()
    {
        $this->payments->expireDueOrders();
        $cartItems = $this->cartItems();
        if ($cartItems->isEmpty()) {
            return $this->emptyCart();
        }

        $subtotal = $cartItems->sum('subtotal');
        $checkout = session('checkout', []);

        return view('user.checkout.shipping', compact('cartItems', 'subtotal', 'checkout'));
    }

    public function storeShipping(Request $request)
    {
        if ($this->cartItems()->isEmpty()) {
            return $this->emptyCart();
        }

        $shippingCosts = ['jnt' => 15000, 'jne' => 10000, 'sicepat' => 25000];
        $shipping = $request->validate([
            'recipient_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'postal_code' => 'required|string|max:10',
            'company' => 'nullable|string|max:255',
            'shipping_method' => 'required|in:'.implode(',', array_keys($shippingCosts)),
        ]);

        session([
            'checkout.shipping' => $shipping,
            'checkout.shipping_cost' => $shippingCosts[$shipping['shipping_method']],
        ]);

        return redirect('/checkout/notes');
    }

    public function notes()
    {
        $cartItems = $this->cartItems();
        if ($cartItems->isEmpty()) {
            return $this->emptyCart();
        }
        if (!session('checkout.shipping')) {
            return redirect('/checkout/shipping');
        }

        $subtotal = $cartItems->sum('subtotal');
        $checkout = session('checkout', []);
        $shippingCost = $checkout['shipping_cost'];
        $promo = $this->validPromo($checkout['promo_code'] ?? null, $subtotal);
        $discountAmount = $promo ? $promo->calculateDiscount($subtotal) : 0;

        return view('user.checkout.notes', compact('cartItems', 'subtotal', 'shippingCost', 'checkout', 'discountAmount'));
    }

    public function storeNotes(Request $request)
    {
        $cartItems = $this->cartItems();
        if ($cartItems->isEmpty()) {
            return $this->emptyCart();
        }
        if (!session('checkout.shipping')) {
            return redirect('/checkout/shipping');
        }

        $data = $request->validate([
            'special_note' => 'nullable|string',
            'promo_code' => 'nullable|string|max:50',
        ]);
        $code = $data['promo_code'] ?? null;
        $promo = $this->validPromo($code, $cartItems->sum('subtotal'));
        session([
            'checkout.special_note' => $data['special_note'] ?? null,
            'checkout.promo_code' => $promo->code ?? null,
        ]);

        if ($code && !$promo) {
            return back()->withErrors(['promo_code' => 'Kode promo tidak berlaku.'])->withInput();
        }

        return redirect('/checkout/payment');
    }

    public function checkPromo(Request $request)
    {
        $data = $request->validate(['code' => 'required|string|max:50']);
        $cartItems = $this->cartItems();
        $subtotal = $cartItems->sum('subtotal');
        $promo = $cartItems->isNotEmpty() ? $this->validPromo($data['code'], $subtotal) : null;

        if (!$promo) {
            return response()->json(['valid' => false, 'message' => 'Kode promo tidak berlaku.']);
        }

        return response()->json([
            'valid' => true,
            'message' => "Kode promo: {$promo->code} — {$promo->description}",
            'discount' => $promo->calculateDiscount($subtotal),
            'discount_type' => $promo->discount_type,
            'discount_value' => $promo->discount_value,
        ]);
    }

    public function payment()
    {
        $cartItems = $this->cartItems();
        if ($cartItems->isEmpty()) {
            return $this->emptyCart();
        }
        if (!session('checkout.shipping')) {
            return redirect('/checkout/shipping');
        }

        $subtotal = $cartItems->sum('subtotal');
        $checkout = session('checkout', []);
        $shippingCost = $checkout['shipping_cost'];
        $promo = $this->validPromo($checkout['promo_code'] ?? null, $subtotal);
        if (!empty($checkout['promo_code']) && !$promo) {
            return $this->invalidPromo();
        }
        $discountAmount = $promo ? $promo->calculateDiscount($subtotal) : 0;
        $total = $subtotal + $shippingCost - $discountAmount;

        return view('user.checkout.payment', compact('cartItems', 'subtotal', 'shippingCost', 'discountAmount', 'total', 'checkout'));
    }

    public function storePayment(Request $request)
    {
        $this->payments->expireDueOrders();
        $checkout = session('checkout', []);
        if ($this->cartItems()->isEmpty()) {
            return $this->emptyCart();
        }
        if (empty($checkout['shipping'])) {
            return redirect('/checkout/shipping');
        }
        $data = $request->validate(['payment_method' => 'required|in:bca_va,bri_va,cimb_va,mandiri_va,qris']);

        try {
            $order = DB::transaction(function () use ($data, $checkout) {
                $user = User::lockForUpdate()->findOrFail(auth()->id());
                $items = $user->carts()->orderBy('id')->get();
                if ($items->isEmpty()) {
                    return null;
                }

                $products = Product::withCount('variants')->whereKey($items->pluck('product_id')->unique()->all())
                    ->orderBy('id')->lockForUpdate()->get()->keyBy('id');
                $variants = ProductVariant::whereKey($items->pluck('variant_id')->filter()->unique()->all())
                    ->orderBy('id')->lockForUpdate()->get()->keyBy('id');

                foreach ($items as $item) {
                    $item->setRelation('product', $products->get($item->product_id));
                    $item->setRelation('variant', $variants->get($item->variant_id));
                }
                Cart::validateQuantities($items);
                $subtotal = round($items->sum('subtotal'), 2);
                $shippingCost = $checkout['shipping_cost'];
                $promo = $this->validPromo($checkout['promo_code'] ?? null, $subtotal, true);

                if (!empty($checkout['promo_code']) && !$promo) {
                    throw ValidationException::withMessages(['promo_code' => 'Kode promo tidak berlaku.']);
                }
                $discount = $promo ? $promo->calculateDiscount($subtotal) : 0;

                $order = $user->orders()->create($checkout['shipping'] + [
                    'order_number' => (string) Str::uuid(),
                    'shipping_cost' => $shippingCost,
                    'subtotal' => $subtotal,
                    'discount_amount' => $discount,
                    'total' => round($subtotal + $shippingCost - $discount, 2),
                    'promo_code' => $promo->code ?? null,
                    'reserved_promo_id' => $promo->id ?? null,
                    'special_note' => $checkout['special_note'] ?? null,
                    'payment_method' => $data['payment_method'],
                    'payment_expires_at' => now()->addMinutes(10),
                ]);
                $reference = $order->created_at->format('Ymd').'-'.str_pad($order->id, 4, '0', STR_PAD_LEFT);
                $order->update(['order_number' => 'UR-'.$reference, 'invoice_number' => 'INV-'.$reference]);

                foreach ($items as $item) {
                    $order->items()->create([
                        'product_id' => $item->product_id,
                        'variant_id' => $item->variant_id,
                        'product_name' => $item->product->name,
                        'variant_name' => $item->variant->color_name ?? null,
                        'price' => $item->unit_price,
                        'quantity' => $item->quantity,
                        'subtotal' => $item->subtotal,
                    ]);
                    $item->product->decrement('stock', $item->quantity);
                    $item->variant?->decrement('stock', $item->quantity);
                }

                $promo?->increment('used_count');
                $user->carts()->whereKey($items->modelKeys())->delete();
                $this->notify($order, 'Pesanan Baru Dibuat', "Pesanan {$order->order_number} berhasil dibuat. Silahkan lakukan pembayaran.");

                return $order;
            }, 3);
        } catch (ValidationException $exception) {
            if (isset($exception->errors()['promo_code'])) {
                return $this->invalidPromo();
            }

            return redirect('/cart')->with('error', $exception->validator->errors()->first());
        }

        if (!$order) {
            return $this->emptyCart();
        }

        session()->forget('checkout');
        $route = $data['payment_method'] === 'qris' ? 'payment.qris' : 'payment.va';

        return redirect()->route($route, $order->id);
    }

    public function qrisPayment($orderId)
    {
        return $this->showPayment($orderId, 'qris');
    }

    public function vaPayment($orderId)
    {
        return $this->showPayment($orderId, 'va');
    }

    public function simulatePayment($orderId)
    {
        $order = $this->updatePayment($orderId, function (Order $order) {
            $this->payments->confirm($order);
            $this->notify($order, 'Pembayaran Berhasil', "Pembayaran untuk pesanan {$order->order_number} berhasil dikonfirmasi.");
        });

        return $order->payment_status === 'paid'
            ? redirect()->route('payment.success', $order->id)
            : redirect('/orders')->with('error', 'Pesanan ini sudah dibatalkan atau kedaluwarsa.');
    }

    public function cancelPayment($orderId)
    {
        $order = $this->updatePayment($orderId, fn (Order $order) => $this->payments->cancel($order));

        if ($order->payment_status === 'paid') {
            return redirect('/orders')->with('error', 'Pesanan yang sudah dibayar tidak dapat dibatalkan di halaman ini.');
        }
        if ($order->payment_status === 'expired') {
            return redirect('/orders')->with('error', 'Waktu pembayaran habis. Pesanan dibatalkan.');
        }

        return redirect('/orders')->with('success', 'Pembayaran dibatalkan.');
    }

    public function success($orderId)
    {
        $order = $this->updatePayment($orderId, fn () => null);
        if ($order->payment_status !== 'paid') {
            return redirect('/orders');
        }

        return view('user.checkout.success', compact('order'));
    }

    private function showPayment($orderId, string $method)
    {
        $order = $this->updatePayment($orderId, fn () => null);
        if ($order->payment_status === 'paid') {
            return redirect()->route('payment.success', $order->id);
        }
        if (!$order->awaiting_payment) {
            return redirect('/orders')->with('error', 'Pesanan ini sudah dibatalkan atau kedaluwarsa.');
        }

        $expectedMethod = $order->payment_method === 'qris' ? 'qris' : 'va';
        if ($method !== $expectedMethod) {
            return redirect()->route('payment.'.$expectedMethod, $order->id);
        }

        return view('user.checkout.'.$method, compact('order'));
    }

    private function updatePayment($orderId, callable $update): Order
    {
        return DB::transaction(function () use ($orderId, $update) {
            $order = Order::where('user_id', auth()->id())->lockForUpdate()->findOrFail($orderId);
            $this->payments->expire($order);
            if ($order->awaiting_payment) {
                $update($order);
            }

            return $order;
        }, 3);
    }

    private function cartItems()
    {
        return Cart::where('user_id', auth()->id())->with('product.primaryImage', 'variant')->get();
    }

    private function validPromo(?string $code, float $subtotal, bool $lock = false): ?Promo
    {
        if (!$code) {
            return null;
        }

        $promo = Promo::where('code', strtoupper(trim($code)))->when($lock, fn ($query) => $query->lockForUpdate())->first();

        return $promo && $promo->isValid($subtotal) ? $promo : null;
    }

    private function emptyCart()
    {
        session()->forget('checkout');

        return redirect('/cart')->with('error', 'Keranjang belanja kosong.');
    }

    private function invalidPromo()
    {
        session()->forget('checkout.promo_code');

        return redirect('/checkout/notes')->with('error', 'Kode promo tidak berlaku. Periksa kembali total pesanan.');
    }

    private function notify(Order $order, string $title, string $message): void
    {
        Notification::create([
            'user_id' => $order->user_id,
            'title' => $title,
            'message' => $message,
            'type' => 'orders',
            'related_id' => $order->id,
        ]);
    }
}
