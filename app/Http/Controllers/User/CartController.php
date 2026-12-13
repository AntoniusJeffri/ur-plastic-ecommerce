<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function __construct(private OrderPayment $payments)
    {
    }

    public function index()
    {
        $this->payments->expireDueOrders();

        $cartItems = Cart::where('user_id', auth()->id())
            ->with(['product.primaryImage', 'variant'])
            ->get();

        $subtotal = $cartItems->sum('subtotal');

        return view('user.cart.index', compact('cartItems', 'subtotal'));
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $this->payments->expireDueOrders();
        $cartCount = DB::transaction(function () use ($data) {
            $user = User::lockForUpdate()->findOrFail(auth()->id());
            $product = Product::withCount('variants')->findOrFail($data['product_id']);
            $variantId = isset($data['variant_id']) ? (int) $data['variant_id'] : null;
            $items = $user->carts()->where('product_id', $product->id)->with('variant')->get();
            $item = $items->first(fn (Cart $row) => $row->variant_id === $variantId);
            if (!$item) {
                $item = $user->carts()->make(['product_id' => $product->id, 'variant_id' => $variantId, 'quantity' => 0]);
                $items->push($item);
            }

            $variant = $variantId === null ? null : $product->variants()->find($variantId);
            if ($variantId !== null && !$variant) {
                throw ValidationException::withMessages(['variant_id' => 'Varian tidak tersedia untuk produk ini.']);
            }
            $item->setRelation('variant', $variant);
            $item->quantity += $data['quantity'];
            $items->each(fn (Cart $row) => $row->setRelation('product', $product));
            Cart::validateQuantities($items);
            $item->save();

            return $user->carts()->count();
        }, 3);

        return response()->json([
            'success' => true,
            'message' => 'Produk berhasil ditambahkan ke keranjang',
            'cart_count' => $cartCount,
        ]);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate(['quantity' => 'required|integer|min:1']);
        $this->payments->expireDueOrders();

        return DB::transaction(function () use ($id, $data) {
            $user = User::lockForUpdate()->findOrFail(auth()->id());
            $items = $user->carts()->with(['product' => fn ($query) => $query->withCount('variants'), 'variant'])->get();
            $cart = $items->find($id);
            abort_unless($cart, 404);
            $cart->quantity = $data['quantity'];
            Cart::validateQuantities($items->where('product_id', $cart->product_id));
            $cart->save();

            return response()->json([
                'success' => true,
                'item_subtotal' => $cart->subtotal,
                'total' => $items->sum('subtotal'),
            ]);
        }, 3);
    }

    public function destroy($id)
    {
        return DB::transaction(function () use ($id) {
            $user = User::lockForUpdate()->findOrFail(auth()->id());
            $user->carts()->whereKey($id)->delete();
            $cartItems = $user->carts()->with('product', 'variant')->get();

            return response()->json([
                'success' => true,
                'total' => $cartItems->sum('subtotal'),
                'cart_count' => $cartItems->count(),
            ]);
        }, 3);
    }

    public function count()
    {
        $count = Cart::where('user_id', auth()->id())->count();
        return response()->json(['count' => $count]);
    }
}
