<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function create(Request $request)
    {
        $order = Order::where('user_id', auth()->id())
            ->awaitingReview()->findOrFail($request->order_id);

        $product = $order->items()->with('product.images')->orderBy('id')->first()?->product;
        abort_unless($product, 404);

        return view('user.reviews.create', compact('order', 'product'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|between:1,5',
            'comment' => 'required|string',
        ]);

        DB::transaction(function () use ($data) {
            $order = Order::where('user_id', auth()->id())->lockForUpdate()->findOrFail($data['order_id']);
            abort_unless($order->payment_status === 'paid' && $order->order_status === 'delivered' && !$order->reviews()->exists(), 404);
            $item = $order->items()->orderBy('id')->first();
            abort_unless($item && $item->product_id === (int) $data['product_id'], 404);

            $product = Product::lockForUpdate()->findOrFail($item->product_id);
            $order->reviews()->create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'rating' => $data['rating'],
                'comment' => $data['comment'],
            ]);
            $product->update([
                'rating_avg' => $product->reviews()->avg('rating'),
                'rating_count' => $product->reviews()->count(),
            ]);
        }, 3);

        return redirect('/orders')->with('success', 'Review berhasil dikirim!');
    }
}
