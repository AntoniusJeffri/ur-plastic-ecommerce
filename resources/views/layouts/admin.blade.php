<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - UR-PLASTIC</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/urplastic.css') }}">
    <style>
        .admin-sidebar { width: 250px; background: #fff; border-right: 1px solid var(--border); }
        .admin-sidebar .sidebar-logo { color: var(--primary-dark); }
        .admin-sidebar .sidebar-menu li a { color: var(--text-dark); border-left: 3px solid transparent; }
        .admin-sidebar .sidebar-menu li a:hover, .admin-sidebar .sidebar-menu li a.active { background: var(--bg-light); color: var(--primary); border-left-color: var(--primary); }
    </style>
    @stack('styles')
</head>
<body>
    <div class="admin-layout">
        <aside class="admin-sidebar" id="sidebar">
            <div class="sidebar-logo" style="display:flex;align-items:center;gap:10px;padding:20px;font-family:'Poppins',sans-serif;font-weight:800;font-size:18px">
                <img src="{{ asset('logo.png') }}" alt="Logo" style="height:24px;object-fit:contain">
                UR-PLASTIC
                <span style="font-size:12px;color:var(--text-muted);font-weight:normal;margin-left:auto">ADMIN</span>
            </div>
            <ul class="sidebar-menu">
                <li><a href="/admin/dashboard" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i> Dashboard</a></li>
                <li style="padding:12px 20px 4px;font-size:11px;color:var(--text-muted);font-weight:700;letter-spacing:1px">MANAJEMEN</li>
                <li><a href="/admin/orders" class="{{ request()->is('admin/orders*') ? 'active' : '' }}"><i class="fas fa-shopping-cart"></i> Pesanan</a></li>
                <li><a href="/admin/products" class="{{ request()->is('admin/products*') ? 'active' : '' }}"><i class="fas fa-box"></i> Produk</a></li>
                <li><a href="/admin/categories" class="{{ request()->is('admin/categories*') ? 'active' : '' }}"><i class="fas fa-tags"></i> Kategori</a></li>
                <li style="padding:12px 20px 4px;font-size:11px;color:var(--text-muted);font-weight:700;letter-spacing:1px">PENGGUNA</li>
                <li><a href="/admin/users" class="{{ request()->is('admin/users*') ? 'active' : '' }}"><i class="fas fa-users"></i> Pelanggan</a></li>
                <li><a href="/admin/notifications" class="{{ request()->is('admin/notifications*') ? 'active' : '' }}"><i class="fas fa-bell"></i> Notifikasi Broadcast</a></li>
                <li style="padding:12px 20px 4px;font-size:11px;color:var(--text-muted);font-weight:700;letter-spacing:1px">PEMASARAN</li>
                <li><a href="/admin/promos" class="{{ request()->is('admin/promos*') ? 'active' : '' }}"><i class="fas fa-percentage"></i> Promo & Diskon</a></li>
                <li style="border-top:1px solid var(--border);margin-top:10px;padding-top:10px">
                    <form action="/logout" method="POST">@csrf<button type="submit" style="width:100%;text-align:left;padding:12px 20px;background:none;border:none;cursor:pointer;color:var(--danger);font-family:'Poppins',sans-serif;font-weight:500"><i class="fas fa-sign-out-alt" style="width:20px"></i> Logout</button></form>
                </li>
            </ul>
        </aside>
        
        <main class="admin-content">
            <header class="admin-topbar">
                <button type="button" style="background:none;border:none;font-size:20px;cursor:pointer;color:var(--text-dark)" onclick="document.getElementById('sidebar').classList.toggle('open')"><i class="fas fa-bars"></i></button>
                <div style="display:flex;align-items:center;gap:16px">
                    <a href="/" target="_blank" class="btn-outline-ur" style="padding:6px 12px;font-size:12px"><i class="fas fa-external-link-alt"></i> Kunjungi Toko</a>
                    <div style="display:flex;align-items:center;gap:10px">
                        <img src="{{ auth()->user()->avatar ? asset(auth()->user()->avatar) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->full_name) }}" style="width:36px;height:36px;border-radius:50%">
                        <div style="font-size:14px;font-weight:600">{{ auth()->user()->first_name }}</div>
                    </div>
                </div>
            </header>
            
            <div class="admin-body">
                @if(session('success'))
                <div style="background:#E8F5E9;color:var(--success);padding:14px 20px;border-radius:8px;margin-bottom:20px;display:flex;align-items:center;gap:10px">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
                @endif
                @if(session('error'))
                <div style="background:#FFEBEE;color:var(--danger);padding:14px 20px;border-radius:8px;margin-bottom:20px;display:flex;align-items:center;gap:10px">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                </div>
                @endif
                
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        function formatRupiah(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }
    </script>
    @stack('scripts')
</body>
</html>
