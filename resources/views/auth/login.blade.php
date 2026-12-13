@extends('layouts.user')
@section('title', 'Login')
@section('content')
<div class="auth-page">
    <div class="auth-left">
        <div class="auth-brand">
            <img src="{{ asset('logo.png') }}" alt="Logo" style="height:60px;margin-bottom:10px;object-fit:contain">
            <h2>UR-PLASTIC</h2>
            <p>Kemasan Plastik Berkualitas Tinggi</p>
        </div>
    </div>
    <div class="auth-right">
        <div class="auth-form">
            <h2>Selamat Datang Kembali</h2>
            <p class="subtitle">Silahkan Masukkan Detail Akun Untuk Melanjutkan</p>
            @if($errors->any())
                <div style="background:#FFEBEE;color:var(--danger);padding:10px 14px;border-radius:8px;margin-bottom:16px;font-size:13px">
                    {{ $errors->first() }}
                </div>
            @endif
            <form method="POST" action="/login">
                @csrf
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Email</label>
                    <input type="email" name="email" class="form-control-ur" value="{{ old('email') }}" required placeholder="Masukkan email Anda">
                </div>
                <div class="form-group" style="position:relative">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" id="loginPass" class="form-control-ur" required placeholder="Masukkan password">
                    <button type="button" onclick="togglePass('loginPass',this)" style="position:absolute;right:12px;top:38px;background:none;border:none;cursor:pointer;color:var(--text-muted)">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;font-size:13px">
                    <label><input type="checkbox" name="remember"> Ingat saya</label>
                    <a href="#" style="color:var(--primary)">Forgot Your Password?</a>
                </div>
                <button type="submit" class="btn-primary-ur" style="width:100%;justify-content:center;padding:14px">Sign In</button>
                <div style="text-align:center;margin:20px 0;color:var(--text-muted);font-size:13px">Or</div>
                <div style="display:flex;gap:12px;justify-content:center;margin-bottom:20px">
                    <button type="button" style="width:50px;height:50px;border-radius:50%;border:1px solid var(--border);background:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center">
                        <img src="{{ asset('Google.png') }}" alt="Google" style="width:24px;height:24px;object-fit:contain">
                    </button>
                    <button type="button" style="width:50px;height:50px;border-radius:50%;border:1px solid var(--border);background:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center">
                        <img src="{{ asset('facebook.png') }}" alt="Facebook" style="width:24px;height:24px;object-fit:contain">
                    </button>
                    <button type="button" style="width:50px;height:50px;border-radius:50%;border:1px solid var(--border);background:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center">
                        <img src="{{ asset('apple-logo.png') }}" alt="Apple" style="width:24px;height:24px;object-fit:contain">
                    </button>
                </div>
                <p style="text-align:center;font-size:13px">Don't have an account? <a href="/register" style="color:var(--primary);font-weight:600">Sign Up</a></p>
            </form>
        </div>
    </div>
</div>
<script>
function togglePass(id,btn){const i=document.getElementById(id);if(i.type==='password'){i.type='text';btn.innerHTML='<i class="fas fa-eye-slash"></i>'}else{i.type='password';btn.innerHTML='<i class="fas fa-eye"></i>'}}
</script>
@endsection
