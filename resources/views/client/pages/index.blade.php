@extends('layouts.client')
@section('title', 'Kelola Link')
@section('page_title', 'Kelola Link')
@section('page_subtitle', 'Tambah, edit, dan atur urutan link kamu')
@section('client_content')

@php $appUrl = config('app.url'); @endphp

<div style="display:grid;grid-template-columns:3fr 2fr;gap:1.5rem;align-items:start;">

  {{-- Link List --}}
  <div>
    <div class="card">
      <div class="card-header">
        <span class="card-title"><i class="fas fa-list" style="color:#3b82f6;margin-right:.4rem;"></i>Link Saya ({{ $links->count() }})</span>
        <button onclick="openAddModal()" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Link</button>
      </div>

      @if($links->isEmpty())
      <div style="text-align:center;padding:3rem;color:#94a3b8;">
        <i class="fas fa-link" style="font-size:2.5rem;margin-bottom:.75rem;opacity:.4;display:block;"></i>
        <div style="font-size:.9rem;margin-bottom:1rem;">Belum ada link. Tambahkan link pertamamu!</div>
        <button onclick="openAddModal()" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Link</button>
      </div>
      @else
      <div id="linkList">
        @foreach($links as $link)
        <div class="link-list-item" data-id="{{ $link->id }}" style="display:flex;align-items:center;gap:.75rem;padding:.85rem;border:1px solid #e0efff;border-radius:12px;margin-bottom:.55rem;background:#fff;transition:all .2s;">
          <div class="drag-handle" title="Drag untuk atur urutan"><i class="fas fa-grip-vertical"></i></div>
          <div style="width:36px;height:36px;border-radius:10px;background:{{ $link->icon_bg ?? '#eff6ff' }};display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0;overflow:hidden;">
            @if($link->link_image)
              <img src="{{ asset('storage/link-images/'.$link->link_image) }}" style="width:100%;height:100%;object-fit:cover;">
            @else
              <i class="{{ $link->icon ?? 'fas fa-link' }}" style="color:{{ $link->icon_color ?? '#3b82f6' }};"></i>
            @endif
          </div>
          <div style="flex:1;min-width:0;">
            <div style="font-weight:600;font-size:.9rem;color:#1e293b;">{{ $link->title }}</div>
            <div style="font-size:.75rem;color:#94a3b8;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $link->url }}</div>
            @if($link->hover_animation && $link->hover_animation !== 'none')
            <span style="font-size:.65rem;background:#eff6ff;color:#3b82f6;border-radius:50px;padding:.1rem .45rem;font-weight:600;">✨ {{ ucfirst($link->hover_animation) }}</span>
            @endif
          </div>
          <div style="display:flex;align-items:center;gap:.5rem;flex-shrink:0;">
            <label class="toggle-switch">
              <input type="checkbox" {{ $link->is_active ? 'checked' : '' }} onchange="toggleLink({{ $link->id }}, this.checked)">
              <div class="toggle-track"></div>
            </label>
            <button onclick="openEditModal({{ $link->id }})" class="btn btn-warning btn-sm btn-icon" title="Edit"><i class="fas fa-pen"></i></button>
            <button onclick="deleteLink({{ $link->id }})" class="btn btn-danger btn-sm btn-icon" title="Hapus"><i class="fas fa-trash"></i></button>
            <form id="dellnk-{{ $link->id }}" action="{{ route('client.links.destroy', $link) }}" method="POST" style="display:none;">@csrf @method('DELETE')</form>
          </div>
        </div>
        @endforeach
      </div>
      <div style="font-size:.75rem;color:#94a3b8;margin-top:.5rem;text-align:center;"><i class="fas fa-arrows-alt-v"></i> Drag untuk ubah urutan</div>
      @endif
    </div>
  </div>

  {{-- Preview panel --}}
  <div style="position:sticky;top:80px;">
    <div class="card">
      <div class="card-header">
        <span class="card-title"><i class="fas fa-mobile-alt" style="color:#3b82f6;margin-right:.4rem;"></i>Preview</span>
        @if(auth()->user()->username)
        <a href="{{ url('/'.auth()->user()->username) }}" target="_blank" class="btn btn-secondary btn-sm"><i class="fas fa-external-link-alt"></i> Buka</a>
        @endif
      </div>
      <div style="border:1.5px solid #e0efff;border-radius:12px;overflow:hidden;">
        <div style="background:linear-gradient(135deg,{{ $page->bg_color_1 ?? '#eff6ff' }},{{ $page->bg_color_2 ?? '#dbeafe' }});padding:1.25rem .85rem;text-align:center;">
          <div style="width:56px;height:56px;border-radius:50%;background:#fff;margin:0 auto .55rem;border:3px solid rgba(255,255,255,.8);display:flex;align-items:center;justify-content:center;overflow:hidden;">
            @if(auth()->user()->avatar)
              <img src="{{ asset('storage/avatars/'.auth()->user()->avatar) }}" style="width:100%;height:100%;object-fit:cover;">
            @else
              <span style="font-size:1.3rem;font-weight:800;color:#3b82f6;">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span>
            @endif
          </div>
          <div style="font-weight:800;font-size:.88rem;color:#1e293b;">{{ auth()->user()->name }}</div>
          <div style="font-size:.72rem;color:#64748b;">&#64;{{ auth()->user()->username }}</div>
          @if($page->bio)<div style="font-size:.7rem;color:#475569;margin-top:.35rem;">{{ Str::limit($page->bio,70) }}</div>@endif
        </div>
        <div style="padding:.75rem;background:#f8faff;">
          @forelse($links->where('is_active',true)->take(5) as $link)
          <div style="display:flex;align-items:center;gap:.55rem;padding:.55rem .8rem;border-radius:10px;background:#fff;border:1.5px solid #e0efff;margin-bottom:.45rem;">
            <div style="width:28px;height:28px;border-radius:8px;background:{{ $link->icon_bg ?? '#eff6ff' }};display:flex;align-items:center;justify-content:center;font-size:.82rem;flex-shrink:0;overflow:hidden;">
              @if($link->link_image)
                <img src="{{ asset('storage/link-images/'.$link->link_image) }}" style="width:100%;height:100%;object-fit:cover;border-radius:6px;">
              @else
                <i class="{{ $link->icon ?? 'fas fa-link' }}" style="color:{{ $link->icon_color ?? '#3b82f6' }};"></i>
              @endif
            </div>
            <span style="font-size:.78rem;font-weight:600;color:#1e293b;">{{ $link->title }}</span>
          </div>
          @empty
          <div style="text-align:center;padding:.85rem;color:#94a3b8;font-size:.8rem;">Belum ada link aktif</div>
          @endforelse
        </div>
      </div>

      @if(auth()->user()->username)
      <div style="margin-top:.85rem;background:#f0f7ff;border:1px solid #bfdbfe;border-radius:10px;padding:.6rem .85rem;display:flex;align-items:center;justify-content:space-between;gap:.5rem;">
        <span style="font-size:.78rem;color:#2563eb;font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ $appUrl }}/{{ auth()->user()->username }}</span>
        <button onclick="copyLink()" class="btn btn-primary btn-icon btn-sm" title="Salin"><i class="fas fa-copy"></i></button>
      </div>
      @endif
    </div>
  </div>
