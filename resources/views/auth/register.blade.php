@extends('layouts.user')
@section('title', 'Register')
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
            <h2>Selamat Datang</h2>
            <p class="subtitle">Silahkan Masukkan Data Berikut Untuk Melanjutkan</p>
            @if($errors->any())
                <div style="background:#FFEBEE;color:var(--danger);padding:10px 14px;border-radius:8px;margin-bottom:16px;font-size:13px">
                    @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
                </div>
            @endif
            <form method="POST" action="/register">
                @csrf
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control-ur" value="{{ old('email') }}" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="first_name" class="form-control-ur" value="{{ old('first_name') }}" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="last_name" class="form-control-ur" value="{{ old('last_name') }}" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control-ur" required>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control-ur" required>
                </div>
                <button type="submit" class="btn-primary-ur" style="width:100%;justify-content:center;padding:14px">Sign Up</button>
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
                <p style="text-align:center;font-size:13px">Already have an account? <a href="/login" style="color:var(--primary);font-weight:600">Log In</a></p>
            </form>
        </div>
    </div>
</div>
@endsection
