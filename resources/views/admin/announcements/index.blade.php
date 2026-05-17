@extends('layouts.admin')
@section('title', 'Pengumuman')
@section('page_title', 'Pengumuman')
@section('page_subtitle', 'Kelola pengumuman untuk pengguna')
@section('admin_content')
<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem;align-items:start;">
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fas fa-bullhorn" style="color:#3b82f6;margin-right:.4rem;"></i>Daftar Pengumuman</span></div>
        <div class="table-wrapper">
            <table class="data-table">
                <thead><tr><th>Judul</th><th>Tipe</th><th>Status</th><th>Dibuat</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($announcements as $a)
                    <tr>
                        <td style="font-weight:600;font-size:.88rem;">{{ $a->title }}</td>
                        <td><span class="badge {{ ['info'=>'badge-blue','warning'=>'badge-yellow','success'=>'badge-green','danger'=>'badge-red'][$a->type] ?? 'badge-gray' }}">{{ ucfirst($a->type) }}</span></td>
                        <td><span class="badge {{ $a->is_active ? 'badge-green' : 'badge-gray' }}">{{ $a->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td style="font-size:.8rem;color:#94a3b8;">{{ $a->created_at->format('d M Y') }}</td>
                        <td>
                            <button onclick="deleteAnn({{ $a->id }})" class="btn btn-danger btn-sm btn-icon"><i class="fas fa-trash"></i></button>
                            <form id="delann-{{ $a->id }}" action="{{ route('admin.announcements.destroy',$a) }}" method="POST" style="display:none;">@csrf @method('DELETE')</form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center;color:#94a3b8;padding:2rem;">Belum ada pengumuman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="padding:1rem 0 0;">{{ $announcements->links() }}</div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fas fa-plus-circle" style="color:#10b981;margin-right:.4rem;"></i>Tambah Pengumuman</span></div>
        <form action="{{ route('admin.announcements.store') }}" method="POST">
            @csrf
            <div class="form-group"><label class="form-label">Judul</label><input type="text" name="title" class="form-input" placeholder="Judul pengumuman" required></div>
            <div class="form-group">
                <label class="form-label">Tipe</label>
                <select name="type" class="form-select" required>
                    <option value="info">Info</option>
                    <option value="warning">Warning</option>
                    <option value="success">Success</option>
                    <option value="danger">Danger</option>
                </select>
            </div>
            <div class="form-group"><label class="form-label">Konten</label><textarea name="content" class="form-textarea" placeholder="Isi pengumuman..." required></textarea></div>
            <div class="form-group"><label class="form-checkbox"><input type="checkbox" name="is_active" checked><span>Aktifkan pengumuman</span></label></div>
            <button type="submit" class="btn btn-primary" style="width:100%;"><i class="fas fa-bullhorn"></i> Publikasikan</button>
        </form>
    </div>
</div>
<script>
function deleteAnn(id){ Swal.fire({title:'Hapus pengumuman?',icon:'warning',showCancelButton:true,confirmButtonColor:'#ef4444',cancelButtonColor:'#6b7280',confirmButtonText:'Hapus',cancelButtonText:'Batal'}).then(r=>{ if(r.isConfirmed) document.getElementById('delann-'+id).submit(); }); }
</script>
@endsection
