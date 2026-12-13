@extends('layouts.user')
@section('title', $product->name)
@section('content')
<div class="page-header" style="padding:15px 0"><div class="container"><div class="search-bar" style="max-width:400px;margin:0 auto"><i class="fas fa-search"></i><input type="text" placeholder="Cari kebutuhan anda di sini..." onkeypress="if(event.key==='Enter')location.href='/products?q='+this.value"></div></div></div>

<div class="container" style="padding-top:40px;padding-bottom:80px">
    <div style="display:grid;grid-template-columns:380px 1fr;gap:50px;align-items:start">
        
        <!-- KOLOM KIRI -->
        <div>
            <!-- Image Card -->
            <div style="border:1px solid #000;border-radius:12px;padding:24px;margin-bottom:24px;background:#fff">
                <div style="position:relative;margin-bottom:20px;text-align:center">
                    <img id="mainImage" src="{{ $product->primaryImage ? asset($product->primaryImage->image_path) : 'https://placehold.co/600x600/E3F2FD/1565C0?text='.urlencode($product->name) }}" alt="{{ $product->name }}" style="width:100%;height:300px;object-fit:contain;border-radius:8px">
                </div>
                @if($product->images->count() > 1)
                <div style="display:flex;gap:16px;justify-content:center">
                    @foreach($product->images as $img)
                    <img src="{{ asset($img->image_path) }}" alt="thumb" style="width:90px;height:90px;object-fit:cover;border-radius:12px;cursor:pointer;border:1px solid #eee" onclick="document.getElementById('mainImage').src=this.src" class="thumb-img">
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Detail Produk Card -->
            <div style="border:1px solid #000;border-radius:12px;padding:30px;background:#fff">
                <h2 style="font-size:24px;font-weight:800;color:#000;text-align:center;margin-bottom:30px">Detail Produk</h2>
                <div style="display:flex;flex-direction:column;gap:16px;font-size:14px;color:#000">
                    <div style="display:flex"><div style="width:150px;font-weight:600">Kondisi Produk</div><div style="width:20px">:</div><div style="flex:1;font-weight:600;text-transform:capitalize">{{ $product->condition }}</div></div>
                    <div style="display:flex"><div style="width:150px;font-weight:600">Berat Satuan</div><div style="width:20px">:</div><div style="flex:1;font-weight:600">{{ $product->weight_gram }} Gram</div></div>
                    <div style="display:flex"><div style="width:150px;font-weight:600">Minimal Pembelian</div><div style="width:20px">:</div><div style="flex:1;font-weight:600">{{ $product->min_order }} Buah</div></div>
                    <div style="display:flex"><div style="width:150px;font-weight:600">Kategori</div><div style="width:20px">:</div><div style="flex:1;font-weight:600">{{ $product->category->name }}</div></div>
                    <div style="display:flex"><div style="width:150px;font-weight:600">Etalase</div><div style="width:20px">:</div><div style="flex:1;font-weight:600">Pot Cream</div></div>
                </div>
                <div style="margin-top:24px;font-size:14px;line-height:1.6;color:#333;font-weight:500">
                    {!! nl2br(e($product->description)) !!}
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN (Besar) -->
        <div>
            <!-- Header Produk -->
            <h1 style="font-size:18px;font-weight:700;color:#000;margin-bottom:8px;line-height:1.4">{{ $product->name }}</h1>
            <div style="display:flex;align-items:center;gap:4px;margin-bottom:12px;color:#FFC107;font-size:14px">
                @for($i=1;$i<=5;$i++)<i class="fas fa-star" style="color:{{ $i<=round($product->rating_avg)?'#FFC107':'#E0E0E0' }}"></i>@endfor
            </div>
            <div style="font-size:32px;font-weight:800;color:#000;margin-bottom:8px" id="productPrice">{{ $product->formatted_price }}</div>
            <div style="font-size:12px;font-style:italic;color:#666;margin-bottom:20px">Note : Untuk pembelian diatas 2000 produk klik request jumlah produk</div>
            <div style="border-bottom:1px solid #999;margin-bottom:24px"></div>

            <div style="display:grid;grid-template-columns:1fr 280px;gap:30px">
                <!-- Varian & Rating -->
                <div>
                    @if($product->variants->count())
                    <div style="font-weight:700;font-size:14px;color:#000;margin-bottom:16px">Pilih warna : <span id="selectedVariantLabel">{{ $product->variants->first()->color_name }}</span></div>
                    <div style="display:grid;grid-template-columns:repeat(3, 1fr);gap:12px;margin-bottom:40px">
                        @foreach($product->variants as $i => $v)
                        <button type="button" class="variant-btn" data-id="{{ $v->id }}" data-name="{{ $v->color_name }}" data-price="{{ $product->final_price + $v->additional_price }}" data-stock="{{ min($product->stock, $v->stock) }}" style="padding:10px;border:1px solid {{ $i==0?'#000':'#666' }};border-radius:20px;background:#fff;cursor:pointer;font-weight:600;font-size:12px;color:{{ $i==0?'#000':'#333' }};transition:all .2s;text-align:center" onclick="selectVariant(this)">{{ $v->color_name }}</button>
                        @endforeach
                    </div>
                    @endif

                    <div style="border-bottom:1px solid #999;margin-bottom:30px"></div>

                    <!-- Rating Pembeli -->
                    <h2 style="font-size:28px;font-weight:800;color:#000;margin-bottom:30px;text-align:center">Rating Pembeli</h2>
                    
                    <div style="margin-bottom:40px">
                        @for($i=5;$i>=1;$i--)
                        @php $pct = $product->rating_count > 0 ? ($ratingDistribution[$i] / $product->rating_count) * 100 : 0; @endphp
                        <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px">
                            <i class="fas fa-star" style="color:#FFC107;font-size:12px"></i>
                            <span style="font-size:12px;font-weight:600;width:15px">{{ $i }}</span>
                            <div style="flex:1;height:10px;background:#e0e0e0;border-radius:5px;overflow:hidden">
                                <div style="height:100%;background:#FFC107;width:{{ $pct }}%"></div>
                            </div>
                        </div>
                        @endfor
                    </div>

                    <div style="display:flex;flex-direction:column;gap:30px">
                        @forelse($product->reviews as $review)
                        <div>
                            <div style="display:flex;align-items:center;gap:8px;margin-bottom:16px;color:#FFC107;font-size:12px">
                                @for($i=1;$i<=5;$i++)<i class="fas fa-star" style="color:{{ $i<=$review->rating?'#FFC107':'#E0E0E0' }}"></i>@endfor
                                <span style="color:#555;margin-left:8px">{{ $review->created_at->diffForHumans() }}</span>
                            </div>
                            <div style="display:flex;gap:16px">
                                <img src="{{ $review->user->avatar ? asset($review->user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($review->user->full_name) }}" style="width:40px;height:40px;border-radius:50%">
                                <div style="flex:1">
                                    <div style="font-weight:700;font-size:14px;color:#000;margin-bottom:8px">{{ $review->user->full_name }}</div>
                                    <div style="font-size:14px;color:#555;line-height:1.5;margin-bottom:16px">{{ $review->comment }}</div>
                                    
                                    @if($review->seller_reply)
                                    <div style="display:flex;gap:16px">
                                        <img src="{{ asset('logo.png') }}" style="width:40px;height:40px;border-radius:50%;object-fit:cover">
                                        <div style="flex:1">
                                            <div style="font-weight:700;font-size:14px;color:#000;margin-bottom:8px">Penjual</div>
                                            <div style="font-size:14px;color:#555;line-height:1.5">{{ $review->seller_reply }}</div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @empty
                        <p style="text-align:center;color:#666;font-size:14px">Belum ada ulasan.</p>
                        @endforelse
                    </div>

                    <div style="border-bottom:1px solid #999;margin-top:40px;margin-bottom:30px"></div>
                    
                    @if($canReview)
                    <a href="/orders" class="btn-primary-ur">Beri Review Produk Kami</a>
                    @endif
                </div>

                <!-- Kotak Atur Jumlah -->
                <div>
                    <div style="border:1px solid #000;border-radius:12px;padding:24px;background:#fff;position:sticky;top:90px">
                        <div style="font-weight:700;font-size:14px;color:#000;text-align:center;margin-bottom:20px">Atur Jumlah dan Pesan</div>
                        
                        <div style="display:flex;align-items:center;gap:16px;margin-bottom:8px">
                            <img src="{{ $product->primaryImage ? asset($product->primaryImage->image_path) : 'https://placehold.co/50x50' }}" style="width:40px;height:40px;border-radius:8px;object-fit:cover;border:1px solid #eee">
                            <div style="display:flex;align-items:center;border:1px solid #000;border-radius:20px;padding:4px 8px;flex:1;justify-content:space-between">
                                <button type="button" onclick="updateQty(-1)" style="border:none;background:none;cursor:pointer;padding:4px 8px;font-size:14px"><i class="fas fa-minus"></i></button>
                                <input type="number" id="qtyInput" value="{{ $product->min_order }}" min="{{ $product->min_order }}" max="{{ $product->stock }}" style="width:40px;text-align:center;border:none;outline:none;font-weight:600;font-size:14px" onchange="validateQty(this)">
                                <button type="button" onclick="updateQty(1)" style="border:none;background:none;cursor:pointer;padding:4px 8px;font-size:14px"><i class="fas fa-plus"></i></button>
                            </div>
                        </div>
                        <div style="font-size:12px;font-weight:600;color:#000;text-align:right;margin-bottom:24px;margin-right:8px">Jumlah Stok : <span id="stockLabel">{{ $product->stock }}</span></div>

                        <div style="display:flex;flex-direction:column;gap:12px">
                            <button type="button" data-purchase onclick="addToCart(false)" style="padding:12px;border:1px solid #000;border-radius:20px;background:#fff;color:#000;font-weight:600;font-size:13px;cursor:pointer;width:100%">Masukan Keranjang</button>
                            <button type="button" data-purchase onclick="addToCart(true)" style="padding:12px;border:1px solid #000;border-radius:20px;background:#fff;color:#000;font-weight:600;font-size:13px;cursor:pointer;width:100%">Pesan Langsung</button>
                            <a href="/request-product?product_id={{ $product->id }}" style="padding:12px;border:none;border-radius:20px;background:#1a73e8;color:#fff;font-weight:600;font-size:13px;cursor:pointer;width:100%;text-align:center;display:inline-block;text-decoration:none">Request Jumlah Produk</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let selectedVariantId = {{ $product->variants->count() ? $product->variants->first()->id : 'null' }};
