@extends('layouts.admin')
@section('title', 'Edit Promo')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
    <div style="display:flex;align-items:center;gap:16px">
        <a href="/admin/promos" class="btn-outline-ur" style="padding:8px 12px"><i class="fas fa-arrow-left"></i></a>
        <h1 style="font-size:24px;font-weight:700">Edit Promo</h1>
    </div>
</div>

<div class="ur-card" style="max-width:800px">
    <form action="/admin/promos/{{ $promo->id }}" method="POST">
        @csrf @method('PUT')
        @if($errors->any())
        <div style="background:#FFEBEE;color:var(--danger);padding:10px 14px;border-radius:8px;margin-bottom:20px;font-size:13px">
            @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
        </div>
        @endif
        
        <div class="form-group">
            <label>Kode Promo*</label>
            <input type="text" name="code" class="form-control-ur" style="text-transform:uppercase" value="{{ old('code', $promo->code) }}" required>
        </div>
        
        <div class="form-group">
            <label>Deskripsi*</label>
            <input type="text" name="description" class="form-control-ur" value="{{ old('description', $promo->description) }}" required>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label>Tipe Diskon*</label>
                <select name="discount_type" class="form-control-ur" required>
                    <option value="percent" {{ old('discount_type', $promo->discount_type)=='percent'?'selected':'' }}>Persentase (%)</option>
                    <option value="fixed" {{ old('discount_type', $promo->discount_type)=='fixed'?'selected':'' }}>Nominal (Rp)</option>
                </select>
            </div>
            <div class="form-group">
                <label>Nilai Diskon*</label>
                <input type="number" name="discount_value" class="form-control-ur" min="1" value="{{ old('discount_value', $promo->discount_value) }}" required>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label>Min. Pembelian (Rp)</label>
                <input type="number" name="min_purchase" class="form-control-ur" min="0" value="{{ old('min_purchase', $promo->min_purchase) }}">
            </div>
            <div class="form-group">
                <label>Maks. Diskon (Rp)</label>
                <input type="number" name="max_discount" class="form-control-ur" min="0" value="{{ old('max_discount', $promo->max_discount) }}">
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label>Batas Penggunaan</label>
                <input type="number" name="usage_limit" class="form-control-ur" min="1" value="{{ old('usage_limit', $promo->usage_limit) }}">
            </div>
            <div class="form-group">
                <label>Berlaku Hingga</label>
                <input type="date" name="expired_at" class="form-control-ur" value="{{ old('expired_at', $promo->expired_at ? \Carbon\Carbon::parse($promo->expired_at)->format('Y-m-d') : '') }}">
            </div>
        </div>
        
        <div class="form-group" style="margin:20px 0">
            <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-weight:500">
                <input type="checkbox" name="is_active" value="1" {{ $promo->is_active?'checked':'' }} style="width:18px;height:18px"> Promo Aktif
            </label>
        </div>
        
        <div style="text-align:right">
            <button type="submit" class="btn-primary-ur">Update Promo</button>
        </div>
    </form>
</div>
@endsection
