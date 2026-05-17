@extends('layouts.admin')
@section('title', 'Notifikasi')
@section('page_title', 'Notifikasi')
@section('page_subtitle', 'Pemberitahuan sistem')
@section('admin_content')
<div class="card" style="max-width:600px;">
    <div class="card-header"><span class="card-title"><i class="fas fa-bell" style="color:#3b82f6;margin-right:.4rem;"></i>Notifikasi Terbaru</span></div>
    <div style="text-align:center;padding:3rem;color:#94a3b8;">
        <i class="fas fa-bell-slash" style="font-size:2.5rem;margin-bottom:.75rem;opacity:.4;"></i>
        <div style="font-size:.9rem;">Tidak ada notifikasi baru.</div>
    </div>
</div>
@endsection
