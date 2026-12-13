@extends('layouts.admin')
@section('title', 'Edit Produk')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
    <div style="display:flex;align-items:center;gap:16px">
        <a href="/admin/products" class="btn-outline-ur" style="padding:8px 12px"><i class="fas fa-arrow-left"></i></a>
        <h1 style="font-size:24px;font-weight:700">Edit Produk: {{ $product->name }}</h1>
    </div>
</div>

<form action="/admin/products/{{ $product->id }}" method="POST" enctype="multipart/form-data" style="display:flex;gap:24px;align-items:flex-start">
    @csrf
    @method('PUT')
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
                <input type="text" name="name" class="form-control-ur" value="{{ old('name', $product->name) }}" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Kategori*</label>
                    <select name="category_id" class="form-control-ur" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $c)
                        <option value="{{ $c->id }}" {{ old('category_id', $product->category_id)==$c->id?'selected':'' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Kondisi</label>
                    <select name="condition" class="form-control-ur">
                        <option value="baru" {{ old('condition', $product->condition)=='baru'?'selected':'' }}>Baru</option>
                        <option value="bekas" {{ old('condition', $product->condition)=='bekas'?'selected':'' }}>Bekas</option>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Deskripsi Produk*</label>
                <textarea name="description" class="form-control-ur" style="min-height:200px" required>{{ old('description', $product->description) }}</textarea>
            </div>
        </div>

        <div class="ur-card">
            <h3 style="font-size:16px;font-weight:700;margin-bottom:20px;border-bottom:1px solid var(--border);padding-bottom:12px">Harga & Stok</h3>
            <div class="form-row" style="grid-template-columns:1fr 1fr 1fr">
                <div class="form-group">
                    <label>Harga (Rp)*</label>
                    <input type="number" name="price" class="form-control-ur" value="{{ old('price', $product->price) }}" min="0" required>
                </div>
                <div class="form-group">
                    <label>Stok*</label>
                    <input type="number" name="stock" class="form-control-ur" value="{{ old('stock', $product->stock) }}" min="0" required>
                </div>
                <div class="form-group">
                    <label>Min. Pembelian*</label>
                    <input type="number" name="min_order" class="form-control-ur" value="{{ old('min_order', $product->min_order) }}" min="1" required>
                </div>
            </div>
            <div class="form-row" style="grid-template-columns:1fr 1fr 1fr">
                <div class="form-group">
                    <label>Berat Satuan (Gram)*</label>
                    <input type="number" name="weight_gram" class="form-control-ur" value="{{ old('weight_gram', $product->weight_gram) }}" min="1" required>
                </div>
                <div class="form-group">
                    <label>Status Diskon</label>
                    <div style="margin-top:10px">
                        <label><input type="checkbox" name="is_discount" value="1" {{ old('is_discount', $product->is_discount)?'checked':'' }} onchange="document.getElementById('discPct').style.display=this.checked?'block':'none'"> Aktifkan Diskon</label>
                    </div>
                </div>
                <div class="form-group" id="discPct" style="display:{{ old('is_discount', $product->is_discount)?'block':'none' }}">
                    <label>Persentase Diskon (%)</label>
                    <input type="number" name="discount_percent" class="form-control-ur" value="{{ old('discount_percent', $product->discount_percent) }}" min="1" max="99">
                </div>
            </div>
        </div>
    </div>
    
    <aside style="width:340px">
        <div class="ur-card">
            <h3 style="font-size:16px;font-weight:700;margin-bottom:20px;border-bottom:1px solid var(--border);padding-bottom:12px">Pengaturan</h3>
            <div style="margin-bottom:16px">
                <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-weight:500">
                    <input type="checkbox" name="is_active" value="1" {{ $product->is_active?'checked':'' }} style="width:18px;height:18px"> Tampilkan Produk
                </label>
            </div>
            <div style="margin-bottom:20px">
                <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-weight:500">
                    <input type="checkbox" name="is_featured" value="1" {{ $product->is_featured?'checked':'' }} style="width:18px;height:18px"> Jadikan Produk Unggulan
                </label>
                <div style="font-size:12px;color:var(--text-muted);margin-left:28px">Produk akan tampil di halaman utama</div>
            </div>
        </div>

        <div class="ur-card">
            <h3 style="font-size:16px;font-weight:700;margin-bottom:20px;border-bottom:1px solid var(--border);padding-bottom:12px">Foto Produk</h3>
            <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px">
                @foreach($product->images as $img)
                <div style="position:relative;width:60px;height:80px" id="img-container-{{ $img->id }}">
                    <img src="{{ asset($img->image_path) }}" onerror="this.src='https://placehold.co/60x60?text=No+Img'" style="width:60px;height:60px;object-fit:cover;border-radius:6px;border:{{ $img->is_primary?'2px solid var(--primary)':'none' }};display:block">
                    <button type="button" onclick="deleteImage({{ $img->id }})" style="position:absolute;top:-5px;right:-5px;background:var(--danger);color:#fff;border:none;border-radius:50%;width:20px;height:20px;font-size:10px;cursor:pointer;display:flex;align-items:center;justify-content:center"><i class="fas fa-times"></i></button>
                    <div style="text-align:center;margin-top:6px">
                        <input type="radio" name="primary_image_id" value="{{ $img->id }}" {{ $img->is_primary?'checked':'' }} title="Jadikan Utama" style="cursor:pointer">
                    </div>
                </div>
                @endforeach
            </div>
            <div id="deletedImagesContainer"></div>
            <div style="font-size:12px;color:var(--text-muted);margin-bottom:12px">Pilih radio button di bawah gambar untuk menjadikan foto utama. Tambah foto baru:</div>
            <input type="file" name="images[]" class="form-control-ur" accept="image/*" multiple style="margin-bottom:16px">
        </div>

        <button type="submit" class="btn-primary-ur" style="width:100%;justify-content:center;padding:14px;font-size:16px">Update Produk</button>
    </aside>
</form>

@push('scripts')
<script>
function deleteImage(id) {
    if(!confirm('Hapus foto ini?')) return;
    document.getElementById('img-container-'+id).style.display = 'none';
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'deleted_images[]';
    input.value = id;
    document.getElementById('deletedImagesContainer').appendChild(input);
}
</script>
@endpush
@endsection
