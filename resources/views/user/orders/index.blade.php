@extends('layouts.user')
@section('title', 'Riwayat Transaksi')
@section('content')
<div class="page-header"><div class="container"><h1>Riwayat Transaksi</h1></div></div>
<div class="container" style="padding:40px 24px">
    <div style="display:flex; gap:32px; align-items:flex-start; flex-wrap:wrap;">
        <aside style="width:280px; flex-shrink:0;">
            <div style="border:1px solid var(--border); border-radius:12px; padding:24px; background:#fff; box-shadow:0 2px 10px rgba(0,0,0,0.02)">
                <h3 style="text-align:center; font-weight:700; margin-bottom:24px; font-size:16px; margin-top:0">Waktu Transaksi</h3>
                <div style="display:flex; flex-direction:column; gap:16px">
                    <label style="display:flex; justify-content:space-between; align-items:center; cursor:pointer; font-weight:500; font-size:14px; border:{{ !request('period') ? '1px solid var(--primary)' : '1px solid transparent' }}; padding:10px 16px; border-radius:24px; color:{{ !request('period') ? 'var(--primary)' : 'inherit' }}">
                        <span>Semua Transaksi</span>
                        <input type="radio" name="period" value="" onchange="location.href='/orders'" {{ !request('period') ? 'checked' : '' }} style="accent-color:var(--primary); width:18px; height:18px; margin:0">
                    </label>
                    <label style="display:flex; justify-content:space-between; align-items:center; cursor:pointer; font-weight:500; font-size:14px; border:{{ request('period')=='7days' ? '1px solid var(--primary)' : '1px solid transparent' }}; padding:10px 16px; border-radius:24px; color:{{ request('period')=='7days' ? 'var(--primary)' : 'inherit' }}">
                        <span>7 hari</span>
                        <input type="radio" name="period" value="7days" onchange="location.href='/orders?period=7days'" {{ request('period')=='7days' ? 'checked' : '' }} style="accent-color:var(--primary); width:18px; height:18px; margin:0">
                    </label>
                    <label style="display:flex; justify-content:space-between; align-items:center; cursor:pointer; font-weight:500; font-size:14px; border:{{ request('period')=='30days' ? '1px solid var(--primary)' : '1px solid transparent' }}; padding:10px 16px; border-radius:24px; color:{{ request('period')=='30days' ? 'var(--primary)' : 'inherit' }}">
                        <span>30 hari</span>
                        <input type="radio" name="period" value="30days" onchange="location.href='/orders?period=30days'" {{ request('period')=='30days' ? 'checked' : '' }} style="accent-color:var(--primary); width:18px; height:18px; margin:0">
                    </label>
                    <label style="display:flex; justify-content:space-between; align-items:center; cursor:pointer; font-weight:500; font-size:14px; border:{{ request('period')=='1month' ? '1px solid var(--primary)' : '1px solid transparent' }}; padding:10px 16px; border-radius:24px; color:{{ request('period')=='1month' ? 'var(--primary)' : 'inherit' }}">
                        <span>1 bulan</span>
                        <input type="radio" name="period" value="1month" onchange="location.href='/orders?period=1month'" {{ request('period')=='1month' ? 'checked' : '' }} style="accent-color:var(--primary); width:18px; height:18px; margin:0">
                    </label>
                </div>
            </div>
        </aside>
        
        <div style="flex-grow:1; min-width:600px;">
            @if($orders->isEmpty())
            <div class="ur-card" style="text-align:center;padding:60px 20px;color:var(--text-muted)">
                <i class="fas fa-receipt" style="font-size:48px;margin-bottom:16px;opacity:.5"></i>
                <p>Belum ada riwayat transaksi.</p>
                <a href="/products" class="btn-primary-ur" style="margin-top:20px">Mulai Belanja</a>
            </div>
            @else
                @foreach($orders as $order)
                <div class="ur-card" style="margin-bottom:24px; display:flex; flex-direction:column; padding:24px; box-shadow:0 2px 10px rgba(0,0,0,0.03); border:1px solid #eee;">
                    @php $firstItem = $order->items->first(); @endphp
                    <div style="display:flex; gap:30px;">
                        <div style="flex-shrink:0;">
                            <div style="border:1px solid #ddd; padding:4px; border-radius:8px;">
                                <img src="{{ $firstItem && $firstItem->product->primaryImage ? asset($firstItem->product->primaryImage->image_path) : 'https://placehold.co/150x150' }}" style="width:160px; height:160px; object-fit:cover; display:block; border-radius:4px;" alt="Product">
                            </div>
                        </div>
                        
                        <div style="flex-grow:1;">
                            <table style="width:100%; border-collapse:collapse; font-size:14px; color:#444;">
                                <tr>
                                    <td style="width:160px; padding:6px 0;">Nama Produk</td>
                                    <td style="width:20px; text-align:center">:</td>
                                    <td style="color:#000; font-weight:500;">{{ $firstItem ? $firstItem->product_name : 'Produk' }} @if($order->items->count() > 1) <span style="font-weight:normal;color:var(--text-muted);font-size:12px">+{{ $order->items->count() - 1 }} lainnya</span> @endif</td>
                                </tr>
                                <tr>
                                    <td style="padding:6px 0;">ID Transaksi</td>
                                    <td style="text-align:center">:</td>
                                    <td style="color:#000; font-weight:500;">{{ $order->order_number }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:6px 0;">Tanggal</td>
                                    <td style="text-align:center">:</td>
                                    <td style="color:#000; font-weight:500;">{{ $order->created_at->isoFormat('D MMMM Y') }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:6px 0;">Qty</td>
                                    <td style="text-align:center">:</td>
                                    <td style="color:#000; font-weight:500;">{{ $order->items->sum('quantity') }} Pcs</td>
                                </tr>
                                <tr>
                                    <td style="padding:6px 0;">Total</td>
                                    <td style="text-align:center">:</td>
                                    <td style="color:#000; font-weight:600;">Rp {{ number_format($order->total,0,',','.') }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:6px 0;">Metode Pembayaran</td>
                                    <td style="text-align:center">:</td>
                                    <td style="color:#000; font-weight:500;">{{ $order->payment_method_label }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:6px 0;">Status</td>
                                    <td style="text-align:center">:</td>
                                    <td style="display:flex; align-items:center; gap:8px; padding-top:6px; font-weight:600;">
                                        @if($order->order_status === 'delivered')
                                            <i class="fas fa-check-square" style="color:#22C55E; font-size:16px;"></i> <span style="color:#22C55E">Selesai</span>
                                        @elseif($order->order_status === 'cancelled')
                                            <i class="fas fa-times-square" style="color:var(--danger); font-size:16px;"></i> <span style="color:var(--danger)">Dibatalkan</span>
                                        @else
                                            <i class="fas fa-clock" style="color:#FF9800; font-size:16px;"></i> <span style="color:#FF9800">{{ $order->status_label }}</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <div style="display:flex; justify-content:flex-end; gap:12px; margin-top:20px; border-top:1px solid #eee; padding-top:16px;">
                        @if($firstItem)
                        <button onclick="addToCart({{ $firstItem->product_id }}, {{ $firstItem->variant_id ?? 'null' }}, {{ max(1, $firstItem->product->min_order) }})" class="btn-outline-ur" style="padding:10px 24px; font-size:14px; border-radius:6px; color:var(--primary); border-color:var(--primary);">Beli Lagi</button>
                        @endif
                        
                        @if($firstItem && $order->payment_status === 'paid' && $order->order_status === 'delivered' && !$order->reviews_count)
                            <a href="/reviews/create?order_id={{ $order->id }}" class="btn-primary-ur" style="padding:10px 24px; font-size:14px; border-radius:6px;">Beri Review</a>
                        @endif
                        
                        @if($order->awaiting_payment)
                            <a href="/payment/{{ $order->payment_method === 'qris' ? 'qris' : 'va' }}/{{ $order->id }}" class="btn-primary-ur" style="padding:10px 24px; font-size:14px; border-radius:6px; background:#FF9800;">Bayar Sekarang</a>
                        @endif
                    </div>
                </div>
                @endforeach
                <div style="margin-top:20px">{{ $orders->withQueryString()->links('vendor.pagination.simple-default') }}</div>
            @endif
        </div>
    </div>
</div>
@push('scripts')
<script>
function addToCart(pid, vid, quantity) {
    fetch('/cart/add', {
        method:'POST',
        headers:{'Accept':'application/json','Content-Type':'application/json','X-CSRF-TOKEN':CSRF},
        body:JSON.stringify({product_id:pid,variant_id:vid,quantity})
    }).then(r=>r.json()).then(d=>{
        if(d.success) { showToast(d.message); document.getElementById('cartBadge').innerText=d.cart_count; }
        else showToast(d.message, 'error');
    }).catch(() => showToast('Produk belum dapat ditambahkan ke keranjang.', 'error'));
}
</script>
@endpush
@endsection
