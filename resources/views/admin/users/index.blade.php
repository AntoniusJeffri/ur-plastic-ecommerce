@extends('layouts.admin')
@section('title', 'Pelanggan')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
    <h1 style="font-size:24px;font-weight:700">Pelanggan</h1>
</div>

<div class="ur-card">
    <table class="ur-table">
        <thead>
            <tr>
                <th>Pelanggan</th>
                <th>Kontak</th>
                <th>Lokasi</th>
                <th>Total Pesanan</th>
                <th>Bergabung</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:12px">
                        <img src="{{ $user->avatar ? asset($user->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($user->full_name) }}" style="width:40px;height:40px;border-radius:50%">
                        <div style="font-weight:600">{{ $user->full_name }}</div>
                    </div>
                </td>
                <td>
                    <div>{{ $user->email }}</div>
                    <div style="font-size:12px;color:var(--text-muted)">{{ $user->phone ?? '-' }}</div>
                </td>
                <td>{{ $user->province_city ?? '-' }}</td>
                <td style="font-weight:600">{{ $user->orders_count }} Transaksi</td>
                <td>{{ $user->created_at->format('d M Y') }}</td>
                <td>
                    <div style="display:flex;gap:8px">
                        <a href="/admin/users/{{ $user->id }}" class="btn-outline-ur" style="padding:6px 12px;font-size:12px"><i class="fas fa-eye"></i> Profil</a>
                        <form action="/admin/users/{{ $user->id }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?');" style="margin:0">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-outline-ur" style="padding:6px 12px;font-size:12px;color:var(--danger);border-color:var(--danger)"><i class="fas fa-trash"></i> Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text-muted)">Tidak ada data pelanggan.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top:20px">{{ $users->links('vendor.pagination.simple-default') }}</div>
</div>
@endsection
