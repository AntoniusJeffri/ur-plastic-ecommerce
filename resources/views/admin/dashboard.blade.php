@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
    <h1 style="font-size:24px;font-weight:700">Dashboard</h1>
    <div style="font-size:14px;color:var(--text-muted)"><i class="fas fa-calendar"></i> {{ now()->isoFormat('dddd, D MMMM Y') }}</div>
</div>

<div class="stat-cards">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-box"></i></div>
        <div class="stat-info"><h3>{{ $totalProducts }}</h3><p>Total Produk</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-shopping-bag"></i></div>
        <div class="stat-info"><h3>{{ $totalOrders }}</h3><p>Total Pesanan</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-users"></i></div>
        <div class="stat-info"><h3>{{ $totalUsers }}</h3><p>Pelanggan</p></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fas fa-wallet"></i></div>
        <div class="stat-info"><h3>Rp {{ number_format($monthlyRevenue/1000000, 1) }}M</h3><p>Pendapatan Bulan Ini</p></div>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:24px;margin-bottom:24px">
    <div class="ur-card" style="margin-bottom:0">
        <h3 style="font-size:16px;font-weight:700;margin-bottom:20px">Pesanan Terbaru</h3>
        <table class="ur-table">
            <thead><tr><th>Order ID</th><th>Pelanggan</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($recentOrders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->recipient_name }}</td>
                    <td style="font-weight:600">Rp {{ number_format($order->total,0,',','.') }}</td>
                    <td><span class="badge-status {{ $order->status_badge }}">{{ $order->status_label }}</span></td>
                    <td><a href="/admin/orders/{{ $order->id }}" class="btn-outline-ur" style="padding:4px 10px;font-size:12px">Detail</a></td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center">Belum ada pesanan</td></tr>
                @endforelse
            </tbody>
        </table>
        <div style="text-align:center;margin-top:16px"><a href="/admin/orders" style="color:var(--primary);font-size:13px;font-weight:600">Lihat Semua Pesanan</a></div>
    </div>
    
    <div class="ur-card" style="margin-bottom:0">
        <h3 style="font-size:16px;font-weight:700;margin-bottom:20px">Produk Terlaris</h3>
        <div style="display:flex;flex-direction:column;gap:16px">
            @foreach($topProducts as $idx => $prod)
            <div style="display:flex;align-items:center;gap:12px">
                <div style="width:24px;height:24px;border-radius:50%;background:{{ $idx<3?'var(--warning)':'var(--bg-light)' }};color:{{ $idx<3?'#fff':'var(--text-muted)' }};display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700">{{ $idx+1 }}</div>
                <img src="{{ $prod->primaryImage ? asset($prod->primaryImage->image_path) : 'https://placehold.co/40x40' }}" style="width:40px;height:40px;border-radius:8px;object-fit:cover">
                <div style="flex:1;min-width:0">
                    <div style="font-weight:600;font-size:13px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $prod->name }}</div>
                    <div style="font-size:12px;color:var(--text-muted)">{{ number_format($prod->sold_count) }} Terjual</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
