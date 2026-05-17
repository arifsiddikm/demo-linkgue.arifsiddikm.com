@extends('layouts.admin')
@section('title', 'Detail Pengguna')
@section('page_title', 'Detail Pengguna')
@section('page_subtitle', $user->name)
@section('admin_content')
<div style="display:grid;grid-template-columns:1fr 2fr;gap:1.5rem;align-items:start;">
    <div class="card" style="text-align:center;">
        <div class="sidebar-user-avatar" style="width:80px;height:80px;font-size:1.8rem;margin:0 auto 1rem;">
            @if($user->avatar)<img src="{{ asset('storage/avatars/'.$user->avatar) }}" alt="">
            @else {{ strtoupper(substr($user->name,0,1)) }} @endif
        </div>
        <div style="font-weight:700;font-size:1.05rem;color:#1e293b;">{{ $user->name }}</div>
        <div style="font-size:.85rem;color:#64748b;margin:.2rem 0;">{{ $user->username }}</div>
        <div style="margin:.75rem 0;"><span class="badge {{ $user->role==='admin' ? 'badge-blue' : 'badge-gray' }}">{{ ucfirst($user->role) }}</span> <span class="badge {{ $user->is_active ? 'badge-green' : 'badge-red' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span></div>
        <div style="font-size:.82rem;color:#94a3b8;margin-bottom:1.25rem;">Bergabung: {{ $user->created_at->format('d M Y') }}</div>
        <div style="display:flex;flex-direction:column;gap:.5rem;">
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning btn-sm"><i class="fas fa-pen"></i> Edit</a>
            @if($user->username)<a href="{{ url('/'.$user->username) }}" target="_blank" class="btn btn-secondary btn-sm"><i class="fas fa-external-link-alt"></i> Lihat Halaman</a>@endif
        </div>
    </div>
    <div>
        <div class="card" style="margin-bottom:1.25rem;">
            <div class="card-header"><span class="card-title">Halaman & Statistik</span></div>
            @if($user->page)
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.85rem;margin-bottom:1rem;">
                <div class="stat-card" style="padding:.85rem;"><div class="stat-icon" style="background:#eff6ff;width:36px;height:36px;font-size:.9rem;border-radius:8px;"><i class="fas fa-eye" style="color:#3b82f6;"></i></div><div><div class="stat-value" style="font-size:1.1rem;">{{ number_format($user->page->total_views) }}</div><div class="stat-label">Tampilan</div></div></div>
                <div class="stat-card" style="padding:.85rem;"><div class="stat-icon" style="background:#f0fdf4;width:36px;height:36px;font-size:.9rem;border-radius:8px;"><i class="fas fa-mouse-pointer" style="color:#10b981;"></i></div><div><div class="stat-value" style="font-size:1.1rem;">{{ number_format($user->page->total_clicks) }}</div><div class="stat-label">Klik</div></div></div>
            </div>
            <div class="table-wrapper">
                <table class="data-table">
                    <thead><tr><th>Judul Link</th><th>URL</th><th>Klik</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach($user->page->links as $link)
                        <tr>
                            <td style="font-size:.88rem;font-weight:600;">{{ $link->title }}</td>
                            <td style="font-size:.8rem;color:#94a3b8;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $link->url }}</td>
                            <td style="font-weight:600;">{{ $link->total_clicks }}</td>
                            <td><span class="badge {{ $link->is_active ? 'badge-green' : 'badge-gray' }}">{{ $link->is_active ? 'Aktif' : 'Off' }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p style="color:#94a3b8;font-size:.88rem;">Pengguna belum memiliki halaman.</p>
            @endif
        </div>
    </div>
</div>
<div style="margin-top:1rem;"><a href="{{ route('admin.users.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a></div>
@endsection
