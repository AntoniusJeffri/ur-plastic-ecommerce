@extends('layouts.user')
@section('title', 'Pembayaran Berhasil')
@section('content')
<div class="page-header" style="background:var(--success)"><div class="container"><h1 style="text-align:center">Pembayaran Berhasil</h1></div></div>
<div class="container" style="padding:60px 24px;max-width:600px">
    <div class="ur-card" style="text-align:center;padding:50px 40px">
        <div style="width:100px;height:100px;background:var(--success);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 30px;color:#fff;font-size:50px;animation:scaleIn 0.5s ease">
            <i class="fas fa-check"></i>
        </div>
        <h2 style="font-size:28px;font-weight:700;margin-bottom:10px">Terima Kasih!</h2>
        <p style="color:var(--text-muted);margin-bottom:40px;font-size:15px">Pesanan Anda telah berhasil dibayar dan sedang diproses.</p>

        <div style="text-align:left;background:var(--bg-light);border-radius:12px;padding:24px;margin-bottom:40px">
            <div style="display:flex;justify-content:space-between;margin-bottom:12px;border-bottom:1px solid var(--border);padding-bottom:12px">
                <span style="color:var(--text-muted)">Nomor Invoice</span>
                <strong style="color:var(--text-dark)">{{ $order->invoice_number }}</strong>
            </div>
            <div style="display:flex;justify-content:space-between;margin-bottom:12px;border-bottom:1px solid var(--border);padding-bottom:12px">
                <span style="color:var(--text-muted)">Nama</span>
                <strong style="color:var(--text-dark)">{{ $order->recipient_name }}</strong>
            </div>
            <div style="display:flex;justify-content:space-between;margin-bottom:12px;border-bottom:1px solid var(--border);padding-bottom:12px">
                <span style="color:var(--text-muted)">Metode Pembayaran</span>
                <strong style="color:var(--text-dark)">{{ $order->payment_method_label }}</strong>
            </div>
            <div style="display:flex;justify-content:space-between">
                <span style="color:var(--text-muted)">Total Pembayaran</span>
                <strong style="color:var(--primary);font-size:18px">Rp {{ number_format($order->total,0,',','.') }}</strong>
            </div>
        </div>

        <div style="display:flex;gap:16px;justify-content:center">
            <a href="/" class="btn-outline-ur">Kembali ke Beranda</a>
            <a href="/orders" class="btn-primary-ur">Lihat Pesanan Saya</a>
        </div>
    </div>
</div>
<style>@keyframes scaleIn{0%{transform:scale(0)}80%{transform:scale(1.1)}100%{transform:scale(1)}}</style>
@endsection
