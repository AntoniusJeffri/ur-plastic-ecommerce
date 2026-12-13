@extends('layouts.user')
@section('title', 'Katalog Produk')
@section('content')
<div class="page-header"><div class="container"><h1>Katalog Produk</h1></div></div>
<div class="container">
    <div class="content-layout">
        <aside>
            <div class="sidebar-filter">
                <h3>Etalase Toko ({{ $totalProducts }})</h3>
                <ul>
                    <li><a href="/products" class="{{ !request('category') && !request('discount') ? 'active' : '' }}">Semua Produk</a></li>
                    <li><a href="/products?sort=bestseller" class="{{ request('sort')=='bestseller' ? 'active' : '' }}">Produk Terjual</a></li>
                    <li><a href="/products?discount=1" class="{{ request('discount') ? 'active' : '' }}">Special Diskon</a></li>
                    @foreach($categories as $cat)
                    <li><a href="/products?category={{ $cat->slug }}" class="{{ request('category')==$cat->slug ? 'active' : '' }}">{{ $cat->name }} ({{ $cat->products_count }})</a></li>
                    @endforeach
                </ul>
            </div>
        </aside>
        <div class="main-content">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:12px">
                <div class="search-bar" style="flex:1;max-width:400px">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Cari kebutuhan anda di sini" value="{{ request('q') }}">
                </div>
                <select onchange="location.href='/products?sort='+this.value+'&category={{ request('category') }}'" class="form-control-ur" style="width:auto">
                    <option value="">Urutkan</option>
                    <option value="price_asc" {{ request('sort')=='price_asc'?'selected':'' }}>Harga Terendah</option>
                    <option value="price_desc" {{ request('sort')=='price_desc'?'selected':'' }}>Harga Tertinggi</option>
                    <option value="newest" {{ request('sort')=='newest'?'selected':'' }}>Terbaru</option>
                    <option value="bestseller" {{ request('sort')=='bestseller'?'selected':'' }}>Terlaris</option>
                </select>
            </div>
            <div class="products-grid">
                @forelse($products as $product)
                <a href="/products/{{ $product->slug }}" class="card-product">
                    <img src="{{ $product->primaryImage ? asset($product->primaryImage->image_path) : 'https://placehold.co/300x300/E3F2FD/1565C0?text='.urlencode(Str::limit($product->name,20)) }}" alt="{{ $product->name }}" class="product-img">
                    <div class="product-info">
                        <div class="product-name">{{ $product->name }}</div>
                        <div class="product-price">{{ $product->formatted_price }}</div>
                        <div class="product-meta">
                            <span>{{ number_format($product->sold_count) }} Terjual</span>
                            <span class="star-rating">@for($i=1;$i<=5;$i++)<i class="fas fa-star" style="color:{{ $i<=round($product->rating_avg)?'#FFC107':'#E0E0E0' }}"></i>@endfor</span>
                        </div>
                    </div>
                </a>
                @empty
                <p style="grid-column:1/-1;text-align:center;padding:40px;color:var(--text-muted)">Tidak ada produk ditemukan.</p>
                @endforelse
            </div>
            <div class="pagination">{{ $products->withQueryString()->links('vendor.pagination.simple-default') }}</div>
        </div>
    </div>
</div>
@push('scripts')
<script>
let searchTimer;
document.getElementById('searchInput').addEventListener('input', function(){
    clearTimeout(searchTimer);
    searchTimer = setTimeout(()=>{
        location.href='/products?q='+this.value+'&category={{ request("category") }}';
    }, 800);
});
</script>
@endpush
@endsection
