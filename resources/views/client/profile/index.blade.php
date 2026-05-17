@extends('layouts.client')
@section('title', 'Profil Saya')
@section('page_title', 'Profil Saya')
@section('page_subtitle', 'Kelola info akun dan link sosial media kamu')
@section('client_content')

@php $page = auth()->user()->page; @endphp

<div style="display:grid;grid-template-columns:2fr 1.2fr;gap:1.5rem;align-items:start;">

  {{-- LEFT COLUMN --}}
  <div style="display:flex;flex-direction:column;gap:1.25rem;">

    {{-- Edit Profile --}}
    <div class="card">
      <div class="card-header"><span class="card-title"><i class="fas fa-user-edit" style="color:#3b82f6;margin-right:.4rem;"></i>Edit Profil</span></div>
      <form action="{{ route('client.profile.update') }}" method="POST">
        @csrf @method('PUT')
        @if(session('success') && str_contains(session('success'),'rofil'))
        <div class="alert alert-success" style="margin-bottom:1rem;"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;">
          <div class="form-group">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="name" class="form-input {{ $errors->has('name') ? 'error' : '' }}" value="{{ auth()->user()->name }}" required>
            @error('name')<div class="form-error">{{ $message }}</div>@enderror
          </div>
          <div class="form-group">
            <label class="form-label">Username</label>
            <div style="position:relative;">
              <span style="position:absolute;left:.85rem;top:50%;transform:translateY(-50%);color:#94a3b8;">@</span>
              <input type="text" name="username" class="form-input {{ $errors->has('username') ? 'error' : '' }}" value="{{ auth()->user()->username }}" required style="padding-left:1.75rem;">
            </div>
            @error('username')<div class="form-error">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-input {{ $errors->has('email') ? 'error' : '' }}" value="{{ auth()->user()->email }}" required>
          @error('email')<div class="form-error">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Profil</button>
      </form>
    </div>

    {{-- Sosial Media Links --}}
    <div class="card">
      <div class="card-header">
        <span class="card-title"><i class="fas fa-share-alt" style="color:#a855f7;margin-right:.4rem;"></i>Ikon Sosial Media</span>
        <button onclick="openSocialModal()" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah</button>
      </div>

      <div style="margin-bottom:.75rem;padding:.65rem .85rem;background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;font-size:.82rem;color:#1d4ed8;">
        <i class="fas fa-info-circle"></i>
        Ikon sosial tampil sebagai baris ikon bulat di bawah nama di halaman publikmu. Aktifkan di <a href="{{ route('client.appearance') }}" style="font-weight:700;color:#1d4ed8;">Tampilan → Ikon Sosial Media</a>.
      </div>

      @php $socialLinks = $page ? $page->links()->where('is_social', true)->orderBy('sort_order')->get() : collect(); @endphp

      @if($socialLinks->isEmpty())
      <div style="text-align:center;padding:2rem;color:#94a3b8;">
        <i class="fas fa-share-alt" style="font-size:2rem;opacity:.35;display:block;margin-bottom:.6rem;"></i>
        <div style="font-size:.88rem;">Belum ada ikon sosial. Tambahkan sekarang!</div>
      </div>
      @else
      <div id="socialList">
        @foreach($socialLinks as $sl)
        <div style="display:flex;align-items:center;gap:.75rem;padding:.75rem;border:1px solid #e0efff;border-radius:10px;margin-bottom:.5rem;background:#fff;">
          <div style="width:36px;height:36px;border-radius:50%;background:{{ $sl->icon_bg ?? '#eff6ff' }};display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0;">
            <i class="{{ $sl->icon ?? 'fas fa-link' }}" style="color:{{ $sl->icon_color ?? '#3b82f6' }};"></i>
          </div>
          <div style="flex:1;min-width:0;">
            <div style="font-weight:600;font-size:.88rem;color:#1e293b;">{{ $sl->title }}</div>
            <div style="font-size:.75rem;color:#94a3b8;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $sl->url }}</div>
          </div>
          <div style="display:flex;gap:.4rem;flex-shrink:0;">
            <button onclick="openSocialEditModal({{ $sl->id }})" class="btn btn-warning btn-sm btn-icon" title="Edit"><i class="fas fa-pen"></i></button>
            <button onclick="deleteSocial({{ $sl->id }})" class="btn btn-danger btn-sm btn-icon" title="Hapus"><i class="fas fa-trash"></i></button>
            <form id="delsoc-{{ $sl->id }}" action="{{ route('client.links.destroy', $sl) }}" method="POST" style="display:none;">@csrf @method('DELETE')</form>
          </div>
        </div>
        @endforeach
      </div>
      @endif
    </div>

    {{-- Change Password --}}
    <div class="card">
      <div class="card-header"><span class="card-title"><i class="fas fa-lock" style="color:#f59e0b;margin-right:.4rem;"></i>Ganti Password</span></div>
      <form action="{{ route('client.profile.password') }}" method="POST">
        @csrf @method('PUT')
        @if(session('success') && str_contains(session('success'),'assword'))
        <div class="alert alert-success" style="margin-bottom:1rem;"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        <div class="form-group">
          <label class="form-label">Password Saat Ini</label>
          <input type="password" name="current_password" class="form-input {{ $errors->has('current_password') ? 'error' : '' }}" placeholder="Password lama" required>
          @error('current_password')<div class="form-error">{{ $message }}</div>@enderror
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;">
          <div class="form-group">
            <label class="form-label">Password Baru</label>
            <input type="password" name="password" class="form-input {{ $errors->has('password') ? 'error' : '' }}" placeholder="Min. 8 karakter" required>
            @error('password')<div class="form-error">{{ $message }}</div>@enderror
          </div>
          <div class="form-group">
            <label class="form-label">Konfirmasi</label>
            <input type="password" name="password_confirmation" class="form-input" placeholder="Ulangi password" required>
          </div>
        </div>
        <button type="submit" class="btn btn-warning"><i class="fas fa-key"></i> Ganti Password</button>
      </form>
    </div>

  </div>

  {{-- RIGHT COLUMN --}}
  <div style="display:flex;flex-direction:column;gap:1rem;">

    {{-- Account card --}}
    <div class="card" style="text-align:center;">
      <div style="width:76px;height:76px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#60a5fa);margin:0 auto 1rem;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.8rem;font-weight:700;overflow:hidden;border:3px solid #bfdbfe;">
        @if(auth()->user()->avatar)<img src="{{ asset('storage/avatars/'.auth()->user()->avatar) }}" style="width:100%;height:100%;object-fit:cover;">
        @else {{ strtoupper(substr(auth()->user()->name,0,1)) }} @endif
      </div>
      <div style="font-weight:700;font-size:1rem;color:#1e293b;">{{ auth()->user()->name }}</div>
      <div style="font-size:.85rem;color:#64748b;margin:.2rem 0;">&#64;{{ auth()->user()->username }}</div>
      <div style="margin:.75rem 0;"><span class="badge badge-blue">{{ ucfirst(auth()->user()->role) }}</span></div>
      <div style="font-size:.78rem;color:#94a3b8;padding-top:.75rem;border-top:1px solid #e0efff;">Bergabung sejak {{ auth()->user()->created_at->format('d M Y') }}</div>
    </div>

    {{-- Quick links --}}
    <div class="card">
      <div class="card-title" style="margin-bottom:.75rem;font-size:.9rem;"><i class="fas fa-bolt" style="color:#f59e0b;margin-right:.4rem;"></i>Aksi Cepat</div>
      <div style="display:flex;flex-direction:column;gap:.5rem;">
        <a href="{{ route('client.appearance') }}" class="btn btn-secondary btn-sm" style="justify-content:flex-start;"><i class="fas fa-palette"></i> Edit Tampilan</a>
        <a href="{{ route('client.pages.index') }}" class="btn btn-secondary btn-sm" style="justify-content:flex-start;"><i class="fas fa-link"></i> Kelola Link</a>
        @if(auth()->user()->username)
        <a href="{{ url('/'.auth()->user()->username) }}" target="_blank" class="btn btn-success btn-sm" style="justify-content:flex-start;"><i class="fas fa-external-link-alt"></i> Lihat Halaman Publik</a>
        @endif
        <a href="{{ route('client.settings') }}" class="btn btn-outline btn-sm" style="justify-content:flex-start;color:#ef4444;border-color:#fca5a5;"><i class="fas fa-trash" style="color:#ef4444;"></i> Hapus Akun</a>
      </div>
    </div>

  </div>
