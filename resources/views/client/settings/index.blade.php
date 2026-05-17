@extends('layouts.client')
@section('title', 'Pengaturan')
@section('page_title', 'Pengaturan Akun')
@section('page_subtitle', 'Atur preferensi akun kamu')
@section('client_content')
<div style="max-width:600px;display:flex;flex-direction:column;gap:1.25rem;">
    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fas fa-bell" style="color:#3b82f6;margin-right:.4rem;"></i>Notifikasi Email</span></div>
        <div style="display:flex;flex-direction:column;gap:.85rem;">
            <label class="toggle-switch"><input type="checkbox" checked><div class="toggle-track"></div><span>Laporan mingguan klik & tampilan</span></label>
            <label class="toggle-switch"><input type="checkbox" checked><div class="toggle-track"></div><span>Newsletter tips & fitur baru</span></label>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title"><i class="fas fa-exclamation-triangle" style="color:#ef4444;margin-right:.4rem;"></i>Zona Bahaya</span></div>
        <div class="alert alert-danger" style="margin-bottom:1rem;font-size:.85rem;">
            <i class="fas fa-warning"></i>
            <span>Menghapus akun bersifat <strong>permanen dan tidak bisa dibatalkan</strong>. Semua data, halaman, dan link akan hilang selamanya.</span>
        </div>
        <button type="button" onclick="confirmDeleteAccount()" class="btn btn-danger btn-sm">
            <i class="fas fa-trash"></i> Hapus Akun Saya Selamanya
        </button>
    </div>
</div>

<!-- Delete Account Modal -->
<div id="deleteAccountModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.6);z-index:1000;align-items:center;justify-content:center;padding:1rem;">
    <div style="background:#fff;border-radius:16px;width:100%;max-width:420px;padding:2rem;box-shadow:0 24px 60px rgba(0,0,0,.2);">
        <div style="text-align:center;margin-bottom:1.5rem;">
            <div style="width:64px;height:64px;border-radius:50%;background:#fee2e2;display:flex;align-items:center;justify-content:center;margin:0 auto .85rem;font-size:1.75rem;">⚠️</div>
            <h2 style="font-family:'Sora',sans-serif;font-size:1.15rem;font-weight:800;color:#1e293b;margin-bottom:.4rem;">Hapus Akun?</h2>
            <p style="font-size:.88rem;color:#64748b;line-height:1.55;">Tindakan ini tidak dapat dibatalkan. Ketik <strong style="color:#ef4444;">HAPUS</strong> untuk konfirmasi.</p>
        </div>
        <form action="{{ route('client.profile.delete') }}" method="POST">
            @csrf @method('DELETE')
            <div class="form-group">
                <input type="text" name="confirm_delete" id="confirmDeleteInput" class="form-input" placeholder='Ketik "HAPUS" di sini' autocomplete="off">
            </div>
            <div style="display:flex;gap:.6rem;">
                <button type="button" onclick="closeDeleteModal()" class="btn btn-outline" style="flex:1;">Batal</button>
                <button type="submit" class="btn btn-danger" style="flex:1;" id="deleteSubmitBtn" disabled><i class="fas fa-trash"></i> Hapus Akun</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function confirmDeleteAccount(){
    document.getElementById('deleteAccountModal').style.display='flex';
    document.body.style.overflow='hidden';
}
function closeDeleteModal(){
    document.getElementById('deleteAccountModal').style.display='none';
    document.body.style.overflow='';
}
document.getElementById('confirmDeleteInput').addEventListener('input',function(){
    document.getElementById('deleteSubmitBtn').disabled = this.value!=='HAPUS';
});
document.getElementById('deleteAccountModal').addEventListener('click',function(e){if(e.target===this)closeDeleteModal();});
</script>
@endpush
@endsection