const minQty = {{ max(1, $product->min_order) }};
let maxQty = {{ $product->stock }};
let addingToCart = false;

function displayStock() {
    const input = document.getElementById('qtyInput');
    input.max = maxQty;
    input.disabled = maxQty < minQty;
    validateQty(input);
    document.getElementById('stockLabel').textContent = maxQty;
    document.querySelectorAll('[data-purchase]').forEach(button => {
        button.disabled = maxQty < minQty || addingToCart;
    });
}

function selectVariant(btn) {
    document.querySelectorAll('.variant-btn').forEach(b => {
        b.style.borderColor = '#666';
        b.style.color = '#333';
    });
    btn.style.borderColor = '#000';
    btn.style.color = '#000';
    
    selectedVariantId = btn.dataset.id;
    maxQty = Number(btn.dataset.stock);
    document.getElementById('selectedVariantLabel').innerText = btn.dataset.name;
    document.getElementById('productPrice').innerText = formatRupiah(btn.dataset.price);
    displayStock();
}

function updateQty(change) {
    const i = document.getElementById('qtyInput');
    let v = parseInt(i.value) || 0;
    v += change;
    if(v >= minQty && v <= maxQty) i.value = v;
}

function validateQty(input) {
    let v = parseInt(input.value) || 0;
    if (v < minQty) v = minQty;
    if (v > maxQty) v = maxQty;
    input.value = v;
}

async function addToCart(directCheckout) {
    @guest
    window.location.href = '/login';
    return;
    @endguest

    if (addingToCart || maxQty < minQty) return;
    addingToCart = true;
    displayStock();
    try {
        const response = await fetch('/cart/add', {
            method: 'POST',
            headers: {'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF},
            body: JSON.stringify({
                product_id: {{ $product->id }},
                variant_id: selectedVariantId,
                quantity: document.getElementById('qtyInput').value
            })
        });
        const data = await response.json();
        if (!response.ok) {
            showToast(data.message, 'error');
        } else if (directCheckout) {
            location.href = '/cart';
        } else {
            showToast(data.message);
            document.getElementById('cartBadge').innerText = data.cart_count;
        }
    } catch {
        showToast('Produk belum dapat ditambahkan ke keranjang.', 'error');
    } finally {
        addingToCart = false;
        displayStock();
    }
}

const initialVariant = document.querySelector('.variant-btn');
if (initialVariant) {
    selectVariant(initialVariant);
} else {
    displayStock();
}
</script>
@endpush
@endsection
