@extends('layouts.user')
@section('title', 'Pembayaran - Checkout')
@section('content')
<div class="page-header" style="text-align:left;background:var(--primary-dark)">
    <div class="container">
        <h1 style="font-size:36px;color:#fff">Pembayaran</h1>
    </div>
</div>

<div class="container" style="padding:60px 24px">
    <div class="checkout-steps" style="margin-bottom:40px">
        <div class="step done"><i class="fas fa-check-circle"></i> 1. Pengiriman</div>
        <div class="step done"><i class="fas fa-check-circle"></i> 2. Catatan & Promo</div>
        <div class="step active">3. Pembayaran</div>
    </div>
    
    <form action="/checkout/payment" method="POST" style="display:flex;gap:40px;align-items:flex-start">
        @csrf
        <div style="flex:1;min-width:0">
            
            <div style="background:#fff;border:1px solid #000;border-radius:12px;padding:30px;margin-bottom:30px">
                
                <div style="display:flex;align-items:center;gap:12px;padding:16px 20px;background:#fafafa;border:1px solid #f0f0f0;border-radius:8px;margin-bottom:24px">
                    <i class="far fa-credit-card" style="color:#1a73e8;font-size:18px"></i>
                    <h3 style="font-size:14px;font-weight:700;color:#000;margin:0">Metode Pembayaran</h3>
                </div>
                
                @error('payment_method')<div style="color:var(--danger);font-size:13px;margin-bottom:12px">{{ $message }}</div>@enderror
                
                <div style="display:flex;flex-direction:column;gap:16px;margin-bottom:24px">
                    <!-- BCA -->
                    <label style="display:flex;align-items:center;padding:16px 24px;border:1px solid #666;border-radius:8px;cursor:pointer;background:#fff">
                        <div style="width:60px;margin-right:20px;display:flex;align-items:center">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg" style="height:24px;max-width:100%;object-fit:contain">
                        </div>
                        <div style="flex:1;font-weight:700;font-size:14px;color:#000">BCA Virtual Account</div>
                        <input type="radio" name="payment_method" value="bca_va" required style="width:16px;height:16px;accent-color:#1a73e8;margin-left:auto">
                    </label>
                    
                    <!-- BRI -->
                    <label style="display:flex;align-items:center;padding:16px 24px;border:1px solid #666;border-radius:8px;cursor:pointer;background:#fff">
                        <div style="width:60px;margin-right:20px;display:flex;align-items:center">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/2/2e/BRI_2020.svg" style="height:24px;max-width:100%;object-fit:contain">
                        </div>
                        <div style="flex:1;font-weight:700;font-size:14px;color:#000">BRI Virtual Account</div>
                        <input type="radio" name="payment_method" value="bri_va" required style="width:16px;height:16px;accent-color:#1a73e8;margin-left:auto">
                    </label>
                    
                    <!-- CIMB -->
                    <label style="display:flex;align-items:center;padding:16px 24px;border:1px solid #666;border-radius:8px;cursor:pointer;background:#fff">
                        <div style="width:60px;margin-right:20px;display:flex;align-items:center">
                            <img src="https://upload.wikimedia.org/wikipedia/id/thumb/3/38/CIMB_Niaga_logo.svg/1200px-CIMB_Niaga_logo.svg.png" onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/d/df/CIMB_Niaga_logo.svg'" style="height:24px;max-width:100%;object-fit:contain">
                        </div>
                        <div style="flex:1;font-weight:700;font-size:14px;color:#000">CIMB Virtual Account</div>
                        <input type="radio" name="payment_method" value="cimb_va" required style="width:16px;height:16px;accent-color:#1a73e8;margin-left:auto">
                    </label>

                    <!-- Mandiri -->
                    <label style="display:flex;align-items:center;padding:16px 24px;border:1px solid #666;border-radius:8px;cursor:pointer;background:#fff">
                        <div style="width:60px;margin-right:20px;display:flex;align-items:center">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/a/ad/Bank_Mandiri_logo_2016.svg" style="height:24px;max-width:100%;object-fit:contain">
                        </div>
                        <div style="flex:1;font-weight:700;font-size:14px;color:#000">Mandiri Virtual Account</div>
                        <input type="radio" name="payment_method" value="mandiri_va" required style="width:16px;height:16px;accent-color:#1a73e8;margin-left:auto">
                    </label>
                    
                    <!-- QRIS -->
                    <label style="display:flex;align-items:center;padding:16px 24px;border:1px solid #666;border-radius:8px;cursor:pointer;background:#fff">
                        <div style="width:60px;margin-right:20px;display:flex;align-items:center">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/a/a2/Logo_QRIS.svg" style="height:20px;max-width:100%;object-fit:contain">
                        </div>
                        <div style="flex:1;font-weight:700;font-size:14px;color:#000">QRIS</div>
                        <input type="radio" name="payment_method" value="qris" required style="width:16px;height:16px;accent-color:#1a73e8;margin-left:auto">
                    </label>
                </div>
                
                <div style="display:flex;align-items:center;gap:10px;color:#888;font-size:12px;padding:16px 24px;background:#f9f9f9;border-radius:8px">
                    <i class="far fa-check-circle" style="font-size:16px;color:#34a853"></i>
                    All transactions are secured and encrypted
                </div>
            </div>

            <div style="display:flex;gap:16px">
                <a href="/checkout/notes" style="padding:12px 24px;border:1px solid #1a73e8;color:#1a73e8;border-radius:8px;font-weight:600;text-decoration:none;font-size:14px">kembali</a>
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
                    @if($discountAmount > 0)
                    <div style="display:flex;justify-content:space-between;margin-bottom:12px;font-size:14px;color:var(--success);font-weight:500">
                        <span>Diskon Promo</span>
                        <span>- Rp {{ number_format($discountAmount,0,',','.') }}</span>
                    </div>
                    @endif
                </div>
                
                <div style="border-top:2px solid #ddd;padding-top:20px">
                    <div style="display:flex;justify-content:space-between;font-size:16px;color:#000;font-weight:700">
                        <span>Total Biaya</span>
                        <span style="color:#555">Rp {{ number_format($total,0,',','.') }}</span>
                    </div>
                </div>
            </div>
        </aside>
    </form>
</div>
@endsection
