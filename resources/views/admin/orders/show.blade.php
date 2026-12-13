@extends('layouts.admin')
@section('title', 'Detail Pesanan ' . $order->order_number)
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
    <div style="display:flex;align-items:center;gap:16px">
        <a href="/admin/orders" class="btn-outline-ur" style="padding:8px 12px"><i class="fas fa-arrow-left"></i></a>
        <h1 style="font-size:24px;font-weight:700">Pesanan {{ $order->order_number }}</h1>
        <span class="badge-status {{ $order->status_badge }}">{{ $order->status_label }}</span>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:24px">
    <div>
        <div class="ur-card">
            <h3 style="font-size:16px;font-weight:700;margin-bottom:16px;border-bottom:1px solid var(--border);padding-bottom:12px">Daftar Produk</h3>
            <table style="width:100%;border-collapse:collapse">
                <tbody>
                    @foreach($order->items as $item)
                    <tr style="border-bottom:1px solid var(--bg-light)">
                        <td style="padding:12px 0;width:60px">
                            <img src="{{ $item->product->primaryImage ? asset($item->product->primaryImage->image_path) : 'https://placehold.co/50x50' }}" style="width:50px;height:50px;border-radius:6px;object-fit:cover">
                        </td>
                        <td style="padding:12px 10px">
                            <div style="font-weight:600;font-size:14px">{{ $item->product_name }}</div>
                            @if($item->variant_id) <div style="font-size:12px;color:var(--text-muted)">Varian ID: {{ $item->variant_id }}</div> @endif
                        </td>
                        <td style="padding:12px;text-align:center;color:var(--text-muted)">{{ $item->quantity }} x Rp {{ number_format($item->price,0,',','.') }}</td>
                        <td style="padding:12px 0;text-align:right;font-weight:600">Rp {{ number_format($item->subtotal,0,',','.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <div style="margin-top:20px;border-top:1px solid var(--border);padding-top:16px">
                <div style="display:flex;justify-content:space-between;margin-bottom:8px;font-size:14px"><span style="color:var(--text-muted)">Subtotal</span><span>Rp {{ number_format($order->subtotal,0,',','.') }}</span></div>
                <div style="display:flex;justify-content:space-between;margin-bottom:8px;font-size:14px"><span style="color:var(--text-muted)">Ongkos Kirim ({{ strtoupper($order->shipping_method) }})</span><span>Rp {{ number_format($order->shipping_cost,0,',','.') }}</span></div>
                @if($order->promo_code)
                <div style="display:flex;justify-content:space-between;margin-bottom:8px;font-size:14px;color:var(--success)"><span>Diskon ({{ $order->promo_code }})</span><span>- Rp {{ number_format($order->discount_amount,0,',','.') }}</span></div>
                @endif
                <div style="display:flex;justify-content:space-between;margin-top:12px;padding-top:12px;border-top:1px dashed var(--border);font-size:18px;font-weight:800"><span style="color:var(--text-dark)">Total Tagihan</span><span style="color:var(--primary)">Rp {{ number_format($order->total,0,',','.') }}</span></div>
            </div>
        </div>
        
        <div class="ur-card">
            <h3 style="font-size:16px;font-weight:700;margin-bottom:16px;border-bottom:1px solid var(--border);padding-bottom:12px">Catatan Pesanan</h3>
            <p style="font-size:14px;color:{{ $order->special_note ? 'var(--text-dark)' : 'var(--text-muted)' }}">{{ $order->special_note ?: 'Tidak ada catatan.' }}</p>
        </div>
    </div>
    
    <div>
        <div class="ur-card">
            <h3 style="font-size:16px;font-weight:700;margin-bottom:16px;border-bottom:1px solid var(--border);padding-bottom:12px">Info Pelanggan</h3>
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px">
                <img src="{{ $order->user->avatar ? asset($order->user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($order->user->full_name) }}" style="width:40px;height:40px;border-radius:50%">
                <div>
                    <div style="font-weight:600;font-size:14px">{{ $order->user->full_name }}</div>
                    <a href="/admin/users/{{ $order->user_id }}" style="font-size:12px;color:var(--primary)">Lihat Profil</a>
                </div>
            </div>
            <div style="font-size:13px;color:var(--text-dark);line-height:1.6">
                <div><i class="fas fa-user" style="width:20px;color:var(--text-muted)"></i> {{ $order->recipient_name }}</div>
                <div><i class="fas fa-envelope" style="width:20px;color:var(--text-muted)"></i> {{ $order->email }}</div>
                <div><i class="fas fa-phone" style="width:20px;color:var(--text-muted)"></i> {{ $order->phone }}</div>
                @if($order->company)<div style="margin-top:8px"><i class="fas fa-building" style="width:20px;color:var(--text-muted)"></i> {{ $order->company }}</div>@endif
            </div>
        </div>
        
        <div class="ur-card">
            <h3 style="font-size:16px;font-weight:700;margin-bottom:16px;border-bottom:1px solid var(--border);padding-bottom:12px">Alamat Pengiriman</h3>
            <p style="font-size:13px;line-height:1.6;color:var(--text-dark)">
                {{ $order->address }}<br>
                {{ $order->city }}, {{ $order->province }}<br>
                Kode Pos: {{ $order->postal_code }}
            </p>
        </div>
        
        <div class="ur-card">
            <h3 style="font-size:16px;font-weight:700;margin-bottom:16px;border-bottom:1px solid var(--border);padding-bottom:12px">Pembayaran</h3>
            <div style="font-size:13px;line-height:1.6">
                <div style="display:flex;justify-content:space-between"><span>Metode</span><strong>{{ $order->payment_method_label }}</strong></div>
                <div style="display:flex;justify-content:space-between;margin-top:8px"><span>Status</span><strong style="color:{{ $order->payment_status=='paid'?'var(--success)':'var(--warning)' }}">{{ strtoupper($order->payment_status) }}</strong></div>
                @if($order->paid_at)<div style="display:flex;justify-content:space-between;margin-top:8px"><span>Waktu Bayar</span><strong>{{ Carbon\Carbon::parse($order->paid_at)->format('d M Y, H:i') }}</strong></div>@endif
            </div>
        </div>
        
        <div class="ur-card">
            <h3 style="font-size:16px;font-weight:700;margin-bottom:16px;border-bottom:1px solid var(--border);padding-bottom:12px">Update Status</h3>
            <form action="/admin/orders/{{ $order->id }}/status" method="POST">
                @csrf @method('PATCH')
                <div class="form-group">
                    <select name="order_status" class="form-control-ur">
                        <option value="pending" {{ $order->order_status=='pending'?'selected':'' }}>Menunggu Pembayaran</option>
                        <option value="processing" {{ $order->order_status=='processing'?'selected':'' }}>Diproses (Konfirmasi Pembayaran)</option>
                        <option value="shipped" {{ $order->order_status=='shipped'?'selected':'' }}>Dikirim</option>
                        <option value="delivered" {{ $order->order_status=='delivered'?'selected':'' }}>Selesai</option>
                        <option value="cancelled" {{ $order->order_status=='cancelled'?'selected':'' }}>Dibatalkan</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary-ur" style="width:100%;justify-content:center">Update Status</button>
            </form>
        </div>
    </div>
</div>
@endsection
