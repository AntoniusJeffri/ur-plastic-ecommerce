@extends('layouts.admin')
@section('title', 'Manajemen Pesanan')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
    <h1 style="font-size:24px;font-weight:700">Manajemen Pesanan</h1>
</div>

<div class="ur-card">
    <div style="display:flex;justify-content:space-between;margin-bottom:20px;gap:16px;flex-wrap:wrap">
        <form style="display:flex;gap:10px;flex:1">
            <select name="status" class="form-control-ur" style="max-width:200px" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status')=='pending'?'selected':'' }}>Menunggu Pembayaran</option>
                <option value="processing" {{ request('status')=='processing'?'selected':'' }}>Diproses</option>
                <option value="shipped" {{ request('status')=='shipped'?'selected':'' }}>Dikirim</option>
                <option value="delivered" {{ request('status')=='delivered'?'selected':'' }}>Selesai</option>
                <option value="cancelled" {{ request('status')=='cancelled'?'selected':'' }}>Dibatalkan</option>
            </select>
            <div class="search-bar" style="flex:1;max-width:300px">
                <i class="fas fa-search"></i>
                <input type="text" name="q" placeholder="Cari Order ID / Nama" value="{{ request('q') }}">
            </div>
        </form>
    </div>

    <table class="ur-table">
        <thead>
            <tr>
                <th>Order Info</th>
                <th>Pelanggan</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td>
                    <div style="font-weight:600;color:var(--primary)">{{ $order->order_number }}</div>
                    <div style="font-size:12px;color:var(--text-muted)">{{ $order->items->count() }} Item</div>
                </td>
                <td>
                    <div style="font-weight:500">{{ $order->recipient_name }}</div>
                    <div style="font-size:12px;color:var(--text-muted)">{{ $order->city }}</div>
                </td>
                <td>{{ $order->created_at->format('d M Y, H:i') }}</td>
                <td style="font-weight:600">Rp {{ number_format($order->total,0,',','.') }}</td>
                <td>
                    <form action="/admin/orders/{{ $order->id }}/status" method="POST">
                        @csrf @method('PATCH')
                        <select name="order_status" class="badge-status {{ $order->status_badge }}" onchange="this.form.submit()" style="border:none;outline:none;cursor:pointer;appearance:none;padding-right:20px;background-image:url('data:image/svg+xml;utf8,<svg fill=%22black%22 height=%2224%22 viewBox=%220 0 24 24%22 width=%2224%22 xmlns=%22http://www.w3.org/2000/svg%22><path d=%22M7 10l5 5 5-5z%22/><path d=%22M0 0h24v24H0z%22 fill=%22none%22/></svg>');background-repeat:no-repeat;background-position-x:100%;background-position-y:5px;">
                            <option value="pending" {{ $order->order_status=='pending'?'selected':'' }}>Pending</option>
                            <option value="processing" {{ $order->order_status=='processing'?'selected':'' }}>Proses</option>
                            <option value="shipped" {{ $order->order_status=='shipped'?'selected':'' }}>Dikirim</option>
                            <option value="delivered" {{ $order->order_status=='delivered'?'selected':'' }}>Selesai</option>
                            <option value="cancelled" {{ $order->order_status=='cancelled'?'selected':'' }}>Batal</option>
                        </select>
                    </form>
                </td>
                <td>
                    <a href="/admin/orders/{{ $order->id }}" class="btn-outline-ur" style="padding:6px 12px;font-size:12px"><i class="fas fa-eye"></i> Detail</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text-muted)">Tidak ada data pesanan.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top:20px">{{ $orders->withQueryString()->links('vendor.pagination.simple-default') }}</div>
</div>
@endsection
