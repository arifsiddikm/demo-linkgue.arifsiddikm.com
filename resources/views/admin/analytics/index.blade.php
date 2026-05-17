@extends('layouts.admin')
@section('title', 'Analitik')
@section('page_title', 'Analitik')
@section('page_subtitle', 'Data klik dan tampilan platform')
@section('admin_content')

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;margin-bottom:1.5rem;">
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fas fa-eye" style="color:#3b82f6;margin-right:.4rem;"></i>Tampilan 30 Hari</span></div>
        <canvas id="viewsChart" height="120"></canvas>
    </div>
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fas fa-mouse-pointer" style="color:#10b981;margin-right:.4rem;"></i>Klik 30 Hari</span></div>
        <canvas id="clicksChart" height="120"></canvas>
    </div>
</div>

<div class="card">
    <div class="card-header"><span class="card-title"><i class="fas fa-trophy" style="color:#f59e0b;margin-right:.4rem;"></i>Halaman Terpopuler</span></div>
    <div class="table-wrapper">
        <table class="data-table">
            <thead><tr><th>#</th><th>Username</th><th>Judul Halaman</th><th>Total Klik</th><th>Total Tampilan</th></tr></thead>
            <tbody>
                @forelse($popular as $i => $p)
                <tr>
                    <td style="color:#94a3b8;font-size:.8rem;">{{ $i+1 }}</td>
                    <td><a href="{{ url('/'.$p->user->username) }}" target="_blank" style="color:#3b82f6;font-weight:600;">{{ $p->user->username }}</a></td>
                    <td>{{ $p->title }}</td>
                    <td style="font-weight:700;">{{ number_format($p->total_clicks) }}</td>
                    <td style="font-weight:700;">{{ number_format($p->total_views) }}</td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;color:#94a3b8;padding:2rem;">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const labels = {!! json_encode($labels) !!};
new Chart(document.getElementById('viewsChart').getContext('2d'),{type:'line',data:{labels,datasets:[{label:'Tampilan',data:{!! json_encode($views) !!},borderColor:'#3b82f6',backgroundColor:'rgba(59,130,246,.08)',borderWidth:2,tension:.4,fill:true}]},options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,grid:{color:'#f0f4ff'},ticks:{color:'#94a3b8',font:{size:10}}},x:{grid:{display:false},ticks:{color:'#94a3b8',font:{size:9},maxTicksLimit:8}}}}});
new Chart(document.getElementById('clicksChart').getContext('2d'),{type:'line',data:{labels,datasets:[{label:'Klik',data:{!! json_encode($clicks) !!},borderColor:'#10b981',backgroundColor:'rgba(16,185,129,.08)',borderWidth:2,tension:.4,fill:true}]},options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,grid:{color:'#f0f4ff'},ticks:{color:'#94a3b8',font:{size:10}}},x:{grid:{display:false},ticks:{color:'#94a3b8',font:{size:9},maxTicksLimit:8}}}}});
</script>
@endsection
