@extends('layouts.admin')
@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna')
@section('page_subtitle', 'Kelola semua pengguna LinkGue')

@section('admin_content')
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-users" style="color:#3b82f6;margin-right:.4rem;"></i>Daftar Pengguna</span>
        <div style="display:flex;gap:.6rem;align-items:center;">
            <form method="GET" style="display:flex;gap:.5rem;align-items:center;">
                <input type="text" name="search" class="form-input" placeholder="Cari nama / email / username..." value="{{ request('search') }}" style="width:240px;">
                <select name="status" class="form-select" style="width:130px;">
                    <option value="">Semua Status</option>
                    <option value="1" {{ request('status')==='1'?'selected':'' }}>Aktif</option>
                    <option value="0" {{ request('status')==='0'?'selected':'' }}>Nonaktif</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i></button>
            </form>
        </div>
    </div>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Pengguna</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Link</th>
                    <th>Bergabung</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $i => $user)
                <tr>
                    <td style="color:#94a3b8;font-size:.8rem;">{{ $users->firstItem() + $i }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:.6rem;">
                            <div class="sidebar-user-avatar" style="width:34px;height:34px;font-size:.8rem;">
                                @if($user->avatar)<img src="{{ asset('storage/avatars/'.$user->avatar) }}" alt="">
                                @else {{ strtoupper(substr($user->name,0,1)) }} @endif
                            </div>
                            <div>
                                <div style="font-weight:600;font-size:.88rem;color:#1e293b;">{{ $user->name }}</div>
                                @if($user->role==='admin')<span class="badge badge-blue">Admin</span>@endif
                            </div>
                        </div>
                    </td>
                    <td><a href="{{ url('/'.$user->username) }}" target="_blank" style="color:#3b82f6;font-weight:600;font-size:.88rem;">{{ $user->username }}</a></td>
                    <td style="font-size:.85rem;color:#475569;">{{ $user->email }}</td>
                    <td style="font-size:.85rem;">{{ $user->pages_count ?? 0 }}</td>
                    <td style="font-size:.82rem;color:#94a3b8;">{{ $user->created_at->format('d M Y') }}</td>
                    <td>
                        <span class="badge {{ $user->is_active ? 'badge-green' : 'badge-red' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </td>
                    <td>
                        <div style="display:flex;gap:.4rem;">
                            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-secondary btn-sm btn-icon" title="Detail"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning btn-sm btn-icon" title="Edit"><i class="fas fa-pen"></i></a>
                            @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.toggle', $user) }}" method="POST" style="display:inline;">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn {{ $user->is_active ? 'btn-danger' : 'btn-success' }} btn-sm btn-icon" title="{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                    <i class="fas {{ $user->is_active ? 'fa-ban' : 'fa-check' }}"></i>
                                </button>
                            </form>
                            <button type="button" onclick="deleteUser({{ $user->id }})" class="btn btn-danger btn-sm btn-icon" title="Hapus"><i class="fas fa-trash"></i></button>
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" id="del-{{ $user->id }}" style="display:none;">@csrf @method('DELETE')</form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;color:#94a3b8;padding:2rem;">Tidak ada pengguna ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:1rem 0 0;">{{ $users->withQueryString()->links() }}</div>
</div>

<script>
function deleteUser(id){
    Swal.fire({title:'Hapus Pengguna?',text:'Data pengguna beserta semua halamannya akan dihapus permanen!',icon:'warning',showCancelButton:true,confirmButtonColor:'#ef4444',cancelButtonColor:'#6b7280',confirmButtonText:'Ya, Hapus!',cancelButtonText:'Batal'})
    .then(r=>{ if(r.isConfirmed) document.getElementById('del-'+id).submit(); });
}
</script>
@endsection
