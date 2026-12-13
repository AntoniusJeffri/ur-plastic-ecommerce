@extends('layouts.admin')
@section('title', 'Manajemen Produk')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
    <h1 style="font-size:24px;font-weight:700">Katalog Produk</h1>
    <a href="/admin/products/create" class="btn-primary-ur"><i class="fas fa-plus"></i> Tambah Produk</a>
</div>

<div class="ur-card">
    <div style="display:flex;justify-content:space-between;margin-bottom:20px;gap:16px;flex-wrap:wrap">
        <form style="display:flex;gap:10px;flex:1">
            <select name="category_id" class="form-control-ur" style="max-width:200px" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach($categories as $c)
                <option value="{{ $c->id }}" {{ request('category_id')==$c->id?'selected':'' }}>{{ $c->name }}</option>
                @endforeach
            </select>
            <div class="search-bar" style="flex:1;max-width:300px">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Cari Nama Produk" value="{{ request('search') }}">
            </div>
        </form>
    </div>

    <table class="ur-table">
        <thead>
            <tr>
                <th style="width:60px">Foto</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td><img src="{{ $product->primaryImage ? asset($product->primaryImage->image_path) : 'https://placehold.co/50x50' }}" style="width:50px;height:50px;border-radius:6px;object-fit:cover"></td>
                <td>
                    <div style="font-weight:600;font-size:14px;max-width:250px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $product->name }}</div>
                    @if($product->is_featured) <span style="background:var(--warning);color:#fff;font-size:10px;padding:2px 6px;border-radius:4px;font-weight:600">Featured</span> @endif
                </td>
                <td>{{ $product->category->name }}</td>
                <td>
                    <div style="font-weight:600;color:var(--primary)">{{ $product->formatted_price }}</div>
                    @if($product->is_discount) <div style="font-size:11px;color:var(--danger)"><del>Rp {{ number_format($product->price,0,',','.') }}</del> ({{ $product->discount_percent }}%)</div> @endif
                </td>
                <td>{{ $product->stock }}</td>
                <td>
                    @if($product->is_active) <span class="badge-status success">Aktif</span>
                    @else <span class="badge-status danger">Nonaktif</span> @endif
                </td>
                <td>
                    <div style="display:flex;gap:8px">
                        <a href="/admin/products/{{ $product->id }}/edit" class="btn-outline-ur" style="padding:6px 12px;font-size:12px" title="Edit"><i class="fas fa-edit"></i></a>
                        <form action="/admin/products/{{ $product->id }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-danger-ur" style="padding:6px 12px;font-size:12px" title="Hapus"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--text-muted)">Tidak ada data produk.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top:20px">{{ $products->withQueryString()->links('vendor.pagination.simple-default') }}</div>
</div>
@endsection