</div>

{{-- SOCIAL MODAL --}}
<div id="socialModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.5);z-index:1000;align-items:center;justify-content:center;padding:1rem;">
  <div style="background:#fff;border-radius:16px;width:100%;max-width:460px;box-shadow:0 24px 60px rgba(0,0,0,.18);overflow:hidden;">
    <div style="padding:1.25rem 1.5rem;border-bottom:1px solid #e0efff;display:flex;align-items:center;justify-content:space-between;background:#fff;">
      <span style="font-family:'Sora',sans-serif;font-weight:700;font-size:1rem;color:#1e293b;" id="socialModalTitle">Tambah Ikon Sosial</span>
      <button onclick="closeSocialModal()" style="background:none;border:none;cursor:pointer;color:#94a3b8;font-size:1.1rem;padding:.2rem;"><i class="fas fa-times"></i></button>
    </div>

    <form id="socialForm" method="POST" style="padding:1.5rem;" onsubmit="submitSocialForm(event)">
      @csrf
      <input type="hidden" name="_method" id="socialMethod" value="POST">

      {{-- Quick social picks --}}
      <div class="form-group">
        <label class="form-label">Pilih Platform</label>
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:.5rem;margin-bottom:.5rem;">
          @foreach([
            ['Instagram','fab fa-instagram','#fdf2f8','#a855f7','https://instagram.com/'],
            ['Twitter/X','fab fa-twitter','#eff6ff','#0ea5e9','https://twitter.com/'],
            ['TikTok','fab fa-tiktok','#f0fdf4','#10b981','https://tiktok.com/@'],
            ['YouTube','fab fa-youtube','#fef2f2','#ef4444','https://youtube.com/'],
            ['Facebook','fab fa-facebook','#eff6ff','#1877f2','https://facebook.com/'],
            ['LinkedIn','fab fa-linkedin','#eff6ff','#0a66c2','https://linkedin.com/in/'],
            ['GitHub','fab fa-github','#f8fafc','#1e293b','https://github.com/'],
            ['Spotify','fab fa-spotify','#f0fdf4','#10b981','https://open.spotify.com/'],
            ['WhatsApp','fab fa-whatsapp','#f0fdf4','#10b981','https://wa.me/'],
            ['Telegram','fab fa-telegram','#eff6ff','#0ea5e9','https://t.me/'],
            ['Discord','fab fa-discord','#f5f3ff','#5865f2','https://discord.gg/'],
            ['Email','fas fa-envelope','#fef3c7','#f59e0b','mailto:'],
          ] as $sp)
          <button type="button" onclick="fillSocial('{{ $sp[0] }}','{{ $sp[1] }}','{{ $sp[2] }}','{{ $sp[3] }}','{{ $sp[4] }}')"
              id="spbtn_{{ \Illuminate\Support\Str::slug($sp[0]) }}"
              style="padding:.5rem .3rem;border:1.5px solid #e0efff;border-radius:9px;background:{{ $sp[2] }};cursor:pointer;display:flex;flex-direction:column;align-items:center;gap:.2rem;transition:all .15s;"
              onmouseover="this.style.borderColor='{{ $sp[3] }}';this.style.transform='scale(1.05)'"
              onmouseout="this.style.borderColor='#e0efff';this.style.transform='scale(1)'">
            <i class="{{ $sp[1] }}" style="color:{{ $sp[3] }};font-size:1.1rem;"></i>
            <span style="font-size:.6rem;font-weight:700;color:#374151;white-space:nowrap;">{{ $sp[0] }}</span>
          </button>
          @endforeach
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Judul <span style="color:#ef4444;">*</span></label>
        <input type="text" name="title" id="socialTitle" class="form-input" placeholder="Instagram" required>
      </div>

      <div class="form-group">
        <label class="form-label">URL / Link <span style="color:#ef4444;">*</span></label>
        <input type="text" name="url" id="socialUrl" class="form-input" placeholder="https://instagram.com/username" required>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:.65rem;">
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label" style="font-size:.78rem;">Ikon FA</label>
          <input type="text" name="icon" id="socialIcon" class="form-input" placeholder="fab fa-instagram" style="font-size:.82rem;">
        </div>
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label" style="font-size:.78rem;">BG</label>
          <input type="color" name="icon_bg" id="socialIconBg" class="form-input" value="#fdf2f8" style="height:40px;padding:.25rem;">
        </div>
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label" style="font-size:.78rem;">Warna</label>
          <input type="color" name="icon_color" id="socialIconColor" class="form-input" value="#a855f7" style="height:40px;padding:.25rem;">
        </div>
      </div>

      <input type="hidden" name="is_social" value="1">

      <div style="display:flex;gap:.6rem;justify-content:flex-end;margin-top:1.25rem;padding-top:1rem;border-top:1px solid #e0efff;">
        <button type="button" onclick="closeSocialModal()" class="btn btn-outline">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
