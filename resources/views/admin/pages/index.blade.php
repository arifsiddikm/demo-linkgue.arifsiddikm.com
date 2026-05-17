@extends('layouts.admin')
@section('title', 'Halaman Link')
@section('page_title', 'Manajemen Halaman')
@section('page_subtitle', 'Kelola semua halaman link pengguna')
@section('admin_content')
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-link" style="color:#3b82f6;margin-right:.4rem;"></i>Semua Halaman</span>
        <form method="GET" style="display:flex;gap:.5rem;">
            <input type="text" name="search" class="form-input" placeholder="Cari..." value="{{ request('search') }}" style="width:220px;">
            <select name="status" class="form-select" style="width:130px;">
                <option value="">Semua</option>
                <option value="1" {{ request('status')==='1'?'selected':'' }}>Publik</option>
                <option value="0" {{ request('status')==='0'?'selected':'' }}>Draft</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <div class="table-wrapper">
        <table class="data-table">
            <thead><tr><th>#</th><th>Pemilik</th><th>Judul Halaman</th><th>URL</th><th>Tampilan</th><th>Klik</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($pages as $i => $page)
                <tr>
                    <td style="color:#94a3b8;font-size:.8rem;">{{ $pages->firstItem()+$i }}</td>
                    <td style="font-size:.88rem;font-weight:600;">{{ $page->user->name }}</td>
                    <td style="font-size:.88rem;">{{ $page->title }}</td>
                    <td><a href="{{ url('/'.$page->user->username) }}" target="_blank" style="color:#3b82f6;font-size:.85rem;">/{{ $page->user->username }}</a></td>
                    <td style="font-weight:600;">{{ number_format($page->total_views) }}</td>
                    <td style="font-weight:600;">{{ number_format($page->total_clicks) }}</td>
                    <td><span class="badge {{ $page->is_published ? 'badge-green' : 'badge-gray' }}">{{ $page->is_published ? 'Publik' : 'Draft' }}</span></td>
                    <td>
                        <a href="{{ url('/'.$page->user->username) }}" target="_blank" class="btn btn-secondary btn-sm btn-icon"><i class="fas fa-eye"></i></a>
                        <button onclick="deletePage({{ $page->id }})" class="btn btn-danger btn-sm btn-icon"><i class="fas fa-trash"></i></button>
                        <form id="delpage-{{ $page->id }}" action="{{ route('admin.pages.destroy', $page) }}" method="POST" style="display:none;">@csrf @method('DELETE')</form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;color:#94a3b8;padding:2rem;">Tidak ada halaman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:1rem 0 0;">{{ $pages->withQueryString()->links() }}</div>
</div>
<script>
function deletePage(id){ Swal.fire({title:'Hapus Halaman?',icon:'warning',showCancelButton:true,confirmButtonColor:'#ef4444',cancelButtonColor:'#6b7280',confirmButtonText:'Hapus!',cancelButtonText:'Batal'}).then(r=>{ if(r.isConfirmed) document.getElementById('delpage-'+id).submit(); }); }
</script>
@endsection
