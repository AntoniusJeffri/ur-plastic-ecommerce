<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Notification;
use App\Services\OrderPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        app(OrderPayment::class)->expireDueOrders();
        $query = Order::with('user', 'items');
        if ($request->status) {
            $query->where('order_status', $request->status);
        }
        $orders = $query->latest()->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        app(OrderPayment::class)->expireDueOrders();
        $order = Order::with('user', 'items.product.images')->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, $id, OrderPayment $payments)
    {
        $data = $request->validate(['order_status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled']);
        $status = $data['order_status'];

        return DB::transaction(function () use ($id, $status, $payments) {
            $order = Order::lockForUpdate()->findOrFail($id);
            $payments->expire($order);

            if ($order->order_status === $status) {
                return back()->with('success', 'Status pesanan sudah sesuai.');
            }
            if ($order->order_status === 'cancelled') {
                return back()->with('error', 'Pesanan yang dibatalkan tidak dapat dibuka kembali.');
            }

            if ($order->awaiting_payment && $status === 'cancelled') {
                $payments->cancel($order);
            } elseif ($order->awaiting_payment && in_array($status, ['confirmed', 'processing'], true)) {
                $payments->confirm($order, $status);
            } elseif ($order->payment_status !== 'paid' && in_array($status, ['shipped', 'delivered'], true)) {
                return back()->with('error', 'Konfirmasi pembayaran sebelum mengirim atau menyelesaikan pesanan.');
            } else {
                $order->update(['order_status' => $status]);
            }

            Notification::create([
                'user_id' => $order->user_id,
                'title' => 'Status Pesanan Diperbarui',
                'message' => "Pesanan {$order->order_number} status: {$order->status_label}",
                'type' => $status === 'shipped' ? 'shipping' : 'orders',
                'related_id' => $order->id,
            ]);

            return back()->with('success', 'Status pesanan berhasil diperbarui.');
        }, 3);
    }
}
