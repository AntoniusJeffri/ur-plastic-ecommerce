@extends('layouts.user')
@section('title', 'Edit Profil')
@section('content')
<div class="page-header"><div class="container"><h1>EDIT PROFIL</h1></div></div>
<div class="container" style="padding:40px 24px">
    <form action="/profile" method="POST" enctype="multipart/form-data" class="content-layout" style="padding:0">
        @csrf
        @method('PUT')
        
        <aside style="text-align:center">
            <div class="ur-card">
                <div style="position:relative;width:150px;height:150px;margin:0 auto 20px;border-radius:50%;overflow:hidden;border:4px solid var(--primary);cursor:pointer" onclick="document.getElementById('avatarInput').click()">
                    <img src="{{ $user->avatar ? asset($user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($user->full_name).'&size=150' }}" id="avatarPreview" style="width:100%;height:100%;object-fit:cover">
                    <div style="position:absolute;bottom:0;left:0;right:0;background:rgba(0,0,0,.5);color:#fff;padding:8px 0;font-size:12px"><i class="fas fa-camera"></i> Ubah Foto</div>
                </div>
                <input type="file" name="avatar" id="avatarInput" accept="image/*" style="display:none" onchange="previewAvatar(this)">
                <h3 style="font-size:18px;font-weight:700">{{ $user->full_name }}</h3>
                <p style="color:var(--text-muted);font-size:14px;text-transform:capitalize">{{ $user->role }}</p>
            </div>
        </aside>
        
        <div class="main-content">
            <div class="ur-card">
                <h2 style="font-size:20px;font-weight:700;margin-bottom:24px;border-bottom:2px solid var(--border);padding-bottom:12px">EDIT PROFIL</h2>
                
                @if($errors->any())
                <div style="background:#FFEBEE;color:var(--danger);padding:10px 14px;border-radius:8px;margin-bottom:20px;font-size:13px">
                    @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
                </div>
                @endif

                <div class="form-row">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="first_name" class="form-control-ur" value="{{ old('first_name', $user->first_name) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="last_name" class="form-control-ur" value="{{ old('last_name', $user->last_name) }}" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Email <span style="font-size:12px;color:var(--success)">(Terverifikasi)</span></label>
                        <input type="email" class="form-control-ur" value="{{ $user->email }}" readonly style="background:var(--bg-light);color:var(--text-muted)">
                    </div>
                    <div class="form-group">
                        <label>No Handphone</label>
                        <input type="text" name="phone" class="form-control-ur" value="{{ old('phone', $user->phone) }}">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Provinsi / Kota</label>
                        <input type="text" name="province_city" class="form-control-ur" value="{{ old('province_city', $user->province_city) }}">
                    </div>
                    <div class="form-group">
                        <label>Negara</label>
                        <input type="text" name="country" class="form-control-ur" value="{{ old('country', $user->country) }}">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control-ur" placeholder="Tuliskan sedikit tentang Anda">{{ old('description', $user->description) }}</textarea>
                </div>
                
                <div style="text-align:right;margin-top:30px">
                    <button type="submit" class="btn-primary-ur">Simpan Perubahan</button>
                </div>
            </div>
        </div>
    </form>
</div>
@push('scripts')
<script>
function previewAvatar(input) {
    if(input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById('avatarPreview').src = e.target.result;
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
