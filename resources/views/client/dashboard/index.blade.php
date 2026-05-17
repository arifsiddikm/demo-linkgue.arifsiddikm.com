@extends('layouts.client')
@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle')Selamat datang, {{ auth()->user()->name }}!@endsection
@section('client_content')

{{-- Announcement banner if page not published --}}
@php $page = auth()->user()->page; @endphp
@if($page && !$page->is_published)
<div class="alert alert-info" style="margin-bottom:1.5rem;">
    <i class="fas fa-info-circle"></i>
    <span>Halamanmu belum dipublikasikan! <a href="{{ route('client.appearance') }}" style="color:#1d4ed8;font-weight:700;">Aktifkan sekarang →</a></span>
</div>
@endif

<!-- Quick Stats -->
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem;margin-bottom:1.75rem;">
    <div class="stat-card">
        <div class="stat-icon" style="background:#eff6ff;"><i class="fas fa-eye" style="color:#3b82f6;"></i></div>
        <div><div class="stat-value">{{ number_format($stats['total_views']) }}</div><div class="stat-label">Total Tampilan</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#f0fdf4;"><i class="fas fa-mouse-pointer" style="color:#10b981;"></i></div>
        <div><div class="stat-value">{{ number_format($stats['total_clicks']) }}</div><div class="stat-label">Total Klik</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fef3c7;"><i class="fas fa-link" style="color:#f59e0b;"></i></div>
        <div><div class="stat-value">{{ $stats['total_links'] }}</div><div class="stat-label">Total Link</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fdf2f8;"><i class="fas fa-chart-line" style="color:#a855f7;"></i></div>
        <div><div class="stat-value">{{ $stats['views_today'] }}</div><div class="stat-label">Tampilan Hari Ini</div></div>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.25rem;">
    <!-- Chart -->
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-chart-area" style="color:#3b82f6;margin-right:.4rem;"></i>Statistik 7 Hari Terakhir</span>
        </div>
        <canvas id="statsChart" height="120"></canvas>
    </div>

    <!-- Quick Actions + Share Link -->
    <div style="display:flex;flex-direction:column;gap:1rem;">
        <div class="card">
            <div class="card-title" style="margin-bottom:1rem;"><i class="fas fa-bolt" style="color:#f59e0b;margin-right:.4rem;"></i>Aksi Cepat</div>
            <div style="display:flex;flex-direction:column;gap:.6rem;">
                <a href="{{ route('client.pages.index') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Link Baru</a>
                <a href="{{ route('client.appearance') }}" class="btn btn-secondary btn-sm"><i class="fas fa-palette"></i> Ubah Tampilan</a>
                @if(auth()->user()->username)
                <a href="{{ url('/'.auth()->user()->username) }}" target="_blank" class="btn btn-success btn-sm"><i class="fas fa-external-link-alt"></i> Lihat Halaman Publik</a>
                @endif
            </div>
        </div>

        @if(auth()->user()->username)
        <div class="card">
            <div class="card-title" style="margin-bottom:.75rem;"><i class="fas fa-share-alt" style="color:#3b82f6;margin-right:.4rem;"></i>Link Halamanku</div>
            <div style="background:#f0f7ff;border:1px solid #bfdbfe;border-radius:10px;padding:.65rem .85rem;display:flex;align-items:center;justify-content:space-between;gap:.5rem;margin-bottom:.5rem;">
                <span style="font-size:.8rem;color:#2563eb;font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                    {{ config('app.url') }}/{{ auth()->user()->username }}
                </span>
                <button onclick="copyMyLink()" class="btn btn-primary btn-icon btn-sm" title="Salin">
                    <i class="fas fa-copy"></i>
                </button>
            </div>
            <div style="display:flex;gap:.5rem;">
                <a href="https://wa.me/?text={{ urlencode('Cek halaman link saya di: '.url('/'.auth()->user()->username)) }}" target="_blank" class="btn btn-success btn-sm" style="flex:1;font-size:.78rem;"><i class="fab fa-whatsapp"></i> WA</a>
                <a href="https://twitter.com/intent/tweet?url={{ urlencode(url('/'.auth()->user()->username)) }}&text=Cek+link+page+saya!" target="_blank" class="btn btn-secondary btn-sm" style="flex:1;font-size:.78rem;"><i class="fab fa-twitter"></i> X</a>
            </div>
        </div>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('statsChart').getContext('2d'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($chart_labels) !!},
        datasets: [
            { label: 'Tampilan', data: {!! json_encode($chart_views) !!}, backgroundColor: 'rgba(59,130,246,0.6)', borderRadius: 6, borderSkipped: false },
            { label: 'Klik', data: {!! json_encode($chart_clicks) !!}, backgroundColor: 'rgba(16,185,129,0.6)', borderRadius: 6, borderSkipped: false }
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position:'top', labels:{ boxWidth:10, font:{size:11} } } },
        scales: {
            y: { beginAtZero:true, grid:{color:'#f0f4ff'}, ticks:{color:'#94a3b8',font:{size:11}} },
            x: { grid:{display:false}, ticks:{color:'#94a3b8',font:{size:11}} }
        }
    }
});

function copyMyLink() {
    navigator.clipboard.writeText('{{ config("app.url") }}/{{ auth()->user()->username }}')
        .then(() => Swal.fire({icon:'success',title:'Link Disalin!',timer:1500,showConfirmButton:false}));
}
</script>
@endsection
