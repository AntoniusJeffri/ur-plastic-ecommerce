<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderPayment;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        app(OrderPayment::class)->expireDueOrders(auth()->id());
        $query = Order::where('user_id', auth()->id())
            ->with('items.product.images')->withCount('reviews');

        if ($request->has('period')) {
            switch ($request->period) {
                case '7days':
                    $query->where('created_at', '>=', now()->subDays(7));
                    break;
                case '30days':
                    $query->where('created_at', '>=', now()->subDays(30));
                    break;
                case '1month':
                    $query->where('created_at', '>=', now()->subMonth());
                    break;
            }
        }

        $orders = $query->latest()->paginate(10);

        return view('user.orders.index', compact('orders'));
    }
}
