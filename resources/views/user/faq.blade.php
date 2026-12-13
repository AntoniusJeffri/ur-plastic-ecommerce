@extends('layouts.user')
@section('title', 'FAQ')
@section('content')
<div class="page-header" style="text-align:center">
    <div class="container">
        <h1>FAQ</h1>
        <p style="margin-top:10px;opacity:.8">Memberikan Jawaban Terkait Pertanyaan Anda Tentang Produk</p>
    </div>
</div>
<div class="container" style="padding:60px 24px;max-width:800px">
    <div class="faq-container">
        <div class="faq-item" style="margin-bottom:16px;border:1px solid var(--border);border-radius:8px;overflow:hidden;background:#fff">
            <button class="faq-btn" style="width:100%;text-align:left;padding:20px;background:none;border:none;font-weight:600;font-size:16px;cursor:pointer;display:flex;justify-content:space-between;align-items:center;font-family:'Poppins'">
                1. Apa bahan utama dalam pembuatan produk? <i class="fas fa-chevron-down" style="transition:transform .3s"></i>
            </button>
            <div class="faq-content" style="padding:0 20px 20px;color:var(--text-muted);font-size:14px;line-height:1.6;display:block">
                Bahan utama dalam pembuatan produk kemasan UR-Plastic adalah plastik dengan kualitas tinggi dan tahapan seleksi bahan yang ketat.
            </div>
        </div>
        
        <div class="faq-item" style="margin-bottom:16px;border:1px solid var(--border);border-radius:8px;overflow:hidden;background:#fff">
            <button class="faq-btn" style="width:100%;text-align:left;padding:20px;background:none;border:none;font-weight:600;font-size:16px;cursor:pointer;display:flex;justify-content:space-between;align-items:center;font-family:'Poppins'">
                2. Bagaimana saya menyelesaikan masalah transaksi? <i class="fas fa-chevron-down" style="transition:transform .3s"></i>
            </button>
            <div class="faq-content" style="padding:0 20px 20px;color:var(--text-muted);font-size:14px;line-height:1.6;display:none">
                Anda dapat menghubungi tim customer service kami melalui halaman Kontak Kami atau mengirimkan email langsung beserta nomor transaksi Anda.
            </div>
        </div>

        <div class="faq-item" style="margin-bottom:16px;border:1px solid var(--border);border-radius:8px;overflow:hidden;background:#fff">
            <button class="faq-btn" style="width:100%;text-align:left;padding:20px;background:none;border:none;font-weight:600;font-size:16px;cursor:pointer;display:flex;justify-content:space-between;align-items:center;font-family:'Poppins'">
                3. Bagaimana saya memesan produk dengan jumlah banyak? <i class="fas fa-chevron-down" style="transition:transform .3s"></i>
            </button>
            <div class="faq-content" style="padding:0 20px 20px;color:var(--text-muted);font-size:14px;line-height:1.6;display:none">
                Untuk pemesanan dalam jumlah besar (di atas 2000 pcs), Anda dapat menggunakan fitur "Request Jumlah Produk" yang tersedia di halaman detail produk atau menu utama.
            </div>
        </div>

        <div class="faq-item" style="margin-bottom:16px;border:1px solid var(--border);border-radius:8px;overflow:hidden;background:#fff">
            <button class="faq-btn" style="width:100%;text-align:left;padding:20px;background:none;border:none;font-weight:600;font-size:16px;cursor:pointer;display:flex;justify-content:space-between;align-items:center;font-family:'Poppins'">
                4. Bagaimana saya menghubungi owner produk? <i class="fas fa-chevron-down" style="transition:transform .3s"></i>
            </button>
            <div class="faq-content" style="padding:0 20px 20px;color:var(--text-muted);font-size:14px;line-height:1.6;display:none">
                Silahkan kunjungi halaman Contact WA untuk terhubung langsung dengan tim kami via WhatsApp.
            </div>
        </div>

        <div class="faq-item" style="margin-bottom:16px;border:1px solid var(--border);border-radius:8px;overflow:hidden;background:#fff">
            <button class="faq-btn" style="width:100%;text-align:left;padding:20px;background:none;border:none;font-weight:600;font-size:16px;cursor:pointer;display:flex;justify-content:space-between;align-items:center;font-family:'Poppins'">
                5. Bagaimana jika barang habis? <i class="fas fa-chevron-down" style="transition:transform .3s"></i>
            </button>
            <div class="faq-content" style="padding:0 20px 20px;color:var(--text-muted);font-size:14px;line-height:1.6;display:none">
                Anda dapat menghubungi kami untuk melakukan pre-order, dan kami akan menginformasikan estimasi waktu produksi dan pengiriman.
            </div>
        </div>
    </div>

    <div class="ur-card" style="margin-top:40px;text-align:center;background:var(--bg-light);border:1px solid var(--border)">
        <h3 style="font-size:20px;font-weight:700;margin-bottom:10px">Masih Memiliki Pertanyaan?</h3>
        <p style="color:var(--text-muted);margin-bottom:20px">Tim Kami Siap Melayani Anda</p>
        <a href="/contact" class="btn-primary-ur">Hubungi Kami</a>
    </div>
</div>
@push('scripts')
<script>
document.querySelectorAll('.faq-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const content = btn.nextElementSibling;
        const icon = btn.querySelector('i');
        const isVisible = content.style.display === 'block';
        content.style.display = isVisible ? 'none' : 'block';
        icon.style.transform = isVisible ? 'rotate(0)' : 'rotate(180deg)';
        btn.style.color = isVisible ? 'var(--text-dark)' : 'var(--primary)';
    });
});
</script>
@endpush
@endsection
