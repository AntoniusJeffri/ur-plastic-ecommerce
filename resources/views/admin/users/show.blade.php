@extends('layouts.admin')
@section('title', 'Profil ' . $user->full_name)
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
    <div style="display:flex;align-items:center;gap:16px">
        <a href="/admin/users" class="btn-outline-ur" style="padding:8px 12px"><i class="fas fa-arrow-left"></i></a>
        <h1 style="font-size:24px;font-weight:700">Profil Pelanggan</h1>
    </div>
</div>

<div class="content-layout" style="padding:0">
    <aside>
        <div class="ur-card" style="text-align:center">
            <img src="{{ $user->avatar ? asset($user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($user->full_name) }}" style="width:120px;height:120px;border-radius:50%;margin-bottom:16px">
            <h2 style="font-size:20px;font-weight:700">{{ $user->full_name }}</h2>
            <p style="color:var(--text-muted);font-size:14px;margin-bottom:20px">Pelanggan sejak {{ $user->created_at->format('d M Y') }}</p>
            
            <div style="text-align:left;border-top:1px solid var(--border);padding-top:20px;font-size:14px">
                <div style="margin-bottom:12px"><i class="fas fa-envelope" style="width:24px;color:var(--text-muted)"></i> {{ $user->email }}</div>
                <div style="margin-bottom:12px"><i class="fas fa-phone" style="width:24px;color:var(--text-muted)"></i> {{ $user->phone ?? '-' }}</div>
                <div style="margin-bottom:12px"><i class="fas fa-map-marker-alt" style="width:24px;color:var(--text-muted)"></i> {{ $user->province_city ?? '-' }}</div>
            </div>
        </div>
    </aside>
    
    <div class="main-content">
        <div class="stat-cards" style="grid-template-columns:1fr 1fr">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fas fa-shopping-bag"></i></div>
                <div class="stat-info"><h3>{{ $user->orders->count() }}</h3><p>Total Transaksi</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><i class="fas fa-wallet"></i></div>
                <div class="stat-info"><h3>Rp {{ number_format($user->orders->where('payment_status','paid')->sum('total'),0,',','.') }}</h3><p>Total Belanja</p></div>
            </div>
        </div>
        
        <div class="ur-card">
            <h3 style="font-size:18px;font-weight:700;margin-bottom:20px">Riwayat Transaksi</h3>
            <table class="ur-table">
                <thead><tr><th>Order ID</th><th>Tanggal</th><th>Item</th><th>Total</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($user->orders as $order)
                    <tr>
                        <td><a href="/admin/orders/{{ $order->id }}" style="color:var(--primary);font-weight:600">{{ $order->order_number }}</a></td>
                        <td>{{ $order->created_at->format('d/m/Y') }}</td>
                        <td>{{ $order->items->count() }} Item</td>
                        <td style="font-weight:600">Rp {{ number_format($order->total,0,',','.') }}</td>
                        <td><span class="badge-status {{ $order->status_badge }}">{{ $order->status_label }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center">Belum ada transaksi</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
