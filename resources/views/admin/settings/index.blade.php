@extends('layouts.admin')
@section('title', 'Pengaturan Web')
@section('page_title', 'Pengaturan Web')
@section('page_subtitle', 'Konfigurasi global aplikasi LinkGue')
@section('admin_content')

@php
$maintenance = ($settings['maintenance_mode'] ?? '0') === '1';
$emailVerif  = ($settings['email_verification'] ?? '0') === '1';
$allowReg    = ($settings['allow_registration'] ?? '1') === '1';
@endphp

{{-- Maintenance warning banner --}}
@if($maintenance)
<div class="alert alert-danger" style="margin-bottom:1.25rem;">
    <i class="fas fa-exclamation-triangle"></i>
    <strong>Mode Maintenance AKTIF</strong> — Website tidak bisa diakses oleh pengguna umum saat ini. Hanya admin yang bisa masuk.
</div>
@endif

<form action="{{ route('admin.settings.update') }}" method="POST">
@csrf @method('PUT')

<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem;">

  {{-- LEFT --}}
  <div style="display:flex;flex-direction:column;gap:1.25rem;">

    {{-- App Info --}}
    <div class="card">
      <div class="card-header"><span class="card-title"><i class="fas fa-globe" style="color:#3b82f6;margin-right:.4rem;"></i>Informasi Aplikasi</span></div>
      <div class="form-group">
        <label class="form-label">Nama Aplikasi</label>
        <input type="text" name="app_name" class="form-input" value="{{ $settings['app_name'] ?? 'LinkGue' }}" placeholder="LinkGue">
      </div>
      <div class="form-group">
        <label class="form-label">Deskripsi Aplikasi</label>
        <textarea name="app_description" class="form-textarea" placeholder="Deskripsi singkat aplikasi...">{{ $settings['app_description'] ?? 'Platform page maker untuk semua kebutuhan link-mu.' }}</textarea>
      </div>
      <div class="form-group">
        <label class="form-label">Email Admin</label>
        <input type="email" name="admin_email" class="form-input" value="{{ $settings['admin_email'] ?? config('mail.from.address') }}" placeholder="admin@example.com">
      </div>
    </div>

    {{-- Registration & Access Settings --}}
    <div class="card">
      <div class="card-header"><span class="card-title"><i class="fas fa-shield-alt" style="color:#f59e0b;margin-right:.4rem;"></i>Akses & Registrasi</span></div>

      {{-- Allow Registration --}}
      <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;padding:1rem;background:{{ $allowReg ? '#f0fdf4' : '#fef3c7' }};border-radius:12px;border:1px solid {{ $allowReg ? '#bbf7d0' : '#fde68a' }};margin-bottom:.85rem;" id="regCard">
        <div>
          <div style="font-weight:700;font-size:.95rem;color:#1e293b;display:flex;align-items:center;gap:.5rem;">
            <i class="fas fa-user-plus" style="color:{{ $allowReg ? '#16a34a' : '#d97706' }};"></i>
            Izinkan Registrasi Pengguna Baru
          </div>
          <div style="font-size:.82rem;color:#64748b;margin-top:.25rem;" id="regDesc">
            {{ $allowReg ? 'Pengguna baru dapat mendaftar akun.' : 'Pendaftaran ditutup sementara.' }}
          </div>
        </div>
        <label class="toggle-switch" style="flex-shrink:0;">
          <input type="checkbox" name="allow_registration" id="toggleReg" {{ $allowReg ? 'checked' : '' }} onchange="updateSettingCard('reg',this.checked)">
          <div class="toggle-track"></div>
        </label>
      </div>

      {{-- Email Verification --}}
      <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;padding:1rem;background:{{ $emailVerif ? '#eff6ff' : '#f8faff' }};border-radius:12px;border:1px solid {{ $emailVerif ? '#bfdbfe' : '#e0efff' }};margin-bottom:.85rem;" id="emailCard">
        <div>
          <div style="font-weight:700;font-size:.95rem;color:#1e293b;display:flex;align-items:center;gap:.5rem;">
            <i class="fas fa-envelope-open-text" style="color:{{ $emailVerif ? '#3b82f6' : '#94a3b8' }};"></i>
            Wajib Verifikasi Email
          </div>
          <div style="font-size:.82rem;color:#64748b;margin-top:.25rem;" id="emailDesc">
            {{ $emailVerif ? 'Pengguna baru wajib verifikasi email sebelum bisa login.' : 'Pengguna bisa langsung login tanpa verifikasi email.' }}
          </div>
        </div>
        <label class="toggle-switch" style="flex-shrink:0;">
          <input type="checkbox" name="email_verification" id="toggleEmail" {{ $emailVerif ? 'checked' : '' }} onchange="updateSettingCard('email',this.checked)">
          <div class="toggle-track"></div>
        </label>
      </div>

      {{-- Maintenance Mode --}}
      <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;padding:1rem;background:{{ $maintenance ? '#fef2f2' : '#f8faff' }};border-radius:12px;border:2px solid {{ $maintenance ? '#fca5a5' : '#e0efff' }};transition:all .2s;" id="maintCard">
        <div>
          <div style="font-weight:700;font-size:.95rem;color:#1e293b;display:flex;align-items:center;gap:.5rem;">
            <i class="fas fa-tools" style="color:{{ $maintenance ? '#ef4444' : '#94a3b8' }};"></i>
            Mode Maintenance
            @if($maintenance)<span class="badge badge-red" style="font-size:.65rem;">AKTIF</span>@endif
          </div>
          <div style="font-size:.82rem;margin-top:.25rem;" id="maintDesc">
            @if($maintenance)
              <span style="color:#991b1b;font-weight:600;">⚠️ Website sedang tidak bisa diakses oleh pengguna umum!</span>
            @else
              <span style="color:#64748b;">Website dapat diakses publik secara normal.</span>
            @endif
          </div>
          <div style="font-size:.78rem;color:#94a3b8;margin-top:.3rem;">Saat aktif, hanya admin yang bisa mengakses website.</div>
        </div>
        <label class="toggle-switch" style="flex-shrink:0;">
          <input type="checkbox" name="maintenance_mode" id="toggleMaint" {{ $maintenance ? 'checked' : '' }} onchange="onMaintenanceToggle(this.checked)">
          <div class="toggle-track"></div>
        </label>
      </div>

    </div>
  </div>

  {{-- RIGHT --}}
  <div style="display:flex;flex-direction:column;gap:1.25rem;">

    {{-- Email Config --}}
    <div class="card">
      <div class="card-header"><span class="card-title"><i class="fas fa-envelope" style="color:#3b82f6;margin-right:.4rem;"></i>Konfigurasi Email SMTP</span></div>
      <div class="form-group">
        <label class="form-label">SMTP Host</label>
        <input type="text" name="mail_host" class="form-input" value="{{ $settings['mail_host'] ?? 'smtp.hostinger.com' }}">
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:.65rem;">
        <div class="form-group">
          <label class="form-label">Port</label>
          <input type="number" name="mail_port" class="form-input" value="{{ $settings['mail_port'] ?? '465' }}">
        </div>
        <div class="form-group">
          <label class="form-label">Enkripsi</label>
          <select name="mail_encryption" class="form-select">
            <option value="ssl" {{ ($settings['mail_encryption'] ?? 'ssl') === 'ssl' ? 'selected' : '' }}>SSL</option>
            <option value="tls" {{ ($settings['mail_encryption'] ?? '') === 'tls' ? 'selected' : '' }}>TLS</option>
            <option value="none" {{ ($settings['mail_encryption'] ?? '') === 'none' ? 'selected' : '' }}>None</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Email Pengirim</label>
        <input type="email" name="mail_from" class="form-input" value="{{ $settings['mail_from'] ?? 'noreply@arifsiddikm.com' }}">
      </div>
      <div class="alert alert-info" style="font-size:.8rem;padding:.65rem .85rem;">
        <i class="fas fa-info-circle"></i>
        Perubahan SMTP disimpan ke database. Untuk efek penuh, update juga file <code>.env</code>.
      </div>
    </div>

    {{-- Status Summary --}}
    <div class="card">
      <div class="card-title" style="margin-bottom:.85rem;"><i class="fas fa-chart-pie" style="color:#3b82f6;margin-right:.4rem;"></i>Status Sistem</div>
      <div style="display:flex;flex-direction:column;gap:.6rem;">
        @foreach([
          ['Registrasi', $allowReg, 'Terbuka','Ditutup'],
          ['Verifikasi Email', $emailVerif, 'Aktif','Nonaktif'],
          ['Mode Maintenance', $maintenance, 'Aktif ⚠️','Nonaktif'],
        ] as [$label, $val, $on, $off])
        <div style="display:flex;align-items:center;justify-content:space-between;padding:.5rem .75rem;background:#f8faff;border-radius:8px;border:1px solid #e0efff;">
          <span style="font-size:.85rem;color:#374151;font-weight:500;">{{ $label }}</span>
          <span class="badge {{ $val ? ($label==='Mode Maintenance' ? 'badge-red' : 'badge-green') : 'badge-gray' }}">
            {{ $val ? $on : $off }}
          </span>
        </div>
        @endforeach
      </div>
    </div>

  </div>