</div>

{{-- ===== MODAL ===== --}}
<div id="linkModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,.5);z-index:1000;align-items:center;justify-content:center;padding:1rem;">
  <div style="background:#fff;border-radius:16px;width:100%;max-width:520px;max-height:92vh;overflow-y:auto;box-shadow:0 24px 60px rgba(0,0,0,.18);">

    <div style="padding:1.25rem 1.5rem;border-bottom:1px solid #e0efff;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;background:#fff;z-index:1;border-radius:16px 16px 0 0;">
      <span style="font-family:'Sora',sans-serif;font-weight:700;font-size:1rem;color:#1e293b;" id="modalTitle">Tambah Link</span>
      <button onclick="closeModal()" style="background:none;border:none;cursor:pointer;color:#94a3b8;font-size:1.2rem;padding:.2rem;line-height:1;"><i class="fas fa-times"></i></button>
    </div>

    {{-- IMPORTANT: form has enctype for file uploads --}}
    <form id="linkForm" method="POST" enctype="multipart/form-data" style="padding:1.5rem;" onsubmit="submitLinkForm(event)">
      @csrf
      <input type="hidden" name="_method" id="formMethod" value="POST">

      <div class="form-group">
        <label class="form-label">Judul Link <span style="color:#ef4444;">*</span></label>
        <input type="text" name="title" id="linkTitle" class="form-input" placeholder="Contoh: Instagram Saya" required>
      </div>

      <div class="form-group">
        <label class="form-label">URL <span style="color:#ef4444;">*</span></label>
        <input type="url" name="url" id="linkUrl" class="form-input" placeholder="https://instagram.com/username" required>
      </div>

      {{-- Icon section --}}
      <div style="background:#f8faff;border:1px solid #e0efff;border-radius:12px;padding:1rem;margin-bottom:1.1rem;">
        <div style="font-size:.82rem;font-weight:700;color:#374151;margin-bottom:.75rem;">🎨 Ikon & Gambar</div>

        <div class="form-group">
          <label class="form-label" style="font-size:.8rem;">Font Awesome Class</label>
          <div style="display:flex;gap:.5rem;align-items:center;">
            <input type="text" name="icon" id="linkIcon" class="form-input" placeholder="fab fa-instagram" style="font-size:.85rem;" oninput="updateIconPreview()">
            <div id="iconPreview" style="width:38px;height:38px;border-radius:9px;flex-shrink:0;display:flex;align-items:center;justify-content:center;transition:all .2s;">
              <i id="iconPreviewEl" class="fas fa-link" style="font-size:1rem;"></i>
            </div>
          </div>
          <div class="form-hint"><a href="https://fontawesome.com/icons" target="_blank" style="color:#3b82f6;">fontawesome.com</a></div>
        </div>

        {{-- Quick icons --}}
        <div style="margin-bottom:.75rem;">
          <div style="font-size:.75rem;font-weight:600;color:#64748b;margin-bottom:.4rem;">Pilih cepat:</div>
          <div style="display:flex;flex-wrap:wrap;gap:.35rem;">
            @foreach([
              ['fab fa-instagram','#fdf2f8','#a855f7','IG'],
              ['fab fa-youtube','#fef2f2','#ef4444','YT'],
              ['fab fa-tiktok','#f0fdf4','#10b981','TK'],
              ['fab fa-twitter','#eff6ff','#0ea5e9','X'],
              ['fab fa-facebook','#eff6ff','#1877f2','FB'],
              ['fab fa-whatsapp','#f0fdf4','#10b981','WA'],
              ['fab fa-telegram','#eff6ff','#0ea5e9','TG'],
              ['fab fa-spotify','#f0fdf4','#10b981','SP'],
              ['fab fa-github','#f8fafc','#1e293b','GH'],
              ['fas fa-globe','#eff6ff','#3b82f6','WEB'],
              ['fas fa-envelope','#fef3c7','#f59e0b','EM'],
              ['fas fa-shopping-bag','#fef3c7','#f59e0b','SH'],
              ['fab fa-linkedin','#eff6ff','#0a66c2','LI'],
              ['fas fa-store','#f0fdf4','#10b981','TKP'],
            ] as $qi)
            <button type="button" onclick="quickIcon('{{ $qi[0] }}','{{ $qi[1] }}','{{ $qi[2] }}')"
                style="padding:.25rem .5rem;border:1.5px solid #e0efff;border-radius:6px;background:{{ $qi[1] }};cursor:pointer;font-size:.68rem;font-weight:700;color:#374151;display:inline-flex;align-items:center;gap:.25rem;transition:all .15s;"
                onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'">
              <i class="{{ $qi[0] }}" style="color:{{ $qi[2] }};font-size:.8rem;"></i>{{ $qi[3] }}
            </button>
            @endforeach
          </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:.65rem;">
          <div>
            <label class="form-label" style="font-size:.78rem;">BG Ikon</label>
            <input type="color" name="icon_bg" id="linkIconBg" class="form-input" value="#eff6ff" style="height:38px;padding:.2rem .4rem;cursor:pointer;" oninput="updateIconPreview()">
          </div>
          <div>
            <label class="form-label" style="font-size:.78rem;">Warna Ikon</label>
            <input type="color" name="icon_color" id="linkIconColor" class="form-input" value="#3b82f6" style="height:38px;padding:.2rem .4rem;cursor:pointer;" oninput="updateIconPreview()">
          </div>
        </div>
      </div>

      {{-- Image upload --}}
      <div style="background:#f8faff;border:1px solid #e0efff;border-radius:12px;padding:1rem;margin-bottom:1.1rem;">
        <div style="font-size:.82rem;font-weight:700;color:#374151;margin-bottom:.65rem;">🖼️ Gambar Custom <span style="font-weight:400;color:#94a3b8;">(gantikan ikon)</span></div>
        <div style="display:flex;align-items:center;gap:.75rem;">
          <div id="linkImageDisplay" style="width:44px;height:44px;border-radius:10px;background:#eff6ff;border:1.5px dashed #bfdbfe;display:flex;align-items:center;justify-content:center;flex-shrink:0;overflow:hidden;cursor:pointer;" onclick="document.getElementById('linkImageInput').click()">
            <i class="fas fa-image" style="color:#93c5fd;font-size:.9rem;" id="linkImageIcon"></i>
          </div>
          <div style="flex:1;">
            <input type="file" name="link_image" id="linkImageInput" accept="image/*" style="display:none;" onchange="onLinkImageChange(this)">
            <input type="hidden" name="remove_link_image" id="removeLinkImage" value="0">
            <button type="button" onclick="document.getElementById('linkImageInput').click()" class="btn btn-secondary btn-sm"><i class="fas fa-upload"></i> Upload</button>
            <button type="button" id="removeLinkImgBtn" onclick="removeLinkImage()" class="btn btn-danger btn-sm" style="display:none;margin-left:.4rem;"><i class="fas fa-times"></i> Hapus</button>
            <div class="form-hint" style="margin-top:.3rem;">JPG, PNG, WebP. Maks 2MB.</div>
          </div>
        </div>
      </div>

      {{-- Hover Animation --}}
      <div class="form-group">
        <label class="form-label">Animasi Hover</label>
        <select name="hover_animation" id="linkAnimation" class="form-select">
          <option value="none">Tidak ada animasi</option>
          <option value="zoom">🔍 Zoom In</option>
          <option value="pulse">💓 Pulse</option>
          <option value="tada">🎉 Tada</option>
          <option value="bounce">⬆️ Bounce</option>
          <option value="shake">📳 Shake</option>
          <option value="heartbeat">❤️ Heartbeat</option>
          <option value="rubber">🪀 Rubber Band</option>
          <option value="wobble">〰️ Wobble</option>
          <option value="swing">🔄 Swing</option>
          <option value="jello">🍮 Jello</option>
          <option value="glow">✨ Glow</option>
        </select>
        <div style="margin-top:.5rem;background:#f8faff;border-radius:8px;padding:.45rem .75rem;border:1px solid #e0efff;display:flex;align-items:center;gap:.65rem;">
          <div id="animDemoCard" class="animate__animated" style="background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;padding:.3rem .85rem;border-radius:10px;font-size:.78rem;font-weight:600;cursor:pointer;transition:all .2s;" onclick="runAnimDemo()">▶ Demo</div>
          <span style="font-size:.72rem;color:#94a3b8;">Klik tombol untuk preview</span>
        </div>
      </div>

      <div class="form-group">
        <label class="form-checkbox">
          <input type="checkbox" name="is_active" id="linkActive" value="1" checked>
          <span>Tampilkan di halaman publik</span>
        </label>
      </div>

      <div style="display:flex;gap:.6rem;justify-content:flex-end;padding-top:.75rem;border-top:1px solid #e0efff;">
        <button type="button" onclick="closeModal()" class="btn btn-outline">Batal</button>
        <button type="submit" id="submitBtn" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Link</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
