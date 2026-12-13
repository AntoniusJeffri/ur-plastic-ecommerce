@extends('layouts.admin')
@section('title', 'Kategori Produk')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
    <h1 style="font-size:24px;font-weight:700">Kategori Produk</h1>
</div>

<div style="display:flex;gap:24px;align-items:flex-start">
    <div style="flex:1;min-width:0">
        <div class="ur-card">
            <table class="ur-table">
                <thead><tr><th>Ikon</th><th>Nama Kategori</th><th>Jumlah Produk</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @foreach($categories as $cat)
                    <tr>
                        <td><div style="width:40px;height:40px;border-radius:8px;background:var(--bg-light);display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:18px"><i class="{{ $cat->icon ?? 'fas fa-box' }}"></i></div></td>
                        <td style="font-weight:600">{{ $cat->name }}</td>
                        <td>{{ $cat->products_count }} Produk</td>
                        <td>@if($cat->is_active) <span class="badge-status success">Aktif</span> @else <span class="badge-status danger">Nonaktif</span> @endif</td>
                        <td>
                            <div style="display:flex;gap:8px">
                                <button type="button" class="btn-outline-ur" style="padding:6px 12px;font-size:12px" onclick="editCat({{ $cat->id }}, '{{ $cat->name }}', '{{ $cat->icon }}', {{ $cat->is_active }})"><i class="fas fa-edit"></i></button>
                                <form action="/admin/categories/{{ $cat->id }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-danger-ur" style="padding:6px 12px;font-size:12px"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    
    <aside style="width:340px">
        <div class="ur-card" id="formCard">
            <h3 style="font-size:16px;font-weight:700;margin-bottom:20px;border-bottom:1px solid var(--border);padding-bottom:12px" id="formTitle">Tambah Kategori Baru</h3>
            <form action="/admin/categories" method="POST" id="catForm">
                @csrf
                <input type="hidden" name="_method" id="methodInput" value="POST">
                <div class="form-group">
                    <label>Nama Kategori*</label>
                    <input type="text" name="name" id="nameInput" class="form-control-ur" required>
                </div>
                <div class="form-group">
                    <label>Class Ikon FontAwesome</label>
                    <input type="text" name="icon" id="iconInput" class="form-control-ur" placeholder="Cth: fas fa-box">
                    <div style="font-size:12px;color:var(--text-muted);margin-top:4px"><a href="https://fontawesome.com/v6/search?m=free" target="_blank" style="color:var(--primary)">Cari Ikon</a></div>
                </div>
                <div class="form-group" style="margin-bottom:20px">
                    <label style="display:flex;align-items:center;gap:10px;cursor:pointer">
                        <input type="checkbox" name="is_active" id="activeInput" value="1" checked> Kategori Aktif
                    </label>
                </div>
                <div style="display:flex;gap:12px">
                    <button type="button" class="btn-outline-ur" style="flex:1;display:none" id="cancelBtn" onclick="resetForm()">Batal</button>
                    <button type="submit" class="btn-primary-ur" style="flex:2;justify-content:center" id="submitBtn">Simpan</button>
                </div>
            </form>
        </div>
    </aside>
</div>

@push('scripts')
<script>
function editCat(id, name, icon, isActive) {
    document.getElementById('formTitle').innerText = 'Edit Kategori';
    document.getElementById('catForm').action = '/admin/categories/' + id;
    document.getElementById('methodInput').value = 'PUT';
    document.getElementById('nameInput').value = name;
    document.getElementById('iconInput').value = icon;
    document.getElementById('activeInput').checked = isActive;
    document.getElementById('cancelBtn').style.display = 'block';
    document.getElementById('submitBtn').innerText = 'Update';
}
function resetForm() {
    document.getElementById('formTitle').innerText = 'Tambah Kategori Baru';
    document.getElementById('catForm').action = '/admin/categories';
    document.getElementById('methodInput').value = 'POST';
    document.getElementById('nameInput').value = '';
    document.getElementById('iconInput').value = '';
    document.getElementById('activeInput').checked = true;
    document.getElementById('cancelBtn').style.display = 'none';
    document.getElementById('submitBtn').innerText = 'Simpan';
}
</script>
@endpush
@endsection