const STORE_URL  = '{{ route("client.links.store") }}';
const CSRF_TOKEN = '{{ csrf_token() }}';

function openSocialModal() {
    document.getElementById('socialMethod').value = 'POST';
    document.getElementById('socialForm').action  = STORE_URL;
    document.getElementById('socialModalTitle').textContent = 'Tambah Ikon Sosial';
    document.getElementById('socialTitle').value     = '';
    document.getElementById('socialUrl').value       = '';
    document.getElementById('socialIcon').value      = '';
    document.getElementById('socialIconBg').value    = '#eff6ff';
    document.getElementById('socialIconColor').value = '#3b82f6';
    showSocialModal();
}

function openSocialEditModal(id) {
    fetch(`/dashboard/links/${id}/edit`, { headers:{'Accept':'application/json','X-CSRF-TOKEN':CSRF_TOKEN} })
    .then(r => r.json())
    .then(data => {
        document.getElementById('socialMethod').value = 'PUT';
        document.getElementById('socialForm').action  = `/dashboard/links/${id}`;
        document.getElementById('socialModalTitle').textContent = 'Edit Ikon Sosial';
        document.getElementById('socialTitle').value     = data.title     || '';
        document.getElementById('socialUrl').value       = data.url       || '';
        document.getElementById('socialIcon').value      = data.icon      || '';
        document.getElementById('socialIconBg').value    = data.icon_bg    || '#eff6ff';
        document.getElementById('socialIconColor').value = data.icon_color || '#3b82f6';
        showSocialModal();
    })
    .catch(() => Swal.fire('Error','Gagal memuat data.','error'));
}

