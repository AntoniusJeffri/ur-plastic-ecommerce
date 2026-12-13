@extends('layouts.user')
@section('title', 'Beranda')
@section('content')

{{-- HERO --}}
<section class="hero-section">
    <div class="hero-container">
        <div class="hero-text">
            <h1>Solusi Kemasan Plastik Berkualitas Untuk Keperluan Kosmetik & Medis Anda</h1>
            <p>Diproduksi dengan bahan plastik berkualitas tinggi. Melayani pembelian online dan custom design</p>
            <a href="/products" class="btn-primary-ur" style="background:#fff;color:var(--primary);font-size:16px;padding:14px 36px;">
                Lihat Produk <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        <div class="hero-image">
            <img src="{{ asset('hero-image.png') }}" alt="Produk UR-PLASTIC" style="width:100%;max-width:500px;object-fit:contain">
        </div>
    </div>
</section>

{{-- CATEGORIES --}}
<section class="categories-section" id="about">
    <h2 class="section-title">Kategori Unggulan</h2>
    <div class="categories-grid">
        @foreach($categories as $cat)
        <a href="/products?category={{ $cat->slug }}" class="category-card">
            <div class="cat-icon"><i class="{{ $cat->icon ?? 'fas fa-box' }}"></i></div>
            <h4>{{ $cat->name }}</h4>
        </a>
        @endforeach
        <a href="/request-product" class="category-card">
            <div class="cat-icon" style="background:linear-gradient(135deg,#FF9800,#E65100)"><i class="fas fa-plus-circle"></i></div>
            <h4>Request Produk</h4>
        </a>
    </div>
</section>

{{-- FEATURED PRODUCTS --}}
@if($featuredProducts->count())
<section style="padding:0 0 60px;max-width:1280px;margin:0 auto;">
    <h2 class="section-title">Produk Unggulan</h2>
    <div class="products-grid" style="padding:0 24px;">
        @foreach($featuredProducts as $product)
        <a href="/products/{{ $product->slug }}" class="card-product">
            <img src="{{ $product->primaryImage ? asset($product->primaryImage->image_path) : 'https://placehold.co/300x300/E3F2FD/1565C0?text='.urlencode($product->name) }}" alt="{{ $product->name }}" class="product-img">
            <div class="product-info">
                <div class="product-name">{{ $product->name }}</div>
                <div class="product-price">{{ $product->formatted_price }}</div>
                <div class="product-meta">
                    <span>{{ number_format($product->sold_count) }} Terjual</span>
                    <span class="star-rating">
                        @for($i=1;$i<=5;$i++)
                            <i class="fas fa-star{{ $i <= round($product->rating_avg) ? '' : '-half-alt' }}"></i>
                        @endfor
                    </span>
                </div>
            </div>
        </a>
        @endforeach
    </div>
</section>
@endif

@endsection
