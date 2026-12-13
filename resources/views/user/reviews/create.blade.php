@extends('layouts.user')
@section('title', 'Review Produk')
@section('content')
<div class="page-header"><div class="container"><h1>Review Produk</h1></div></div>
<div class="container" style="padding:40px 24px">
    <div style="display:flex; gap:40px; padding:40px; border:1px solid #ccc; border-radius:12px; max-width:1000px; margin:0 auto; background:#fff;">
        <aside style="width:300px; flex-shrink:0;">
            <img src="{{ $product->primaryImage ? asset($product->primaryImage->image_path) : 'https://placehold.co/300x300' }}" style="width:100%; height:300px; object-fit:cover; border-radius:12px; margin-bottom:16px; border:1px solid #eee;">
            
            <div style="display:flex; gap:12px; margin-bottom:20px;">
                @foreach($product->images->take(3) as $img)
                    <img src="{{ asset($img->image_path) }}" style="width:calc(33.33% - 8px); aspect-ratio:1; object-fit:cover; border-radius:8px; border:1px solid #eee;">
                @endforeach
                @for($i = $product->images->count(); $i < 3; $i++)
                     <div style="width:calc(33.33% - 8px); aspect-ratio:1; background:#f9f9f9; border-radius:8px; border:1px solid #eee;"></div>
                @endfor
            </div>

            <h3 style="font-size:16px; font-weight:700; text-align:center; line-height:1.4; color:#111;">{{ $product->name }}</h3>
        </aside>
        
        <div style="flex-grow:1;">
            <form action="/reviews" method="POST">
                @csrf
                <input type="hidden" name="order_id" value="{{ $order->id }}">
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="rating" id="ratingInput" value="4">
                
                <h3 style="font-size:24px; font-weight:700; margin-bottom:16px; color:#111;">Rating Produk</h3>
                <div style="margin-bottom:30px">
                    <div style="display:flex; gap:8px; font-size:40px; cursor:pointer; margin-bottom:12px" id="starsContainer">
                        <i class="fas fa-star" data-val="1" style="color:#FFD700; -webkit-text-stroke:1px #333;"></i>
                        <i class="fas fa-star" data-val="2" style="color:#FFD700; -webkit-text-stroke:1px #333;"></i>
                        <i class="fas fa-star" data-val="3" style="color:#FFD700; -webkit-text-stroke:1px #333;"></i>
                        <i class="fas fa-star" data-val="4" style="color:#FFD700; -webkit-text-stroke:1px #333;"></i>
                        <i class="fas fa-star" data-val="5" style="color:#FFF; -webkit-text-stroke:1px #333;"></i>
                    </div>
                    <div id="ratingLabel" style="font-weight:700; font-size:16px; color:#111;">"Bagus"</div>
                </div>

                <h3 style="font-size:24px; font-weight:700; margin-bottom:16px; color:#111;">Komentar Produk</h3>
                <textarea name="comment" style="width:100%; min-height:180px; padding:16px; border:1px solid #888; border-radius:12px; font-size:15px; font-family:inherit; margin-bottom:24px; resize:vertical; outline:none;" placeholder='"Ceritakan pengalaman Anda dengan produk ini..."' required></textarea>

                <div style="display:flex; justify-content:flex-end; gap:16px">
                    <a href="/orders" class="btn-outline-ur" style="padding:10px 32px; border-radius:8px; font-weight:600;">Batal</a>
                    <button type="submit" class="btn-primary-ur" style="padding:10px 32px; border-radius:8px; font-weight:600;">Kirim Review</button>
                </div>
            </form>
        </div>
    </div>
</div>
@push('scripts')
<script>
const labels = ['"Sangat Buruk"', '"Kurang"', '"Cukup"', '"Bagus"', '"Sangat Bagus"'];
const stars = document.querySelectorAll('#starsContainer i');
stars.forEach(s => {
    s.addEventListener('mouseover', function(){
        const v = parseInt(this.dataset.val);
        stars.forEach(st => st.style.color = parseInt(st.dataset.val) <= v ? '#FFD700' : '#FFF');
    });
    s.addEventListener('mouseout', function(){
        const v = parseInt(document.getElementById('ratingInput').value);
        stars.forEach(st => st.style.color = parseInt(st.dataset.val) <= v ? '#FFD700' : '#FFF');
    });
    s.addEventListener('click', function(){
        const v = parseInt(this.dataset.val);
        document.getElementById('ratingInput').value = v;
        document.getElementById('ratingLabel').innerText = labels[v-1];
    });
});
</script>
@endpush
@endsection