function fillSocial(title, icon, bg, color, urlPrefix) {
    document.getElementById('socialTitle').value     = title;
    document.getElementById('socialIcon').value      = icon;
    document.getElementById('socialIconBg').value    = bg;
    document.getElementById('socialIconColor').value = color;
    const urlEl = document.getElementById('socialUrl');
    if (!urlEl.value || urlEl.value === 'https://' || !urlEl.value.startsWith('http')) {
        urlEl.value = urlPrefix;
    }
    urlEl.focus();
    urlEl.setSelectionRange(urlEl.value.length, urlEl.value.length);
    // Highlight selected platform
    document.querySelectorAll('[id^="spbtn_"]').forEach(b => b.style.borderWidth = '1.5px');
    const slug = title.toLowerCase().replace(/[^a-z0-9]/g, '-');
    const btn = document.getElementById('spbtn_'+slug);
    if (btn) btn.style.borderWidth = '2.5px';
}

function showSocialModal() {
    document.getElementById('socialModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeSocialModal() {
    document.getElementById('socialModal').style.display = 'none';
    document.body.style.overflow = '';
}

function submitSocialForm(e) {
    e.preventDefault();
    const form    = document.getElementById('socialForm');
    const formData = new FormData(form);

    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN,
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(async r => {
        let data = null;
        try { data = await r.json(); } catch(e) {}
        if (r.ok && data?.ok) {
            closeSocialModal();
            Swal.fire({icon:'success',title:'Berhasil!',text:data?.message||'Ikon sosial tersimpan!',timer:1800,showConfirmButton:false})
                .then(() => window.location.reload());
        } else {
            let msg = 'Terjadi kesalahan.';
            if (data?.errors) {
                msg = Object.values(data.errors)[0]?.[0] || msg;
            } else if (data?.message) {
                msg = data.message;
            }
            Swal.fire('Gagal!', msg, 'error');
        }
    })
    .catch(() => Swal.fire('Error','Koneksi gagal.','error'));
}

function deleteSocial(id) {
    Swal.fire({
        title:'Hapus Ikon Sosial?',
        text:'Ikon ini akan dihapus dari halamanmu.',
        icon:'warning',
        showCancelButton:true,
        confirmButtonColor:'#ef4444',
        cancelButtonColor:'#6b7280',
        confirmButtonText:'Ya, Hapus',
        cancelButtonText:'Batal'
    }).then(r => { if(r.isConfirmed) document.getElementById('delsoc-'+id).submit(); });
}

// Close on backdrop
document.getElementById('socialModal').addEventListener('click', function(e){ if(e.target===this) closeSocialModal(); });
document.addEventListener('keydown', e => { if(e.key==='Escape') closeSocialModal(); });
</script>
@endpush
@endsection
