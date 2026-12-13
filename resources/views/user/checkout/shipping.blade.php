@extends('layouts.user')
@section('title', 'Pengiriman - Checkout')
@section('content')
<div class="page-header" style="text-align:left;background:var(--primary-dark)">
    <div class="container">
        <h1 style="font-size:36px;color:#fff">Pengiriman</h1>
    </div>
</div>

<div class="container" style="padding:60px 24px">
    <div class="checkout-steps" style="margin-bottom:40px">
        <div class="step active">1. Pengiriman</div>
        <div class="step">2. Catatan & Promo</div>
        <div class="step">3. Pembayaran</div>
    </div>
    
    <form action="/checkout/shipping" method="POST" style="display:flex;gap:40px;align-items:flex-start">
        @csrf
        <div style="flex:1;min-width:0;background:#fff;border:1px solid #000;border-radius:12px;padding:30px">
            
            <h3 style="font-size:18px;font-weight:700;margin-bottom:24px;display:flex;align-items:center;gap:10px;color:#000">
                <i class="fas fa-map-marker-alt" style="color:#1a73e8;font-size:20px"></i> Alamat Pengiriman
            </h3>
            
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:20px">
                <div>
                    <label style="font-weight:600;font-size:13px;color:#333;margin-bottom:8px;display:block">Nama Lengkap *</label>
                    <input type="text" name="recipient_name" class="form-control-ur" value="{{ $checkout['shipping']['recipient_name'] ?? auth()->user()->full_name }}" style="background:#fcfcfc;border:1px solid #e0e0e0;border-radius:6px;padding:12px;width:100%" required>
                </div>
                <div>
                    <label style="font-weight:600;font-size:13px;color:#999;margin-bottom:8px;display:block">Perusahaan (Optional)</label>
                    <input type="text" name="company" class="form-control-ur" value="{{ $checkout['shipping']['company'] ?? '' }}" style="background:#fcfcfc;border:1px solid #e0e0e0;border-radius:6px;padding:12px;width:100%">
                </div>
            </div>
            
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:20px">
                <div>
                    <label style="font-weight:600;font-size:13px;color:#333;margin-bottom:8px;display:block">Email *</label>
                    <input type="email" name="email" class="form-control-ur" value="{{ $checkout['shipping']['email'] ?? auth()->user()->email }}" style="background:#fcfcfc;border:1px solid #e0e0e0;border-radius:6px;padding:12px;width:100%" required>
                </div>
                <div>
                    <label style="font-weight:600;font-size:13px;color:#333;margin-bottom:8px;display:block">No Telepon *</label>
                    <input type="text" name="phone" class="form-control-ur" value="{{ $checkout['shipping']['phone'] ?? auth()->user()->phone }}" style="background:#fcfcfc;border:1px solid #e0e0e0;border-radius:6px;padding:12px;width:100%" required>
                </div>
            </div>
            
            <div style="margin-bottom:20px">
                <label style="font-weight:600;font-size:13px;color:#333;margin-bottom:8px;display:block">Jalan *</label>
                <input type="text" name="address" class="form-control-ur" value="{{ $checkout['shipping']['address'] ?? '' }}" style="background:#fcfcfc;border:1px solid #e0e0e0;border-radius:6px;padding:12px;width:100%" required>
            </div>
            
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:24px;margin-bottom:40px">
                <div>
                    <label style="font-weight:600;font-size:13px;color:#333;margin-bottom:8px;display:block">Kota *</label>
                    <input type="text" name="city" class="form-control-ur" value="{{ $checkout['shipping']['city'] ?? '' }}" style="background:#fcfcfc;border:1px solid #e0e0e0;border-radius:6px;padding:12px;width:100%" required>
                </div>
                <div>
                    <label style="font-weight:600;font-size:13px;color:#333;margin-bottom:8px;display:block">Provinsi *</label>
                    <input type="text" name="province" class="form-control-ur" value="{{ $checkout['shipping']['province'] ?? '' }}" style="background:#fcfcfc;border:1px solid #e0e0e0;border-radius:6px;padding:12px;width:100%" required>
                </div>
                <div>
                    <label style="font-weight:600;font-size:13px;color:#333;margin-bottom:8px;display:block">Kode Pos *</label>
                    <input type="text" name="postal_code" class="form-control-ur" value="{{ $checkout['shipping']['postal_code'] ?? '' }}" style="background:#fcfcfc;border:1px solid #e0e0e0;border-radius:6px;padding:12px;width:100%" required>
                </div>
            </div>

            <h3 style="font-size:18px;font-weight:700;margin-bottom:20px;display:flex;align-items:center;gap:10px;color:#000">
                <i class="fas fa-truck" style="color:#1a73e8;font-size:20px"></i> Opsi Pengiriman
            </h3>
            
            @php $sel = $checkout['shipping']['shipping_method'] ?? 'jnt'; @endphp
            <div style="display:flex;flex-direction:column;gap:16px;margin-bottom:30px">
                <!-- JNT -->
                <label style="display:flex;align-items:center;gap:20px;padding:20px;border:1px solid #e0e0e0;border-radius:8px;cursor:pointer;background:#fff">
                    <input type="radio" name="shipping_method" value="jnt" {{ $sel=='jnt'?'checked':'' }} onchange="updateShipping(15000)" style="display:none">
                    <div style="color:#e3000f;font-weight:900;font-style:italic;font-size:20px;width:80px">J&T<span style="font-size:10px;display:block;margin-top:-5px">EXPRESS</span></div>
                    <div style="flex:1">
                        <div style="font-weight:700;font-size:14px;color:#000;margin-bottom:4px">J&T Express</div>
                        <div style="font-size:12px;color:#888">3-5 Hari</div>
                    </div>
                    <div style="font-weight:700;font-size:14px;color:#000">Rp 15.000</div>
                </label>
                <!-- JNE -->
                <label style="display:flex;align-items:center;gap:20px;padding:20px;border:1px solid #e0e0e0;border-radius:8px;cursor:pointer;background:#fff">
                    <input type="radio" name="shipping_method" value="jne" {{ $sel=='jne'?'checked':'' }} onchange="updateShipping(10000)" style="display:none">
                    <div style="color:#004b9c;font-weight:900;font-style:italic;font-size:20px;width:80px">JNE<span style="color:#e3000f;font-size:12px">EXPRESS</span></div>
                    <div style="flex:1">
                        <div style="font-weight:700;font-size:14px;color:#000;margin-bottom:4px">JNE Express</div>
                        <div style="font-size:12px;color:#888">3-5 Hari</div>
                    </div>
                    <div style="font-weight:700;font-size:14px;color:#000">Rp 10.000</div>
                </label>
                <!-- Sicepat -->
                <label style="display:flex;align-items:center;gap:20px;padding:20px;border:1px solid #e0e0e0;border-radius:8px;cursor:pointer;background:#fff">
                    <input type="radio" name="shipping_method" value="sicepat" {{ $sel=='sicepat'?'checked':'' }} onchange="updateShipping(25000)" style="display:none">
                    <div style="color:#e3000f;font-weight:900;font-style:italic;font-size:20px;width:80px">SICEPAT<span style="font-size:10px;display:block;margin-top:-5px;color:#000">EKSPRES</span></div>
                    <div style="flex:1">
                        <div style="font-weight:700;font-size:14px;color:#000;margin-bottom:4px">Sicepat Express</div>
                        <div style="font-size:12px;color:#888">3-5 Hari</div>
                    </div>
                    <div style="font-weight:700;font-size:14px;color:#000">Rp 25.000</div>
                </label>
            </div>

            <div style="display:flex;gap:16px">
                <a href="/cart" style="padding:12px 24px;border:1px solid #1a73e8;color:#1a73e8;border-radius:8px;font-weight:600;text-decoration:none;font-size:14px">kembali</a>
                <button type="submit" style="padding:12px 24px;background:#1a73e8;color:#fff;border:none;border-radius:8px;font-weight:600;font-size:14px;cursor:pointer">Selanjutnya</button>
            </div>
        </div>
        
        <aside style="width:380px">
            <div style="background:#fff;border:1px solid #000;border-radius:12px;padding:30px;position:sticky;top:90px">
                <h3 style="font-size:16px;font-weight:700;margin-bottom:24px;color:#000">Total Produk</h3>
                
                <div style="display:flex;flex-direction:column;gap:20px;margin-bottom:30px">
                    @foreach($cartItems as $item)
                    <div style="display:flex;gap:16px;align-items:center">
                        <img src="{{ $item->product->primaryImage ? asset($item->product->primaryImage->image_path) : 'https://placehold.co/50x50' }}" style="width:50px;height:50px;border-radius:8px;object-fit:cover;border:1px solid #eee">
                        <div style="flex:1">
                            <div style="font-weight:600;font-size:14px;color:#000;line-height:1.4">{{ Str::limit($item->product->name, 40) }} @if($item->variant) / {{ $item->variant->color_name }} @endif</div>
                            <div style="color:#888;font-size:12px;margin-top:4px">{{ $item->quantity }} pcs</div>
                        </div>
                        <div style="font-weight:600;font-size:14px;color:#555">Rp {{ number_format(($item->product->final_price + ($item->variant ? $item->variant->additional_price : 0)) * $item->quantity, 0, ',', '.') }}</div>
                    </div>
                    @endforeach
                </div>
                
                <div style="border-top:2px solid #ddd;padding-top:20px;margin-bottom:20px">
                    <div style="display:flex;justify-content:space-between;margin-bottom:12px;font-size:14px;color:#000;font-weight:500">
                        <span>Subtotal</span>
                        <span style="color:#555">Rp {{ number_format($subtotal,0,',','.') }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:14px;color:#000;font-weight:500">
                        <span>Biaya Pengiriman</span>
                        <span id="displayShippingCost" style="color:#555">Rp {{ number_format($checkout['shipping_cost'] ?? 15000,0,',','.') }}</span>
                    </div>
                </div>
                
                <div style="border-top:2px solid #ddd;padding-top:20px">
                    <div style="display:flex;justify-content:space-between;font-size:16px;color:#000;font-weight:700">
                        <span>Total Biaya</span>
                        <span id="displayTotal" style="color:#555">Rp {{ number_format($subtotal + ($checkout['shipping_cost'] ?? 15000),0,',','.') }}</span>
                    </div>
                </div>
            </div>
        </aside>
    </form>
</div>

@push('scripts')
<script>
const subtotal = {{ $subtotal }};
function updateShipping(cost) {
    document.getElementById('displayShippingCost').innerText = formatRupiah(cost);
    document.getElementById('displayTotal').innerText = formatRupiah(subtotal + cost);
    
    // Hilangkan outline dari semua label
    document.querySelectorAll('label[style*="border"]').forEach(el => {
        el.style.borderColor = '#e0e0e0';
    });
    // Beri outline biru pada yang dipilih
    const selected = document.querySelector('input[name="shipping_method"]:checked');
    if(selected) selected.parentElement.style.borderColor = '#1a73e8';
}

// Inisialisasi awal outline
updateShipping({{ $checkout['shipping_cost'] ?? 15000 }});
</script>
@endpush
@endsection