const APP_URL = '{{ $appUrl }}';
let currentLinkId = null;

// ===== SORTABLE =====
const listEl = document.getElementById('linkList');
if (listEl) {
    Sortable.create(listEl, {
        handle: '.drag-handle',
        animation: 150,
        ghostClass: 'sortable-ghost',
        onEnd() {
            const order = Array.from(listEl.querySelectorAll('.link-list-item')).map(el => el.dataset.id);
            fetch('{{ route("client.links.reorder") }}', {
                method: 'POST',
                headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN':'{{ csrf_token() }}' },
                body: JSON.stringify({ order })
            });
        }
    });
}

// ===== MODAL OPEN/CLOSE =====
function openAddModal() {
    currentLinkId = null;
    document.getElementById('linkForm').action = '{{ route("client.links.store") }}';
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('modalTitle').textContent = 'Tambah Link';
    // Reset all fields
    document.getElementById('linkTitle').value      = '';
    document.getElementById('linkUrl').value        = '';
    document.getElementById('linkIcon').value       = '';
    document.getElementById('linkIconBg').value     = '#eff6ff';
    document.getElementById('linkIconColor').value  = '#3b82f6';
    document.getElementById('linkActive').checked   = true;
    document.getElementById('linkAnimation').value  = 'none';
    document.getElementById('removeLinkImage').value= '0';
    document.getElementById('linkImageInput').value = '';
    document.getElementById('linkImageDisplay').innerHTML = '<i class="fas fa-image" style="color:#93c5fd;font-size:.9rem;"></i>';
    document.getElementById('removeLinkImgBtn').style.display = 'none';
    updateIconPreview();
    showModal();
}