</div>

<div style="display:flex;justify-content:flex-end;margin-top:1.25rem;">
  <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> Simpan Semua Pengaturan</button>
</div>
</form>

@push('scripts')
<script>
function updateSettingCard(type, checked) {
    if (type === 'reg') {
        const card = document.getElementById('regCard');
        const desc = document.getElementById('regDesc');
        card.style.background = checked ? '#f0fdf4' : '#fef3c7';
        card.style.borderColor = checked ? '#bbf7d0' : '#fde68a';
        desc.textContent = checked ? 'Pengguna baru dapat mendaftar akun.' : 'Pendaftaran ditutup sementara.';
    } else if (type === 'email') {
        const card = document.getElementById('emailCard');
        const desc = document.getElementById('emailDesc');
        card.style.background = checked ? '#eff6ff' : '#f8faff';
        card.style.borderColor = checked ? '#bfdbfe' : '#e0efff';
        desc.textContent = checked
            ? 'Pengguna baru wajib verifikasi email sebelum bisa login.'
            : 'Pengguna bisa langsung login tanpa verifikasi email.';
    }
}

function onMaintenanceToggle(checked) {
    if (checked) {
        Swal.fire({
            title: 'Aktifkan Mode Maintenance?',
            html: '<div style="text-align:left;font-size:.9rem;">' +
                '<p style="margin-bottom:.5rem;">Saat mode maintenance aktif:</p>' +
                '<ul style="padding-left:1.2rem;color:#374151;">' +
                '<li>Website tidak bisa diakses pengguna umum</li>' +
                '<li>Hanya admin yang bisa login dan akses</li>' +
                '<li>Halaman publik user akan menampilkan halaman maintenance</li>' +
                '</ul></div>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Aktifkan!',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed) {
                applyMaintenanceStyle(true);
            } else {
                document.getElementById('toggleMaint').checked = false;
            }
        });
    } else {
        Swal.fire({
            title: 'Nonaktifkan Maintenance?',
            text: 'Website akan kembali bisa diakses publik.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Nonaktifkan',
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed) {
                applyMaintenanceStyle(false);
            } else {
                document.getElementById('toggleMaint').checked = true;
            }
        });
    }
}

function applyMaintenanceStyle(active) {
    const card = document.getElementById('maintCard');
    const desc = document.getElementById('maintDesc');
    if (active) {
        card.style.background = '#fef2f2';
        card.style.borderColor = '#fca5a5';
        desc.innerHTML = '<span style="color:#991b1b;font-weight:600;">⚠️ Website sedang tidak bisa diakses oleh pengguna umum!</span>';
    } else {
        card.style.background = '#f8faff';
        card.style.borderColor = '#e0efff';
        desc.innerHTML = '<span style="color:#64748b;">Website dapat diakses publik secara normal.</span>';
    }
}
</script>
@endpush
@endsection
