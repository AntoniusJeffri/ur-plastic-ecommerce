@extends('layouts.user')
@section('title', 'Tentang Kami')
@section('content')
<div class="page-header" style="text-align:left;background:var(--primary-dark)">
    <div class="container">
        <h1 style="font-size:36px;color:#fff">Tentang Kami</h1>
    </div>
</div>

<div class="container" style="padding:60px 24px">
    <div class="content-layout" style="grid-template-columns:1fr 1fr;gap:40px;align-items:center;padding:0;margin-bottom:60px">
        <div>
            <div style="display:inline-block;border:1px solid var(--primary);color:var(--primary);padding:6px 16px;border-radius:20px;font-size:12px;font-weight:700;margin-bottom:20px">
                #1 Platform Kemasan Plastik Andalan Anda
            </div>
            <h2 style="font-size:32px;font-weight:800;color:var(--primary-dark);line-height:1.3;margin-bottom:20px">
                Produk Kemasan Plastik <br>
                <span style="color:var(--success)">Berkualitas Tinggi Untuk</span> <br>
                Keperluan Kosmetik & Medis Anda
            </h2>
            <p style="color:var(--text-muted);font-size:15px;line-height:1.8">
                UR-Plastic adalah penyedia solusi kemasan plastik berkualitas tinggi yang khusus dirancang untuk industri kosmetik dan medis. Kami menghadirkan produk kemasan yang tidak hanya aman dan higienis, tetapi juga tahan lama dan estetis, sehingga mampu melindungi isi produk sekaligus meningkatkan nilai profesional tampilan merek Anda. Dengan fokus pada inovasi dan standar kualitas tinggi, UR-Plastic berkomitmen mendukung bisnis Anda melalui kemasan yang fungsional, menarik, dan sesuai dengan kebutuhan regulasi di bidang kesehatan dan kecantikan.
            </p>
        </div>
        <div style="text-align:center">
            <img src="{{ asset('logo.png') }}" alt="UR-PLASTIC" style="width:100%;max-width:300px;object-fit:contain">
            <div style="font-size:32px;font-weight:800;color:var(--primary-dark);margin-top:20px;font-family:'Poppins',sans-serif">UR-PLASTIC</div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:30px">
        <div style="border:1px solid var(--primary);border-radius:12px;padding:30px;background:#fff">
            <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px">
                <div style="width:40px;height:40px;background:var(--success);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:20px;opacity:0.2;position:absolute"></div>
                <i class="fas fa-leaf" style="color:var(--success);font-size:20px;z-index:1;margin-left:10px"></i>
                <h3 style="font-size:20px;font-weight:700;color:var(--text-dark)">Visi Perusahaan</h3>
            </div>
            <p style="color:var(--text-muted);font-size:14px;line-height:1.6">
                Menjadi penyedia kemasan plastik terkemuka yang inovatif dan berkualitas tinggi, dipercaya oleh industri kosmetik dan medis untuk menghadirkan solusi kemasan aman, estetis, dan berkelanjutan.
            </p>
        </div>
        
        <div style="border:1px solid var(--primary);border-radius:12px;padding:30px;background:#fff">
            <div style="display:flex;align-items:center;gap:16px;margin-bottom:20px">
                <div style="width:40px;height:40px;background:var(--primary);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:20px;opacity:0.2;position:absolute"></div>
                <i class="fas fa-shield-alt" style="color:var(--primary);font-size:20px;z-index:1;margin-left:10px"></i>
                <h3 style="font-size:20px;font-weight:700;color:var(--text-dark)">Misi Perusahaan</h3>
            </div>
            <p style="color:var(--text-muted);font-size:14px;line-height:1.6">
                Menyediakan kemasan plastik yang aman, higienis, dan tahan lama untuk industri kosmetik dan medis, dengan mengutamakan kualitas, estetika, dan fungsionalitas. Kami berkomitmen mendukung pertumbuhan bisnis klien melalui solusi kemasan inovatif yang profesional, sambil menerapkan praktik produksi yang ramah lingkungan dan berkelanjutan.
            </p>
        </div>
    </div>
</div>
@endsection
