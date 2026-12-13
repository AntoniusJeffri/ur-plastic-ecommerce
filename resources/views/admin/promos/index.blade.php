@extends('layouts.admin')
@section('title', 'Promo & Diskon')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
    <h1 style="font-size:24px;font-weight:700">Manajemen Promo</h1>
    <a href="/admin/promos/create" class="btn-primary-ur"><i class="fas fa-plus"></i> Tambah Promo</a>
</div>

<div class="ur-card">
    <table class="ur-table">
        <thead>
            <tr>
                <th>Kode Promo</th>
                <th>Deskripsi</th>
                <th>Nilai Diskon</th>
                <th>Berlaku Hingga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($promos as $promo)
            <tr>
                <td><div style="background:var(--bg-light);padding:4px 10px;border-radius:6px;font-family:monospace;font-weight:700;display:inline-block;letter-spacing:1px;color:var(--primary-dark)">{{ $promo->code }}</div></td>
                <td>{{ $promo->description }}</td>
                <td style="font-weight:600;color:var(--danger)">
                    {{ $promo->discount_type === 'percent' ? $promo->discount_value.'%' : 'Rp '.number_format($promo->discount_value,0,',','.') }}
                </td>
                <td>{{ $promo->expired_at ? Carbon\Carbon::parse($promo->expired_at)->format('d M Y') : 'Tanpa Batas' }}</td>
                <td>
                    @if($promo->is_active && (!$promo->expired_at || Carbon\Carbon::parse($promo->expired_at)->isFuture()))
                        <span class="badge-status success">Aktif</span>
                    @else
                        <span class="badge-status danger">Tidak Aktif</span>
                    @endif
                </td>
                <td>
                    <div style="display:flex;gap:8px">
                        <a href="/admin/promos/{{ $promo->id }}/edit" class="btn-outline-ur" style="padding:6px 12px;font-size:12px" title="Edit"><i class="fas fa-edit"></i></a>
                        <form action="/admin/promos/{{ $promo->id }}" method="POST" onsubmit="return confirm('Hapus promo ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-danger-ur" style="padding:6px 12px;font-size:12px" title="Hapus"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text-muted)">Tidak ada data promo.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top:20px">{{ $promos->links('vendor.pagination.simple-default') }}</div>
</div>
@endsection
