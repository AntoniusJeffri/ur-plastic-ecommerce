@extends('layouts.user')
@section('title', 'Contact WA')
@section('content')
<div class="page-header" style="text-align:left;background:var(--primary-dark)">
    <div class="container">
        <h1 style="font-size:36px;color:#fff">Contact WA</h1>
    </div>
</div>

<div class="container" style="padding:60px 24px">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:50px;align-items:start">
        <!-- Left Column: WA Card -->
        <div style="border:1px solid var(--border);border-radius:12px;padding:30px;background:#fff;position:relative">
            <!-- WA Logo Top Left -->
            <div style="display:flex;align-items:center;gap:8px;color:#25D366;font-weight:700;font-size:18px;margin-bottom:40px">
                <i class="fab fa-whatsapp" style="font-size:24px"></i> WhatsApp
            </div>
            
            <div style="text-align:center">
                <!-- Main Logo -->
                <img src="{{ asset('logo.png') }}" alt="UR-PLASTIC" style="height:100px;object-fit:contain;margin-bottom:16px">
                
                <!-- Brand Name with Verified Icon -->
                <div style="font-size:18px;font-weight:800;color:var(--primary-dark);font-family:'Poppins',sans-serif;display:flex;align-items:center;justify-content:center;gap:6px;margin-bottom:40px">
                    UR-PLASTIC <i class="fas fa-check-circle" style="color:#1DA1F2;font-size:16px"></i>
                </div>
                
                <!-- Buttons -->
                <div style="display:flex;flex-direction:column;gap:16px;max-width:280px;margin:0 auto">
                    <a href="https://wa.me/6281285298920" target="_blank" style="display:block;background:#4CAF50;color:#fff;text-align:center;padding:12px;border-radius:24px;font-weight:600;font-size:18px;text-decoration:none;border:1px solid #388E3C">Buka aplikasi</a>
                    
                    <a href="https://web.whatsapp.com/send?phone=6281285298920" target="_blank" style="display:block;background:#fff;color:#000;text-align:center;padding:12px;border-radius:24px;font-weight:600;font-size:18px;text-decoration:none;border:1px solid var(--border)">Lanjutkan ke WA web</a>
                </div>
                
                <div style="margin:30px 0 20px;font-size:16px;font-weight:700;color:#000">ATAU</div>
                
                <a href="mailto:urplastic@gmail.com" style="color:var(--text-muted);text-decoration:none;font-size:16px">Hubungi lewat E-mail</a>
            </div>
        </div>

        <!-- Right Column: Contact Info -->
        <div>
            <h2 style="font-size:24px;font-weight:800;color:#000;margin-bottom:30px">Informasi Kontak</h2>
            
            <div style="display:flex;flex-direction:column;gap:24px;margin-bottom:40px">
                <!-- Address -->
                <div style="display:flex;gap:16px">
                    <div style="width:40px;height:40px;border-radius:50%;background:#e8f4fd;color:var(--primary);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:18px">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <div style="font-weight:700;font-size:14px;color:#000;margin-bottom:4px">Address</div>
                        <div style="font-size:13px;color:var(--text-muted);line-height:1.5">Jl. Pedongkelan Raya No.7, RT.2/RW.13, Cengkareng Tim., Kecamatan Cengkareng, Kota Jakarta Barat, Daerah Khusus Ibukota Jakarta 11730</div>
                    </div>
                </div>
                
                <!-- Phone -->
                <div style="display:flex;gap:16px">
                    <div style="width:40px;height:40px;border-radius:50%;background:#e8f4fd;color:var(--primary);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:18px">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <div>
                        <div style="font-weight:700;font-size:14px;color:#000;margin-bottom:4px">Phone</div>
                        <div style="font-size:13px;color:var(--text-muted)">+62 812 8529 89200</div>
                    </div>
                </div>
                
                <!-- Email -->
                <div style="display:flex;gap:16px">
                    <div style="width:40px;height:40px;border-radius:50%;background:#e8f4fd;color:var(--primary);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:18px">
                        <i class="far fa-envelope"></i>
                    </div>
                    <div>
                        <div style="font-weight:700;font-size:14px;color:#000;margin-bottom:4px">Email</div>
                        <a href="mailto:urplastic@gmail.com" style="font-size:13px;color:var(--text-muted);text-decoration:underline">urplastic@gmail.com</a>
                    </div>
                </div>
                
                <!-- Business Hours -->
                <div style="display:flex;gap:16px">
                    <div style="width:40px;height:40px;border-radius:50%;background:#e8f4fd;color:var(--primary);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:18px">
                        <i class="far fa-clock"></i>
                    </div>
                    <div>
                        <div style="font-weight:700;font-size:14px;color:#000;margin-bottom:4px">Business Hours</div>
                        <div style="font-size:13px;color:var(--text-muted)">Senin - Jumat, (08.00-21.00)</div>
                    </div>
                </div>
            </div>
            
            <!-- Map -->
            <div style="border-radius:12px;overflow:hidden;height:250px;border:1px solid var(--border)">
                <iframe src="https://maps.google.com/maps?q=Jl.%20Pedongkelan%20Raya%20No.7,%20RT.2/RW.13,%20Cengkareng%20Tim.,%20Jakarta%20Barat&t=&z=15&ie=UTF8&iwloc=&output=embed" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </div>
</div>
@endsection
