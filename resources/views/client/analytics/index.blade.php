@extends('layouts.client')
@section('title', 'Analitik')
@section('page_title', 'Analitik')
@section('page_subtitle', 'Statistik tampilan dan klik halamanmu')
@section('client_content')

@if(!$page || !$page->is_published)
<div class="alert alert-info"><i class="fas fa-info-circle"></i> Publikasikan halamanmu terlebih dahulu untuk mulai mendapatkan data analitik.</div>
@endif

<div class="card" style="margin-bottom:1.25rem;">
    <div class="card-header"><span class="card-title"><i class="fas fa-chart-area" style="color:#3b82f6;margin-right:.4rem;"></i>Tampilan & Klik 30 Hari Terakhir</span></div>
    <canvas id="mainChart" height="100"></canvas>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;">
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fas fa-link" style="color:#f59e0b;margin-right:.4rem;"></i>Link Paling Diklik</span></div>
        @forelse($topLinks as $i => $link)
        <div style="display:flex;align-items:center;gap:.75rem;padding:.7rem 0;border-bottom:1px solid #f0f4ff;">
            <div style="width:26px;height:26px;border-radius:50%;background:{{ ['#eff6ff','#f0fdf4','#fef3c7','#fdf2f8','#fff1f2'][$i%5] }};display:flex;align-items:center;justify-content:center;font-size:.7rem;font-weight:800;color:#374151;flex-shrink:0;">{{ $i+1 }}</div>
            <div class="link-card-icon" style="width:30px;height:30px;background:{{ $link->icon_bg ?? '#eff6ff' }};border-radius:8px;">
                <i class="{{ $link->icon ?? 'fas fa-link' }}" style="color:{{ $link->icon_color ?? '#3b82f6' }};font-size:.85rem;"></i>
            </div>
            <div style="flex:1;min-width:0;">
                <div style="font-size:.88rem;font-weight:600;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $link->title }}</div>
            </div>
            <div style="font-size:.85rem;font-weight:700;color:#3b82f6;">{{ number_format($link->total_clicks) }} klik</div>
        </div>
        @empty
        <div style="text-align:center;padding:2rem;color:#94a3b8;font-size:.88rem;">Belum ada klik.</div>
        @endforelse
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fas fa-info-circle" style="color:#64748b;margin-right:.4rem;"></i>Ringkasan</span></div>
        <div style="display:flex;flex-direction:column;gap:1rem;">
            <div class="stat-card" style="padding:1rem;">
                <div class="stat-icon" style="background:#eff6ff;width:40px;height:40px;border-radius:10px;font-size:1rem;"><i class="fas fa-eye" style="color:#3b82f6;"></i></div>
                <div><div class="stat-value" style="font-size:1.3rem;">{{ number_format($page ? $page->total_views : 0) }}</div><div class="stat-label">Total Tampilan</div></div>
            </div>
            <div class="stat-card" style="padding:1rem;">
                <div class="stat-icon" style="background:#f0fdf4;width:40px;height:40px;border-radius:10px;font-size:1rem;"><i class="fas fa-mouse-pointer" style="color:#10b981;"></i></div>
                <div><div class="stat-value" style="font-size:1.3rem;">{{ number_format($page ? $page->total_clicks : 0) }}</div><div class="stat-label">Total Klik</div></div>
            </div>
            <div class="stat-card" style="padding:1rem;">
                <div class="stat-icon" style="background:#fef3c7;width:40px;height:40px;border-radius:10px;font-size:1rem;"><i class="fas fa-percentage" style="color:#f59e0b;"></i></div>
                <div>
                    <div class="stat-value" style="font-size:1.3rem;">
                        @php $ctr = $page && $page->total_views > 0 ? round(($page->total_clicks/$page->total_views)*100,1) : 0; @endphp
                        {{ $ctr }}%
                    </div>
                    <div class="stat-label">Click-Through Rate</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('mainChart').getContext('2d'),{
    type:'line',
    data:{
        labels:{!! json_encode($labels) !!},
        datasets:[
            {label:'Tampilan',data:{!! json_encode($views) !!},borderColor:'#3b82f6',backgroundColor:'rgba(59,130,246,.07)',borderWidth:2,tension:.4,fill:true},
            {label:'Klik',data:{!! json_encode($clicks) !!},borderColor:'#10b981',backgroundColor:'rgba(16,185,129,.07)',borderWidth:2,tension:.4,fill:true}
        ]
    },
    options:{responsive:true,plugins:{legend:{position:'top',labels:{boxWidth:10,font:{size:11}}}},scales:{y:{beginAtZero:true,grid:{color:'#f0f4ff'},ticks:{color:'#94a3b8',font:{size:10}}},x:{grid:{display:false},ticks:{color:'#94a3b8',font:{size:9},maxTicksLimit:8}}}}
});
</script>
@endsection
