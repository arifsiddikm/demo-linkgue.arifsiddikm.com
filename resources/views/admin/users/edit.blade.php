@extends('layouts.admin')
@section('title', 'Edit Pengguna')
@section('page_title', 'Edit Pengguna')
@section('page_subtitle', 'Edit data: '.$user->name)
@section('admin_content')
<div style="max-width:600px;">
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-user-edit" style="color:#3b82f6;margin-right:.4rem;"></i>Edit Pengguna</span>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-group"><label class="form-label">Nama Lengkap</label><input type="text" name="name" class="form-input" value="{{ $user->name }}" required></div>
            <div class="form-group"><label class="form-label">Email</label><input type="email" name="email" class="form-input" value="{{ $user->email }}" required></div>
            <div class="form-group">
                <label class="form-label">Role</label>
                <select name="role" class="form-select">
                    <option value="user" {{ $user->role==='user'?'selected':'' }}>User</option>
                    <option value="admin" {{ $user->role==='admin'?'selected':'' }}>Admin</option>
                </select>
            </div>
            <div style="display:flex;gap:.6rem;justify-content:flex-end;">
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
