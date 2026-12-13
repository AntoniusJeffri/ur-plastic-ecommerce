@extends('layouts.user')
@section('title', 'Catatan & Promo - Checkout')
@section('content')
<div class="page-header" style="text-align:left;background:var(--primary-dark)">
    <div class="container">
        <h1 style="font-size:36px;color:#fff">Catatan & Promo</h1>
    </div>
</div>

<div class="container" style="padding:60px 24px">
    <div class="checkout-steps" style="margin-bottom:40px">
        <div class="step done"><i class="fas fa-check-circle"></i> 1. Pengiriman</div>
        <div class="step active">2. Catatan & Promo</div>
        <div class="step">3. Pembayaran</div>
    </div>
    
    <form action="/checkout/notes" method="POST" style="display:flex;gap:40px;align-items:flex-start" id="notesForm">
        @csrf
        <div style="flex:1;min-width:0">
            
            <div style="background:#fff;border:1px solid #000;border-radius:12px;padding:30px;margin-bottom:30px">
                <h3 style="font-size:18px;font-weight:700;margin-bottom:8px;color:#000">Catatan Khusus</h3>
                <div style="font-size:13px;color:#555;margin-bottom:24px">Tambahkan catatan khusus untuk produk</div>
                <textarea name="special_note" style="width:100%;min-height:150px;border:1px solid #666;border-radius:12px;padding:16px;font-size:14px;resize:vertical;background:#fff;outline:none">{{ $checkout['special_note'] ?? '' }}</textarea>
            </div>

            <div style="background:#fff;border:1px solid #000;border-radius:12px;padding:30px;margin-bottom:30px">
                <h3 style="font-size:18px;font-weight:700;margin-bottom:24px;display:flex;align-items:center;gap:10px;color:#000">
                    <i class="fas fa-percent" style="font-size:16px"></i> Kode Promo
                </h3>
                <div style="display:flex;gap:12px;margin-bottom:16px">
                    <input type="text" name="promo_code" id="promoCode" maxlength="50" value="{{ old('promo_code', $checkout['promo_code'] ?? '') }}" style="flex:1;border:1px solid #666;border-radius:8px;padding:12px 16px;font-size:14px;text-transform:uppercase;outline:none">
                    <button type="button" onclick="applyPromo()" style="background:#1a73e8;color:#fff;border:none;border-radius:8px;padding:12px 24px;font-weight:600;font-size:14px;cursor:pointer">Gunakan Promo</button>
                </div>
                @error('promo_code')<p style="color:var(--danger);font-size:13px">{{ $message }}</p>@enderror
                
                <div id="promoMessageContainer" style="display:{{ isset($checkout['promo_code']) && $checkout['promo_code'] ? 'block' : 'none' }}">
                    <div style="font-size:13px;color:#000;margin-bottom:4px"><strong>Kode promo : <span id="displayPromoCode">{{ $checkout['promo_code'] ?? '' }}</span></strong></div>
                    <div style="font-size:12px;color:#555" id="promoMessageText">Dapatkan diskon untuk pesanan Anda</div>
                </div>
            </div>

            <div style="display:flex;gap:16px">
                <a href="/checkout/shipping" style="padding:12px 24px;border:1px solid #1a73e8;color:#1a73e8;border-radius:8px;font-weight:600;text-decoration:none;font-size:14px">kembali</a>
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
                    <div style="display:flex;justify-content:space-between;margin-bottom:12px;font-size:14px;color:#000;font-weight:500">
                        <span>Biaya Pengiriman</span>
                        <span style="color:#555">Rp {{ number_format($shippingCost,0,',','.') }}</span>
                    </div>
                    <div id="discountRow" style="display:{{ $discountAmount > 0 ? 'flex' : 'none' }};justify-content:space-between;font-size:14px;color:var(--success);font-weight:500">
                        <span>Diskon Promo</span>
                        <span id="displayDiscount">- Rp {{ number_format($discountAmount,0,',','.') }}</span>
                    </div>
                </div>
                
                <div style="border-top:2px solid #ddd;padding-top:20px">
                    <div style="display:flex;justify-content:space-between;font-size:16px;color:#000;font-weight:700">
                        <span>Total Biaya</span>
                        <span id="displayTotal" style="color:#555">Rp {{ number_format($subtotal + $shippingCost - $discountAmount,0,',','.') }}</span>
                    </div>
                </div>
            </div>
        </aside>
    </form>
</div>

@push('scripts')
<script>
const baseTotal = {{ $subtotal + $shippingCost }};
const promoInput = document.getElementById('promoCode');
const promoMessage = document.getElementById('promoMessageContainer');
let promoRequest = 0;

function showDiscount(discount) {
    document.getElementById('discountRow').style.display = discount > 0 ? 'flex' : 'none';
    document.getElementById('displayDiscount').textContent = '- ' + formatRupiah(discount);
    document.getElementById('displayTotal').textContent = formatRupiah(baseTotal - discount);
}

promoInput.addEventListener('input', () => {
    promoRequest++;
    promoMessage.style.display = 'none';
    showDiscount(0);
});

async function applyPromo() {
    const code = promoInput.value.trim();
    if (!code) return;
    const request = ++promoRequest;
    let result;
    try {
        const response = await fetch('/promo/check', {
            method: 'POST',
            headers: {'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF},
            body: JSON.stringify({code})
        });
        result = await response.json();
    } catch {
        result = {message: 'Promo belum dapat diperiksa. Coba lagi.'};
    }
    if (request !== promoRequest) return;

    promoMessage.style.display = 'block';
    document.getElementById('displayPromoCode').textContent = code.toUpperCase();
    const message = document.getElementById('promoMessageText');
    message.textContent = result.message;
    message.style.color = result.valid ? 'var(--success)' : 'var(--danger)';
    showDiscount(result.valid ? result.discount : 0);
}
</script>
@endpush
@endsection