function openEditModal(id) {
    currentLinkId = id;
    fetch(`/dashboard/links/${id}/edit`, {
        headers: { 'Accept':'application/json', 'X-CSRF-TOKEN':'{{ csrf_token() }}' }
    })
    .then(r => r.json())
    .then(data => {
        document.getElementById('linkForm').action = `/dashboard/links/${id}`;
        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('modalTitle').textContent = 'Edit Link';
        document.getElementById('linkTitle').value     = data.title || '';
        document.getElementById('linkUrl').value       = data.url   || '';
        document.getElementById('linkIcon').value      = data.icon  || '';
        document.getElementById('linkIconBg').value    = data.icon_bg    || '#eff6ff';
        document.getElementById('linkIconColor').value = data.icon_color || '#3b82f6';
        document.getElementById('linkActive').checked  = !!data.is_active;
        document.getElementById('linkAnimation').value = data.hover_animation || 'none';
        document.getElementById('removeLinkImage').value = '0';
        document.getElementById('linkImageInput').value  = '';

        // Show existing image if any
        if (data.link_image) {
            const imgUrl = `/storage/link-images/${data.link_image}`;
            document.getElementById('linkImageDisplay').innerHTML = `<img src="${imgUrl}" style="width:100%;height:100%;object-fit:cover;border-radius:10px;">`;
            document.getElementById('removeLinkImgBtn').style.display = 'inline-flex';
        } else {
            document.getElementById('linkImageDisplay').innerHTML = '<i class="fas fa-image" style="color:#93c5fd;font-size:.9rem;"></i>';
            document.getElementById('removeLinkImgBtn').style.display = 'none';
        }

        updateIconPreview();
        showModal();
    })
    .catch(() => Swal.fire('Error', 'Gagal memuat data link.', 'error'));
}

