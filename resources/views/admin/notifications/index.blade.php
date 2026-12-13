@extends('layouts.admin')
@section('title', 'Notifikasi Broadcast')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
    <h1 style="font-size:24px;font-weight:700">Notifikasi Broadcast</h1>
</div>

<div style="display:flex;gap:24px;align-items:flex-start">
    <div style="flex:1;min-width:0">
        <div class="ur-card">
            <h3 style="font-size:16px;font-weight:700;margin-bottom:20px;border-bottom:1px solid var(--border);padding-bottom:12px">Riwayat Broadcast Terakhir</h3>
            <div style="display:flex;flex-direction:column;gap:12px">
                @forelse($notifications as $notif)
                @php $colors = ['orders'=>'var(--primary)','shipping'=>'var(--warning)','promotions'=>'var(--danger)','system'=>'var(--success)']; @endphp
                <div style="border:1px solid var(--border);border-radius:8px;padding:16px;display:flex;gap:16px;align-items:flex-start">
                    <div style="width:40px;height:40px;border-radius:50%;background:{{ $colors[$notif->type] }}15;color:{{ $colors[$notif->type] }};display:flex;align-items:center;justify-content:center;font-size:18px">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <div style="flex:1">
                        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:4px">
                            <div style="font-weight:600">{{ $notif->title }}</div>
                            <div style="font-size:12px;color:var(--text-muted)">{{ $notif->created_at->format('d M Y, H:i') }}</div>
                        </div>
                        <div style="font-size:13px;color:var(--text-dark);line-height:1.5;margin-bottom:8px">{{ $notif->message }}</div>
                        <div style="display:flex;gap:10px;font-size:12px">
                            <span style="background:var(--bg-light);padding:2px 8px;border-radius:10px;color:var(--text-muted)">Target: {{ $notif->user_id ? 'Spesifik' : 'Semua Pelanggan' }}</span>
                            <span style="background:var(--bg-light);padding:2px 8px;border-radius:10px;color:var(--text-muted);text-transform:capitalize">Tipe: {{ $notif->type }}</span>
                        </div>
                    </div>
                </div>
                @empty
                <div style="text-align:center;padding:40px;color:var(--text-muted)">Belum ada riwayat broadcast.</div>
                @endforelse
            </div>
            <div style="margin-top:20px">{{ $notifications->links('vendor.pagination.simple-default') }}</div>
        </div>
    </div>
    
    <aside style="width:380px">
        <div class="ur-card">
            <h3 style="font-size:16px;font-weight:700;margin-bottom:20px;border-bottom:1px solid var(--border);padding-bottom:12px">Kirim Broadcast Baru</h3>
            <form action="/admin/notifications/broadcast" method="POST">
                @csrf
                <div class="form-group">
                    <label>Target Penerima*</label>
                    <select name="target" id="targetSelect" class="form-control-ur" required onchange="document.getElementById('specificUsers').style.display=this.value==='specific'?'block':'none'">
                        <option value="all">Semua Pelanggan</option>
                        <option value="specific">Pelanggan Spesifik</option>
                    </select>
                </div>
                
                <div class="form-group" id="specificUsers" style="display:none">
                    <label>Pilih Pelanggan (Bisa pilih >1)*</label>
                    <select name="user_ids[]" class="form-control-ur" multiple style="height:100px">
                        @foreach($users as $u)
                        <option value="{{ $u->id }}">{{ $u->full_name }} ({{ $u->email }})</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Tipe Notifikasi*</label>
                    <select name="type" class="form-control-ur" required>
                        <option value="promotions">Promosi / Info Diskon</option>
                        <option value="system">Informasi Sistem / Umum</option>
                        <option value="orders">Update Pesanan</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Judul Pesan*</label>
                    <input type="text" name="title" class="form-control-ur" required placeholder="Cth: Promo Flash Sale 12.12!">
                </div>
                
                <div class="form-group">
                    <label>Isi Pesan*</label>
                    <textarea name="message" class="form-control-ur" required placeholder="Tuliskan isi pesan broadcast di sini..."></textarea>
                </div>
                
                <button type="submit" class="btn-primary-ur" style="width:100%;justify-content:center"><i class="fas fa-paper-plane"></i> Kirim Broadcast</button>
            </form>
        </div>
    </aside>
</div>
@endsection
