@extends('layouts.user')
@section('title', 'Virtual Account Pembayaran')
@section('content')
<div class="page-header" style="background:var(--primary)"><div class="container"><h1 style="text-align:center">{{ $order->payment_method_label }}</h1></div></div>
<div class="container" style="padding:60px 24px;max-width:600px">
    <div class="ur-card" style="text-align:center;padding:40px">
        @if($order->payment_expires_at)
        <h3 style="color:var(--text-muted);font-weight:500;margin-bottom:12px">Selesaikan pembayaran dalam waktu</h3>
        <div class="payment-timer" id="timer" data-seconds="{{ max(0, $order->payment_expires_at->timestamp - now()->timestamp) }}"></div>
        @endif
        
        <div style="margin:40px 0;padding:20px;background:var(--bg-light);border-radius:12px">
            <div style="color:var(--text-muted);font-size:14px;margin-bottom:8px">Nomor Virtual Account</div>
            <div style="font-size:32px;font-weight:800;letter-spacing:2px;color:var(--text-dark);margin-bottom:12px">8923 7482 9493 048</div>
            <button class="btn-outline-ur" onclick="navigator.clipboard.writeText('892374829493048');showToast('Disalin ke clipboard')"><i class="fas fa-copy"></i> Salin Nomor</button>
        </div>

        <div style="display:flex;justify-content:space-between;border-bottom:1px solid var(--border);padding-bottom:16px;margin-bottom:16px">
            <span style="color:var(--text-muted)">Total Tagihan</span>
            <strong style="font-size:18px;color:var(--primary)">Rp {{ number_format($order->total,0,',','.') }}</strong>
        </div>

        <div style="text-align:left;margin-bottom:30px">
            <h4 style="font-size:15px;margin-bottom:12px">Cara Pembayaran Mobile Banking</h4>
            <ol style="padding-left:20px;font-size:14px;color:var(--text-muted);line-height:1.6">
                <li>Buka aplikasi Mobile Banking Anda</li>
                <li>Pilih menu Transfer > Virtual Account</li>
                <li>Masukkan nomor Virtual Account di atas</li>
                <li>Pastikan nominal tagihan sesuai</li>
                <li>Masukkan PIN untuk menyelesaikan transaksi</li>
            </ol>
        </div>

        <div style="display:flex;gap:16px">
            <form action="/payment/cancel/{{ $order->id }}" id="cancelPaymentForm" data-expiry-url="{{ route('payment.va', $order->id) }}" method="POST" style="flex:1">@csrf<button type="submit" class="btn-outline-ur" style="width:100%;color:var(--danger);border-color:var(--danger)">Batalkan</button></form>
            <form action="/payment/simulate/{{ $order->id }}" method="POST" style="flex:1">@csrf<button type="submit" class="btn-primary-ur" style="width:100%;justify-content:center">Saya Sudah Bayar</button></form>
        </div>
    </div>
</div>
@include('user.checkout.payment-timer')
@endsection