function showModal() {
    document.getElementById('linkModal').style.display = 'flex';
    document.body.style.overflow = 'hidden';
    setTimeout(() => document.getElementById('linkTitle').focus(), 120);
}

function closeModal() {
    document.getElementById('linkModal').style.display = 'none';
    document.body.style.overflow = '';
}

// ===== FORM SUBMIT using FormData (handles file uploads) =====
function submitLinkForm(e) {
    e.preventDefault();
    const form = document.getElementById('linkForm');
    const btn  = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';

    const formData = new FormData(form);

    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(async r => {
        let data = null;
        try { data = await r.json(); } catch(err) {}

        if (r.ok) {
            // JSON success response from wantsJson()
            closeModal();
            Swal.fire({ icon:'success', title:'Berhasil!', text: data?.message || 'Link tersimpan!', timer:1800, showConfirmButton:false })
                .then(() => window.location.reload());
        } else {
            // Validation error (422) or other error
            let msg = 'Terjadi kesalahan.';
            if (data?.errors) {
                msg = Object.values(data.errors)[0]?.[0] || msg;
            } else if (data?.message) {
                msg = data.message;
            }
            Swal.fire('Gagal!', msg, 'error');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-save"></i> Simpan Link';
        }
    })
    .catch(err => {
        console.error('Submit error:', err);
        Swal.fire('Error', 'Koneksi gagal. Coba lagi.', 'error');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save"></i> Simpan Link';
    });
}

