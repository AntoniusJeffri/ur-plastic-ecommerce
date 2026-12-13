<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Promo;
use Illuminate\Support\Facades\DB;

class OrderPayment
{
    // Call these transitions with the order row locked inside a transaction.
    public function confirm(Order $order, string $status = 'confirmed'): void
    {
        if ($order->payment_expires_at) {
            foreach ($order->items()->orderBy('product_id')->get()->groupBy('product_id') as $id => $items) {
                Product::whereKey($id)->increment('sold_count', $items->sum('quantity'));
            }
        }

        $order->update(['payment_status' => 'paid', 'order_status' => $status, 'paid_at' => now()]);
    }

    public function cancel(Order $order, string $paymentStatus = 'failed'): void
    {
        // Older pending orders have no reservation marker, and may be seed data.
        if ($order->payment_expires_at) {
            $items = $order->items()->orderBy('product_id')->get();
            foreach ($items->groupBy('product_id') as $id => $productItems) {
                Product::whereKey($id)->increment('stock', $productItems->sum('quantity'));
            }
            foreach ($items->whereNotNull('variant_id')->sortBy('variant_id')->groupBy('variant_id') as $id => $variantItems) {
                ProductVariant::whereKey($id)->increment('stock', $variantItems->sum('quantity'));
            }
            if ($order->reserved_promo_id) {
                Promo::whereKey($order->reserved_promo_id)->where('used_count', '>', 0)->decrement('used_count');
            }
        }

        $order->update(['payment_status' => $paymentStatus, 'order_status' => 'cancelled']);
    }

    public function expire(Order $order): void
    {
        if ($order->payment_expired) {
            $this->cancel($order, 'expired');
        }
    }

    public function expireDueOrders(?int $userId = null): void
    {
        Order::awaitingPayment()->where('payment_expires_at', '<=', now())
            ->when($userId, fn ($query) => $query->where('user_id', $userId))
            ->select('id')->chunkById(100, function ($orders) {
                foreach ($orders as $candidate) {
                    DB::transaction(function () use ($candidate) {
                        $order = Order::lockForUpdate()->find($candidate->id);
                        if ($order) {
                            $this->expire($order);
                        }
                    }, 3);
                }
            });
    }
}
