@extends('layouts.user')
@section('title', 'Request Jumlah Produk')
@section('content')
<div class="page-header" style="text-align:left;background:var(--primary-dark)">
    <div class="container">
        <h1 style="font-size:36px;color:#fff">Request Jumlah Produk</h1>
    </div>
</div>

<div class="container" style="padding:60px 24px">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:50px;align-items:start">
        <!-- Left Column: Form -->
        <div style="background:#fff;padding:40px;border-radius:12px;border:1px solid var(--border);box-shadow:0 2px 10px rgba(0,0,0,0.02)">
            <h2 style="font-size:24px;font-weight:800;color:#000;margin-bottom:30px">Request Jumlah Produk</h2>
            <form action="/request-product" method="POST">
                @csrf
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:20px">
                    <div>
                        <label style="font-weight:600;font-size:14px;color:#000;margin-bottom:8px;display:block">Nama Lengkap</label>
                        <input type="text" name="full_name" class="form-control-ur" placeholder="Your name" style="background:#fcfcfc;border:1px solid #e0e0e0;border-radius:6px;padding:12px;width:100%" required>
                    </div>
                    <div>
                        <label style="font-weight:600;font-size:14px;color:#000;margin-bottom:8px;display:block">Nama Perusahaan</label>
                        <input type="text" name="company_name" class="form-control-ur" placeholder="Company name" style="background:#fcfcfc;border:1px solid #e0e0e0;border-radius:6px;padding:12px;width:100%">
                    </div>
                </div>
                
                <div style="margin-bottom:20px">
                    <label style="font-weight:600;font-size:14px;color:#000;margin-bottom:8px;display:block">Alamat Email</label>
                    <input type="email" name="email" class="form-control-ur" placeholder="your@email.com" style="background:#fcfcfc;border:1px solid #e0e0e0;border-radius:6px;padding:12px;width:100%" required>
                </div>
                
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:20px">
                    <div>
                        <label style="font-weight:600;font-size:14px;color:#000;margin-bottom:8px;display:block">Tipe Produk</label>
                        <select name="product_type" class="form-control-ur" style="background:#fcfcfc;border:1px solid #e0e0e0;border-radius:6px;padding:12px;width:100%" required>
                            <option value="">Select product type</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->name }}">{{ $cat->name }}</option>
                            @endforeach
                            <option value="Custom">Kemasan Custom</option>
                        </select>
                    </div>
                    <div>
                        <label style="font-weight:600;font-size:14px;color:#000;margin-bottom:8px;display:block">Jumlah Produk</label>
                        <input type="number" name="quantity" class="form-control-ur" min="1" placeholder="e.g. 10,000 pcs" style="background:#fcfcfc;border:1px solid #e0e0e0;border-radius:6px;padding:12px;width:100%" required>
                    </div>
                </div>
                
                <div style="margin-bottom:24px">
                    <label style="font-weight:600;font-size:14px;color:#000;margin-bottom:8px;display:block">Pesan</label>
                    <textarea name="message" class="form-control-ur" rows="4" style="background:#fcfcfc;border:1px solid #e0e0e0;border-radius:6px;padding:12px;width:100%;resize:vertical"></textarea>
                </div>
                
                <button type="submit" class="btn-primary-ur" style="padding:12px 24px;border-radius:6px;font-weight:600;font-size:15px;background:#1a73e8;border:none">Kirim Request</button>
            </form>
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
                        <a href=\"mailto:urplastic@gmail.com\" style=\"font-size:13px;color:var(--text-muted);text-decoration:underline\">urplastic@gmail.com</a>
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
