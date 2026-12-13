<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="UR-PLASTIC - Solusi Kemasan Plastik Berkualitas Untuk Keperluan Kosmetik & Medis">
    <title>@yield('title', 'UR-PLASTIC') - Kemasan Plastik Berkualitas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/urplastic.css') }}">
    @stack('styles')
</head>
<body>
    {{-- NAVBAR --}}
    <nav class="navbar-ur">
        <div class="nav-container">
            <a href="/" class="logo" style="display:flex;align-items:center;gap:10px">
                <img src="{{ asset('logo.png') }}" alt="Logo" style="height:32px;object-fit:contain">
                <span>UR-PLASTIC</span>
            </a>
            <div class="nav-right">
                @guest
                    <a href="/cart" class="nav-icon" title="Keranjang"><i class="fas fa-shopping-cart"></i></a>
                    <a href="/login" class="btn-outline-ur">Masuk</a>
                    <a href="/register" class="btn-primary-ur">Daftar</a>
                @else
                    <a href="/orders" class="nav-icon" title="Riwayat"><i class="fas fa-clock-rotate-left"></i></a>
                    <a href="/cart" class="nav-icon" title="Keranjang">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="badge-count" id="cartBadge">0</span>
                    </a>
                    <a href="/notifications" class="nav-icon" title="Notifikasi">
                        <i class="fas fa-bell"></i>
                        <span class="badge-count" id="notifBadge">0</span>
                    </a>
                    <div class="avatar-dropdown">
                        <img src="{{ auth()->user()->avatar ? asset(auth()->user()->avatar) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->full_name).'&background=1565C0&color=fff' }}" alt="Avatar" class="avatar-img">
                        <div class="dropdown-menu">
                            <a href="/profile"><i class="fas fa-user-edit"></i> Edit Profil</a>
                            <a href="/orders"><i class="fas fa-receipt"></i> Riwayat Transaksi</a>
                            <form action="/logout" method="POST">@csrf
                                <button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button>
                            </form>
                        </div>
                    </div>
                @endguest
            </div>
        </div>
    </nav>
    <div class="nav-links-bar">
        <ul>
            <li><a href="/about">Tentang Kami</a></li>
            <li><a href="/products">Produk</a></li>
            <li><a href="/faq">FAQ</a></li>
            <li><a href="/contact">Kontak Kami</a></li>
        </ul>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
    <div style="background:#E8F5E9;color:var(--success);padding:12px 24px;text-align:center;font-size:14px">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div style="background:#FFEBEE;color:var(--danger);padding:12px 24px;text-align:center;font-size:14px">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    </div>
    @endif

    {{-- CONTENT --}}
    @yield('content')

    {{-- FOOTER --}}
    <footer class="footer-ur">
        <div class="footer-container">
            <div>
                <div class="footer-logo"><img src="{{ asset('logo.png') }}" alt="Logo" style="height:28px;object-fit:contain;margin-right:8px"> UR-PLASTIC</div>
                <p style="font-size:13px;opacity:.7;margin-bottom:12px">More Information</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-x-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div>
                <h4>Navigasi Cepat</h4>
                <ul>
                    <li><a href="/products">Katalog Produk</a></li>
                    <li><a href="/about">Tentang Kami</a></li>
                    <li><a href="/request-product">Request Produk</a></li>
                    <li><a href="/faq">FAQ</a></li>
                </ul>
            </div>
            <div>
                <h4>Kategori Produk</h4>
                <ul>
                    <li><a href="/products?category=pot-cream">Pot Cream</a></li>
                    <li><a href="/products?category=pot-urine">Pot Urine</a></li>
                    <li><a href="/products?category=kemasan-kosmetik">Kemasan Kosmetik</a></li>
                    <li><a href="/products?category=accesories-kemasan">Accesories Kemasan</a></li>
                    <li><a href="/products?category=sendok-obat">Sendok Obat</a></li>
                </ul>
            </div>
            <div>
                <h4>Kontak Kami</h4>
                <div class="contact-item"><i class="fas fa-map-marker-alt"></i><span>Jl. Pedongkelan Raya No.7, RT.2/RW.13, Cengkareng Tim., Kecamatan Cengkareng, Kota Jakarta Barat, Daerah Khusus Ibukota Jakarta 11730</span></div>
                <div class="contact-item"><i class="fas fa-phone"></i><span>+62 812 8529 89200</span></div>
                <div class="contact-item"><i class="fas fa-envelope"></i><span>urplastic@gmail.com</span></div>
                <div class="contact-item"><i class="fas fa-clock"></i><span>Senin - Jumat (08.00-21.00)</span></div>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; 2026 UR-PLASTIC. All Rights Reserved | Privacy Policy | Terms & Conditions
        </div>
    </footer>

    <div class="toast-container" id="toastContainer"></div>

    <script>
    const CSRF = document.querySelector('meta[name="csrf-token"]').content;

    function showToast(msg, type='success') {
        const c = document.getElementById('toastContainer');
        const t = document.createElement('div');
        t.className = 'toast ' + type;
        t.textContent = msg;
        c.appendChild(t);
        setTimeout(() => t.remove(), 3000);
    }

    function formatRupiah(n) {
        return 'Rp ' + Number(n).toLocaleString('id-ID');
    }

    @auth
    fetch('/cart/count', {headers:{'X-Requested-With':'XMLHttpRequest'}})
        .then(r=>r.json()).then(d=>{
            const b=document.getElementById('cartBadge');
            if(b) b.textContent=d.count||0;
        }).catch(()=>{});
    @endauth
    </script>
    @stack('scripts')
</body>
</html>
