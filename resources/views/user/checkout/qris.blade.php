@extends('layouts.user')
@section('title', 'Pembayaran QRIS')
@section('content')
<div class="page-header" style="background:var(--primary)"><div class="container"><h1 style="text-align:center">Pembayaran QRIS</h1></div></div>
<div class="container" style="padding:60px 24px;max-width:500px">
    <div class="ur-card" style="text-align:center;padding:40px">
        <img src="https://upload.wikimedia.org/wikipedia/commons/a/a2/Logo_QRIS.svg" style="height:30px;margin-bottom:20px">
        @if($order->payment_expires_at)
        <h3 style="color:var(--text-muted);font-weight:500;margin-bottom:12px;font-size:15px">Selesaikan pembayaran dalam waktu</h3>
        <div class="payment-timer" id="timer" data-seconds="{{ max(0, $order->payment_expires_at->timestamp - now()->timestamp) }}" style="font-size:36px;margin:10px 0 30px"></div>
        @endif
        
        <div style="margin-bottom:30px;padding:20px;border:2px dashed var(--border);border-radius:16px;display:inline-block">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=URPLASTIC{{ $order->order_number }}" alt="QR Code" style="width:250px;height:250px">
        </div>

        <div style="font-size:24px;font-weight:800;color:var(--primary);margin-bottom:30px">Rp {{ number_format($order->total,0,',','.') }}</div>

        <div style="display:flex;gap:16px">
            <form action="/payment/cancel/{{ $order->id }}" id="cancelPaymentForm" data-expiry-url="{{ route('payment.qris', $order->id) }}" method="POST" style="flex:1">@csrf<button type="submit" class="btn-outline-ur" style="width:100%;color:var(--danger);border-color:var(--danger)">Batalkan</button></form>
            <form action="/payment/simulate/{{ $order->id }}" method="POST" style="flex:1">@csrf<button type="submit" class="btn-primary-ur" style="width:100%;justify-content:center">Saya Sudah Bayar</button></form>
        </div>
    </div>
</div>
@include('user.checkout.payment-timer')
@endsection
