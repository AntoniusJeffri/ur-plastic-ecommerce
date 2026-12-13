@extends('layouts.admin')
@section('title', 'Tambah Produk Baru')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
    <div style="display:flex;align-items:center;gap:16px">
        <a href="/admin/products" class="btn-outline-ur" style="padding:8px 12px"><i class="fas fa-arrow-left"></i></a>
        <h1 style="font-size:24px;font-weight:700">Tambah Produk Baru</h1>
    </div>
</div>

<form action="/admin/products" method="POST" enctype="multipart/form-data" style="display:flex;gap:24px;align-items:flex-start">
    @csrf
    <div style="flex:1;min-width:0">
        <div class="ur-card">
            <h3 style="font-size:16px;font-weight:700;margin-bottom:20px;border-bottom:1px solid var(--border);padding-bottom:12px">Informasi Dasar</h3>
            @if($errors->any())
            <div style="background:#FFEBEE;color:var(--danger);padding:10px 14px;border-radius:8px;margin-bottom:20px;font-size:13px">
                @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
            @endif
            <div class="form-group">
                <label>Nama Produk*</label>
                <input type="text" name="name" class="form-control-ur" value="{{ old('name') }}" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Kategori*</label>
                    <select name="category_id" class="form-control-ur" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ old('category_id')==$c->id?'selected':'' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Kondisi</label>
                    <select name="condition" class="form-control-ur">
                        <option value="baru" {{ old('condition')=='baru'?'selected':'' }}>Baru</option>
                        <option value="bekas" {{ old('condition')=='bekas'?'selected':'' }}>Bekas</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Deskripsi Produk*</label>
                <textarea name="description" class="form-control-ur" style="min-height:200px" required>{{ old('description') }}</textarea>
            </div>
        </div>

        <div class="ur-card">
            <h3 style="font-size:16px;font-weight:700;margin-bottom:20px;border-bottom:1px solid var(--border);padding-bottom:12px">Harga & Stok</h3>
            <div class="form-row" style="grid-template-columns:1fr 1fr 1fr">
                <div class="form-group">
                    <label>Harga (Rp)*</label>
                    <input type="number" name="price" class="form-control-ur" value="{{ old('price') }}" min="0" required>
                </div>
                <div class="form-group">
                    <label>Stok*</label>
                    <input type="number" name="stock" class="form-control-ur" value="{{ old('stock') }}" min="0" required>
                </div>
                <div class="form-group">
                    <label>Min. Pembelian*</label>
                    <input type="number" name="min_order" class="form-control-ur" value="{{ old('min_order', 1) }}" min="1" required>
                </div>
            </div>
            <div class="form-row" style="grid-template-columns:1fr 1fr 1fr">
                <div class="form-group">
                    <label>Berat Satuan (Gram)*</label>
                    <input type="number" name="weight_gram" class="form-control-ur" value="{{ old('weight_gram') }}" min="1" required>
                </div>
                <div class="form-group">
                    <label>Status Diskon</label>
                    <div style="margin-top:10px">
                        <label><input type="checkbox" name="is_discount" value="1" {{ old('is_discount')?'checked':'' }} onchange="document.getElementById('discPct').style.display=this.checked?'block':'none'"> Aktifkan Diskon</label>
                    </div>
                </div>
                <div class="form-group" id="discPct" style="display:{{ old('is_discount')?'block':'none' }}">
                    <label>Persentase Diskon (%)</label>
                    <input type="number" name="discount_percent" class="form-control-ur" value="{{ old('discount_percent') }}" min="1" max="99">
                </div>
            </div>
        </div>

        <div class="ur-card">
            <h3 style="font-size:16px;font-weight:700;margin-bottom:20px;border-bottom:1px solid var(--border);padding-bottom:12px">Varian Warna (Opsional)</h3>
            <div id="variantContainer">
                <div class="form-row variant-row" style="grid-template-columns:2fr 1fr 1fr auto;align-items:end;margin-bottom:16px">
                    <div class="form-group" style="margin:0"><label>Nama Warna</label><input type="text" name="variant_names[]" class="form-control-ur" placeholder="Cth: Merah"></div>
                    <div class="form-group" style="margin:0"><label>Kode Hex</label><input type="color" name="variant_codes[]" class="form-control-ur" style="padding:2px;height:42px"></div>
                    <div class="form-group" style="margin:0"><label>Stok Varian</label><input type="number" name="variant_stocks[]" class="form-control-ur" min="0" placeholder="0"></div>
                    <button type="button" class="btn-danger-ur" style="padding:10px 14px" onclick="this.parentElement.remove()"><i class="fas fa-trash"></i></button>
                </div>
            </div>
            <button type="button" class="btn-outline-ur" onclick="addVariant()"><i class="fas fa-plus"></i> Tambah Varian</button>
        </div>
    </div>
    
    <aside style="width:340px">
        <div class="ur-card">
            <h3 style="font-size:16px;font-weight:700;margin-bottom:20px;border-bottom:1px solid var(--border);padding-bottom:12px">Pengaturan</h3>
            <div style="margin-bottom:16px">
                <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-weight:500">
                    <input type="checkbox" name="is_active" value="1" checked style="width:18px;height:18px"> Tampilkan Produk
                </label>
            </div>
            <div style="margin-bottom:20px">
                <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-weight:500">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured')?'checked':'' }} style="width:18px;height:18px"> Jadikan Produk Unggulan
                </label>
                <div style="font-size:12px;color:var(--text-muted);margin-left:28px">Produk akan tampil di halaman utama</div>
            </div>
        </div>

        <div class="ur-card">
            <h3 style="font-size:16px;font-weight:700;margin-bottom:20px;border-bottom:1px solid var(--border);padding-bottom:12px">Foto Produk</h3>
            <div style="font-size:12px;color:var(--text-muted);margin-bottom:12px">Pilih hingga 5 foto. Foto pertama akan menjadi foto utama (Thumbnail). Format: JPG/PNG, Max: 2MB.</div>
            <input type="file" name="images[]" class="form-control-ur" accept="image/*" multiple style="margin-bottom:16px">
        </div>

        <button type="submit" class="btn-primary-ur" style="width:100%;justify-content:center;padding:14px;font-size:16px">Simpan Produk</button>
    </aside>
</form>

@push('scripts')
<script>
function addVariant() {
    const c = document.getElementById('variantContainer');
    const r = document.createElement('div');
    r.className = 'form-row variant-row';
    r.style.cssText = 'grid-template-columns:2fr 1fr 1fr auto;align-items:end;margin-bottom:16px';
    r.innerHTML = `
        <div class="form-group" style="margin:0"><input type="text" name="variant_names[]" class="form-control-ur" placeholder="Cth: Biru"></div>
        <div class="form-group" style="margin:0"><input type="color" name="variant_codes[]" class="form-control-ur" style="padding:2px;height:42px"></div>
        <div class="form-group" style="margin:0"><input type="number" name="variant_stocks[]" class="form-control-ur" min="0" placeholder="0"></div>
        <button type="button" class="btn-danger-ur" style="padding:10px 14px" onclick="this.parentElement.remove()"><i class="fas fa-trash"></i></button>
    `;
    c.appendChild(r);
}
</script>
@endpush
@endsection
