@extends('layouts.user')
@section('title', 'Notifikasi')
@section('content')
<div class="page-header"><div class="container"><h1>Notifikasi</h1></div></div>
<div class="container" style="padding:40px 24px">
    <div class="content-layout" style="padding:0">
        <aside>
            <div class="search-bar" style="margin-bottom:20px">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Cari Notifikasi" onkeypress="if(event.key==='Enter')location.href='/notifications?search='+this.value">
            </div>
            <div class="sidebar-filter">
                <ul style="display:flex;flex-direction:column;gap:5px">
                    <li><a href="/notifications" class="{{ !request('type') ? 'active' : '' }}"><i class="fas fa-envelope" style="width:24px"></i> Inbox @if($inboxCount) <span style="float:right;background:var(--danger);color:#fff;border-radius:10px;padding:2px 8px;font-size:12px;line-height:1.5">{{ $inboxCount }}</span> @endif</a></li>
                    <li><a href="/notifications?type=starred" class="{{ request('type')=='starred' ? 'active' : '' }}"><i class="fas fa-star" style="width:24px;color:{{ request('type')=='starred'?'#fff':'#FFC107' }}"></i> Starred @if($starredCount) <span style="float:right;background:rgba(0,0,0,.1);border-radius:10px;padding:2px 8px;font-size:12px;line-height:1.5">{{ $starredCount }}</span> @endif</a></li>
                    <li><a href="/notifications?type=archived" class="{{ request('type')=='archived' ? 'active' : '' }}"><i class="fas fa-archive" style="width:24px"></i> Archived</a></li>
                    <li style="border-top:1px solid var(--border);margin:10px 0"></li>
                    <li><a href="/notifications?type=orders" class="{{ request('type')=='orders' ? 'active' : '' }}"><i class="fas fa-box" style="width:24px;color:{{ request('type')=='orders'?'#fff':'var(--primary)' }}"></i> Orders</a></li>
                    <li><a href="/notifications?type=shipping" class="{{ request('type')=='shipping' ? 'active' : '' }}"><i class="fas fa-truck" style="width:24px;color:{{ request('type')=='shipping'?'#fff':'var(--warning)' }}"></i> Shipping</a></li>
                    <li><a href="/notifications?type=promotions" class="{{ request('type')=='promotions' ? 'active' : '' }}"><i class="fas fa-tag" style="width:24px;color:{{ request('type')=='promotions'?'#fff':'var(--danger)' }}"></i> Promotions</a></li>
                    <li><a href="/notifications?type=system" class="{{ request('type')=='system' ? 'active' : '' }}"><i class="fas fa-info-circle" style="width:24px;color:{{ request('type')=='system'?'#fff':'var(--success)' }}"></i> System</a></li>
                </ul>
            </div>
        </aside>
        
        <div class="main-content">
            <div class="ur-card" style="padding:0;overflow:hidden">
                @if($notifications->isEmpty())
                <div style="text-align:center;padding:60px 20px;color:var(--text-muted)">
                    <i class="fas fa-bell-slash" style="font-size:48px;margin-bottom:16px;opacity:.5"></i>
                    <p>Tidak ada notifikasi di kategori ini.</p>
                </div>
                @else
                <div style="display:flex;flex-direction:column">
                    @foreach($notifications as $notif)
                    @php
                        $icons = ['orders'=>'fa-box','shipping'=>'fa-truck','promotions'=>'fa-tag','system'=>'fa-info-circle'];
                        $colors = ['orders'=>'var(--primary)','shipping'=>'var(--warning)','promotions'=>'var(--danger)','system'=>'var(--success)'];
                    @endphp
                    <div class="notification-item {{ $notif->is_read ? '' : 'unread' }}" id="notif-{{ $notif->id }}">
                        <button type="button" style="background:none;border:none;cursor:pointer;color:{{ $notif->is_starred ? '#FFC107' : 'var(--border)' }};font-size:18px" onclick="toggleStar({{ $notif->id }}, this)">
                            <i class="fas fa-star"></i>
                        </button>
                        <div class="notif-icon" style="background:{{ $colors[$notif->type] }}15;color:{{ $colors[$notif->type] }}">
                            <i class="fas {{ $icons[$notif->type] }}"></i>
                        </div>
                        <div class="notif-content" onclick="readNotif({{ $notif->id }}, '{{ $notif->type=='orders'?('/orders/'.$notif->related_id):'#' }}')">
                            <div class="notif-title">{{ $notif->title }}</div>
                            <div class="notif-preview">{{ $notif->message }}</div>
                        </div>
                        <div style="text-align:right">
                            <div class="notif-time">{{ $notif->time_ago }}</div>
                            <div class="notif-actions" style="margin-top:8px">
                                @if(!$notif->is_archived)
                                <button type="button" title="Arsipkan" onclick="archiveNotif({{ $notif->id }})"><i class="fas fa-archive"></i></button>
                                @endif
                                <button type="button" title="Hapus" onclick="deleteNotif({{ $notif->id }})"><i class="fas fa-trash-alt"></i></button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div style="padding:20px">{{ $notifications->withQueryString()->links('vendor.pagination.simple-default') }}</div>
                @endif
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
function toggleStar(id, btn) {
    fetch('/notifications/'+id+'/star', {method:'PATCH',headers:{'X-CSRF-TOKEN':CSRF}})
    .then(r=>r.json()).then(d=>{ if(d.success) btn.style.color = d.is_starred ? '#FFC107' : 'var(--border)'; });
}
function archiveNotif(id) {
    fetch('/notifications/'+id+'/archive', {method:'PATCH',headers:{'X-CSRF-TOKEN':CSRF}})
    .then(r=>r.json()).then(d=>{ if(d.success) document.getElementById('notif-'+id).remove(); });
}
function deleteNotif(id) {
    if(!confirm('Hapus notifikasi?')) return;
    fetch('/notifications/'+id, {method:'DELETE',headers:{'X-CSRF-TOKEN':CSRF}})
    .then(r=>r.json()).then(d=>{ if(d.success) document.getElementById('notif-'+id).remove(); });
}
function readNotif(id, url) {
    fetch('/notifications/'+id+'/read', {method:'PATCH',headers:{'X-CSRF-TOKEN':CSRF}})
    .then(()=>{ if(url !== '#') location.href = url; else document.getElementById('notif-'+id).classList.remove('unread'); });
}
</script>
@endpush
@endsection