// ===== ICON =====
function updateIconPreview() {
    const cls   = document.getElementById('linkIcon').value || 'fas fa-link';
    const bg    = document.getElementById('linkIconBg').value    || '#eff6ff';
    const color = document.getElementById('linkIconColor').value || '#3b82f6';
    const prev  = document.getElementById('iconPreview');
    const el    = document.getElementById('iconPreviewEl');
    prev.style.background = bg;
    el.className = cls;
    el.style.color = color;
}

function quickIcon(icon, bg, color) {
    document.getElementById('linkIcon').value      = icon;
    document.getElementById('linkIconBg').value    = bg;
    document.getElementById('linkIconColor').value = color;
    updateIconPreview();
}

// ===== LINK IMAGE =====
function onLinkImageChange(input) {
    if (input.files && input.files[0]) {
        const r = new FileReader();
        r.onload = e => {
            document.getElementById('linkImageDisplay').innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;border-radius:10px;">`;
            document.getElementById('removeLinkImgBtn').style.display = 'inline-flex';
            document.getElementById('removeLinkImage').value = '0';
        };
        r.readAsDataURL(input.files[0]);
    }
}

function removeLinkImage() {
    document.getElementById('removeLinkImage').value = '1';
    document.getElementById('linkImageInput').value  = '';
    document.getElementById('linkImageDisplay').innerHTML = '<i class="fas fa-image" style="color:#93c5fd;font-size:.9rem;"></i>';
    document.getElementById('removeLinkImgBtn').style.display = 'none';
}

// ===== ANIMATION DEMO =====
function runAnimDemo() {
    const val  = document.getElementById('linkAnimation').value;
    const card = document.getElementById('animDemoCard');
    card.className = 'animate__animated';
    void card.offsetWidth; // reflow
    if (val === 'zoom')       { card.style.transform='scale(1.12)'; setTimeout(()=>card.style.transform='scale(1)',400); }
    else if (val === 'glow')  { card.style.boxShadow='0 0 22px rgba(59,130,246,.7)'; setTimeout(()=>card.style.boxShadow='',600); }
    else if (val !== 'none')  {
        const map={pulse:'animate__pulse',tada:'animate__tada',bounce:'animate__bounce',shake:'animate__shakeX',heartbeat:'animate__heartBeat',rubber:'animate__rubberBand',wobble:'animate__wobble',swing:'animate__swing',jello:'animate__jello'};
        if(map[val]) { card.classList.add(map[val]); setTimeout(()=>card.classList.remove(map[val]),1000); }
    }
}

// ===== TOGGLE & OTHER =====
function toggleLink(id, active) {
    fetch(`/dashboard/links/${id}/toggle`, {
        method: 'PATCH',
        headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN':'{{ csrf_token() }}' },
        body: JSON.stringify({ is_active: active })
    });
}

function deleteLink(id) {
    Swal.fire({
        title: 'Hapus Link?',
        text: 'Link ini akan dihapus permanen.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then(r => { if (r.isConfirmed) document.getElementById('dellnk-'+id).submit(); });
}

function copyLink() {
    navigator.clipboard.writeText(APP_URL + '/{{ auth()->user()->username }}')
        .then(() => Swal.fire({ icon:'success', title:'Link Disalin!', timer:1500, showConfirmButton:false }));
}

// Close on backdrop / Escape
document.getElementById('linkModal').addEventListener('click', function(e) { if(e.target===this) closeModal(); });
document.addEventListener('keydown', e => { if(e.key==='Escape') closeModal(); });
</script>
@endpush
@endsection
