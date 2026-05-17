@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Overview statistik LinkGue')

@section('admin_content')
<!-- Stats Grid -->
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1.25rem;margin-bottom:1.75rem;">
    <div class="stat-card">
        <div class="stat-icon" style="background:#eff6ff;"><i class="fas fa-users" style="color:#3b82f6;"></i></div>
        <div>
            <div class="stat-value">{{ $stats['total_users'] }}</div>
            <div class="stat-label">Total Pengguna</div>
            <div style="font-size:.75rem;color:#10b981;margin-top:.2rem;"><i class="fas fa-arrow-up"></i> {{ $stats['new_users_today'] }} hari ini</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#f0fdf4;"><i class="fas fa-link" style="color:#10b981;"></i></div>
        <div>
            <div class="stat-value">{{ $stats['total_pages'] }}</div>
            <div class="stat-label">Total Halaman</div>
            <div style="font-size:.75rem;color:#10b981;margin-top:.2rem;"><i class="fas fa-arrow-up"></i> {{ $stats['active_pages'] }} aktif</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fef3c7;"><i class="fas fa-mouse-pointer" style="color:#f59e0b;"></i></div>
        <div>
            <div class="stat-value">{{ number_format($stats['total_clicks']) }}</div>
            <div class="stat-label">Total Klik</div>
            <div style="font-size:.75rem;color:#64748b;margin-top:.2rem;">Semua waktu</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fdf2f8;"><i class="fas fa-eye" style="color:#a855f7;"></i></div>
        <div>
            <div class="stat-value">{{ number_format($stats['total_views']) }}</div>
            <div class="stat-label">Total Tampilan</div>
            <div style="font-size:.75rem;color:#64748b;margin-top:.2rem;">Semua halaman</div>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.25rem;margin-bottom:1.75rem;">
    <!-- Chart -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-chart-line" style="color:#3b82f6;margin-right:.4rem;"></i>Klik 7 Hari Terakhir</span>
        </div>
        <canvas id="clickChart" height="120"></canvas>
    </div>

    <!-- Recent Users -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-user-plus" style="color:#10b981;margin-right:.4rem;"></i>User Terbaru</span>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
        </div>
        <div>
            @foreach($recent_users as $u)
            <div style="display:flex;align-items:center;gap:.75rem;padding:.65rem 0;border-bottom:1px solid #f0f4ff;">
                <div class="sidebar-user-avatar" style="width:34px;height:34px;font-size:.8rem;">
                    @if($u->avatar)<img src="{{ asset('storage/avatars/'.$u->avatar) }}" alt="">
                    @else {{ strtoupper(substr($u->name,0,1)) }} @endif
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:.85rem;font-weight:600;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $u->name }}</div>
                    <div style="font-size:.75rem;color:#64748b;">{{ $u->username }}</div>
                </div>
                <span class="badge {{ $u->is_active ? 'badge-green' : 'badge-red' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Recent Pages -->
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-link" style="color:#3b82f6;margin-right:.4rem;"></i>Halaman Terpopuler</span>
        <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
    </div>
    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Nama Halaman</th>
                    <th>Tampilan</th>
                    <th>Klik</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($popular_pages as $p)
                <tr>
                    <td><a href="{{ url('/'.$p->user->username) }}" target="_blank" style="color:#3b82f6;font-weight:600;">{{ $p->user->username }}</a></td>
                    <td style="color:#374151;">{{ $p->title }}</td>
                    <td><span style="font-weight:600;">{{ number_format($p->total_views) }}</span></td>
                    <td><span style="font-weight:600;">{{ number_format($p->total_clicks) }}</span></td>
                    <td><span class="badge {{ $p->is_published ? 'badge-green' : 'badge-gray' }}">{{ $p->is_published ? 'Publik' : 'Draft' }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('clickChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($chart_labels) !!},
        datasets: [{
            label: 'Klik',
            data: {!! json_encode($chart_data) !!},
            borderColor: '#3b82f6',
            backgroundColor: 'rgba(59,130,246,0.08)',
            borderWidth: 2.5,
            tension: 0.4,
            fill: true,
            pointBackgroundColor: '#3b82f6',
            pointRadius: 4,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f0f4ff' }, ticks: { color: '#94a3b8', font: { size: 11 } } },
            x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 11 } } }
        }
    }
});
</script>
@endsection
