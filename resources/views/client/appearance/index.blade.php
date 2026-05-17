@extends('layouts.client')
@section('title', 'Tampilan')
@section('page_title', 'Tampilan')
@section('page_subtitle', 'Kustomisasi halaman link kamu')
@section('client_content')

@php
$appUrl   = rtrim(config('app.url'), '/');
$bg1      = $page->bg_color_1    ?? '#eff6ff';
$bg2      = $page->bg_color_2    ?? '#dbeafe';
$accent   = $page->accent_color  ?? '#3b82f6';
$cardSt   = $page->card_style    ?? 'rounded';
$hasBgImg = $page->bg_image      ? true : false;
$pub      = $page->is_published     ?? true;
$brand    = $page->show_branding    ?? true;
$social   = $page->show_social_icons ?? true;
$cardBorderRadius = ['rounded'=>'10px','pill'=>'50px','square'=>'4px'][$cardSt] ?? '10px';
@endphp

<style>
  .card-sel-btn { border:2px solid #e0efff; border-radius:10px; padding:.75rem; text-align:center; cursor:pointer; background:#f8faff; transition:all .18s; }
  .card-sel-btn.active { border-color:#3b82f6; background:#eff6ff; }
  .card-sel-btn.active span { color:#2563eb; }
  .card-sel-btn:hover { border-color:#93c5fd; background:#f0f7ff; }
  .prev-link { display:flex;align-items:center;gap:.5rem;padding:.5rem .7rem;background:rgba(255,255,255,.92);border:1.5px solid rgba(255,255,255,.8);margin-bottom:.4rem;transition:border-radius .25s; }
  .tab-btn { padding:.4rem .85rem; border-radius:8px; font-size:.82rem; font-weight:600; font-family:inherit; cursor:pointer; border:1.5px solid #e0efff; background:#f8faff; color:#475569; transition:all .18s; }
  .tab-btn.active { background:linear-gradient(135deg,#3b82f6,#2563eb); color:#fff; border-color:#3b82f6; box-shadow:0 2px 8px rgba(59,130,246,.3); }
  .preset-swatch { aspect-ratio:4/3; border-radius:10px; border:2px solid transparent; cursor:pointer; transition:all .2s; position:relative; overflow:hidden; }
  .preset-swatch:hover { border-color:#fff; transform:scale(1.04); box-shadow:0 4px 12px rgba(0,0,0,.2); }
  .preset-swatch span { position:absolute;bottom:.3rem;left:0;right:0;text-align:center;font-size:.58rem;color:rgba(255,255,255,.95);font-weight:700;text-shadow:0 1px 4px rgba(0,0,0,.6); }
</style>

<form action="{{ route('client.appearance.update') }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')

<div style="display:grid;grid-template-columns:3fr 2fr;gap:1.5rem;align-items:start;">

{{-- ===== LEFT: SETTINGS ===== --}}
<div style="display:flex;flex-direction:column;gap:1.25rem;">

  {{-- Profile --}}
  <div class="card">
    <div class="card-header"><span class="card-title"><i class="fas fa-user-circle" style="color:#3b82f6;margin-right:.4rem;"></i>Info Profil</span></div>

    <div class="form-group">
      <label class="form-label">Foto Profil</label>
      <div style="display:flex;align-items:center;gap:1rem;">
        <div id="avatarDisplay" style="width:68px;height:68px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#60a5fa);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.5rem;font-weight:700;overflow:hidden;border:3px solid #bfdbfe;flex-shrink:0;">
          @if(auth()->user()->avatar)<img src="{{ asset('storage/avatars/'.auth()->user()->avatar) }}" style="width:100%;height:100%;object-fit:cover;">
          @else {{ strtoupper(substr(auth()->user()->name,0,1)) }} @endif
        </div>
        <div>
          <input type="file" name="avatar" id="avatarInput" accept="image/*" style="display:none;" onchange="onAvatarPick(this)">
          <button type="button" onclick="document.getElementById('avatarInput').click()" class="btn btn-secondary btn-sm"><i class="fas fa-upload"></i> Upload Foto</button>
          <div class="form-hint" style="margin-top:.35rem;">JPG, PNG, WebP · Maks 2MB</div>
        </div>
      </div>
    </div>

    <div class="form-group">
      <label class="form-label">Judul Halaman</label>
      <input type="text" name="title" id="fTitle" class="form-input" value="{{ $page->title ?? auth()->user()->name }}" oninput="previewUpdate()">
    </div>

    <div class="form-group">
      <label class="form-label">Username</label>
      <div style="position:relative;">
        <span style="position:absolute;left:.85rem;top:50%;transform:translateY(-50%);color:#94a3b8;">@</span>
        <input type="text" name="username" id="fUsername" class="form-input" value="{{ auth()->user()->username }}" style="padding-left:1.7rem;" oninput="previewUpdate()">
      </div>
      <div class="form-hint">URL: <span id="urlDisplay" style="color:#3b82f6;font-weight:600;">{{ $appUrl }}/{{ auth()->user()->username }}</span></div>
    </div>

    <div class="form-group">
      <label class="form-label">Bio / Deskripsi</label>
      <textarea name="bio" id="fBio" class="form-textarea" oninput="previewUpdate()">{{ $page->bio ?? '' }}</textarea>
    </div>
  </div>

  {{-- Background --}}
  <div class="card">
    <div class="card-header"><span class="card-title"><i class="fas fa-image" style="color:#a855f7;margin-right:.4rem;"></i>Background</span></div>

    <div style="display:flex;gap:.4rem;margin-bottom:1rem;">
      <button type="button" class="tab-btn active" id="tabBtnColor"  onclick="switchTab('color')">🎨 Warna</button>
      <button type="button" class="tab-btn"        id="tabBtnUpload" onclick="switchTab('upload')">📤 Upload</button>
      <button type="button" class="tab-btn"        id="tabBtnPreset" onclick="switchTab('preset')">🖼️ Preset</button>
    </div>

    {{-- TAB: Warna --}}
    <div id="tabPanelColor">
      <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:.45rem;margin-bottom:.9rem;">
        @foreach([
          ['Blue','#eff6ff','#dbeafe','#3b82f6'],
          ['Purple','#faf5ff','#ede9fe','#7c3aed'],
          ['Green','#f0fdf4','#dcfce7','#16a34a'],
          ['Pink','#fff1f2','#ffe4e6','#e11d48'],
          ['Teal','#f0fdfa','#ccfbf1','#0d9488'],
          ['Sky','#f0f9ff','#e0f2fe','#0284c7'],
          ['Sand','#fffbeb','#fef3c7','#d97706'],
          ['Dark','#1e293b','#0f172a','#60a5fa'],
        ] as $t)
        <button type="button"
          onclick="applyColors('{{ $t[1] }}','{{ $t[2] }}','{{ $t[3] }}')"
          style="background:linear-gradient(135deg,{{ $t[1] }},{{ $t[2] }});border:2px solid transparent;border-radius:9px;cursor:pointer;aspect-ratio:1;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:.2rem;transition:border-color .15s;padding:.3rem;"
          onmouseover="this.style.borderColor='#3b82f6'" onmouseout="this.style.borderColor='transparent'" title="{{ $t[0] }}">
          <div style="width:15px;height:15px;border-radius:50%;background:{{ $t[3] }};border:2px solid rgba(255,255,255,.9);box-shadow:0 1px 4px rgba(0,0,0,.2);"></div>
          <span style="font-size:.52rem;font-weight:700;color:{{ $t[0]==='Dark'?'#e2e8f0':'#374151' }};">{{ $t[0] }}</span>
        </button>
        @endforeach
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:.6rem;">
        <div><label class="form-label" style="font-size:.75rem;">BG Warna 1</label>
          <input type="color" name="bg_color_1" id="fBg1" class="form-input" value="{{ $bg1 }}" style="height:40px;padding:.25rem .4rem;cursor:pointer;" oninput="onColorInput()"></div>
        <div><label class="form-label" style="font-size:.75rem;">BG Warna 2</label>
          <input type="color" name="bg_color_2" id="fBg2" class="form-input" value="{{ $bg2 }}" style="height:40px;padding:.25rem .4rem;cursor:pointer;" oninput="onColorInput()"></div>
        <div><label class="form-label" style="font-size:.75rem;">Aksen</label>
          <input type="color" name="accent_color" id="fAccent" class="form-input" value="{{ $accent }}" style="height:40px;padding:.25rem .4rem;cursor:pointer;"></div>
      </div>
    </div>

    {{-- TAB: Upload --}}
    <div id="tabPanelUpload" style="display:none;">
      <div onclick="document.getElementById('bgImgInput').click()"
          style="border:2px dashed #bfdbfe;border-radius:12px;padding:1.6rem;text-align:center;cursor:pointer;background:#f8faff;transition:all .18s;"
          onmouseover="this.style.borderColor='#3b82f6';this.style.background='#eff6ff'"
          onmouseout="this.style.borderColor='#bfdbfe';this.style.background='#f8faff'">
        <i class="fas fa-cloud-upload-alt" style="font-size:1.7rem;color:#93c5fd;margin-bottom:.4rem;display:block;"></i>
        <div style="font-size:.85rem;color:#64748b;">Klik untuk upload gambar</div>
        <div style="font-size:.72rem;color:#94a3b8;margin-top:.2rem;">JPG, PNG, WebP · Maks 5MB</div>
      </div>
      <input type="file" name="bg_image" id="bgImgInput" accept="image/*" style="display:none;" onchange="onBgImgPick(this)">
      @if($hasBgImg)
      <div style="margin-top:.65rem;display:flex;align-items:center;gap:.65rem;background:#f8faff;border:1px solid #e0efff;border-radius:8px;padding:.5rem .75rem;">
        <img src="{{ asset('storage/backgrounds/'.$page->bg_image) }}" style="width:52px;height:36px;object-fit:cover;border-radius:6px;">
        <span style="font-size:.82rem;color:#374151;flex:1;">Background aktif</span>
        <button type="button" onclick="clearBgImg()" class="btn btn-danger btn-sm btn-icon"><i class="fas fa-times"></i></button>
      </div>
      @endif
      <input type="hidden" name="remove_bg_image" id="fRemoveBg" value="0">
    </div>

    {{-- TAB: Preset --}}
    <div id="tabPanelPreset" style="display:none;">
      <label class="form-label">Pilih Gradient Preset</label>
      <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:.6rem;">
        @foreach([
          ['Indigo Wave','135deg','#667eea','#764ba2'],
          ['Sunset Glow','135deg','#f093fb','#f5576c'],
          ['Ocean Blue','135deg','#4facfe','#00f2fe'],
          ['Forest','135deg','#43e97b','#38f9d7'],
          ['Peach','135deg','#fccb90','#d57eeb'],
          ['Night Sky','135deg','#0c0c0c','#2d1b69'],
          ['Warm Coral','135deg','#ff9a9e','#fecfef'],
          ['Aurora','135deg','#a18cd1','#fbc2eb'],
          ['Gold Rush','135deg','#f6d365','#fda085'],
        ] as $p)
        <button type="button" class="preset-swatch"
          style="background:linear-gradient({{ $p[1] }},{{ $p[2] }},{{ $p[3] }});"
          onclick="applyGradientPreset('{{ $p[2] }}','{{ $p[3] }}')">
          <span>{{ $p[0] }}</span>
        </button>
        @endforeach
      </div>
    </div>
  </div>

  {{-- Card Style --}}
  <div class="card">
    <div class="card-header"><span class="card-title"><i class="fas fa-border-all" style="color:#64748b;margin-right:.4rem;"></i>Gaya Kartu Link</span></div>
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:.75rem;">
      @foreach(['rounded'=>['Bulat','border-radius:14px'], 'pill'=>['Pill','border-radius:50px'], 'square'=>['Kotak','border-radius:4px']] as $cv=>$ci)
      <div class="card-sel-btn {{ $cardSt===$cv ? 'active' : '' }}" id="csbtn_{{ $cv }}" onclick="pickCardStyle('{{ $cv }}')">
        <div style="height:26px;background:linear-gradient(135deg,#3b82f6,#2563eb);{{ $ci[1] }};display:flex;align-items:center;justify-content:center;margin-bottom:.35rem;">
          <span style="color:#fff;font-size:.58rem;font-weight:700;">LINK</span>
        </div>
        <span style="font-size:.75rem;font-weight:600;color:{{ $cardSt===$cv ? '#2563eb' : '#374151' }};">{{ $ci[0] }}</span>
      </div>
      @endforeach
    </div>
    <input type="hidden" name="card_style" id="fCardStyle" value="{{ $cardSt }}">
  </div>

  {{-- Toggles --}}
  <div class="card">
    <div class="card-header"><span class="card-title"><i class="fas fa-toggle-on" style="color:#3b82f6;margin-right:.4rem;"></i>Pengaturan Halaman</span></div>
    <div style="display:flex;flex-direction:column;gap:.65rem;">

      @foreach([
        ['togglePublish',  'is_published',     $pub,    'Publikasikan Halaman',  'Halaman bisa diakses publik'],
        ['toggleBranding', 'show_branding',     $brand,  'Branding LinkGue',      'Tampilkan "Dibuat dengan LinkGue"'],
        ['toggleSocial',   'show_social_icons', $social, 'Ikon Sosial Media',     'Tampilkan ikon sosial di profil'],
      ] as [$tid, $tname, $tval, $tlabel, $tdesc])
      <div style="display:flex;align-items:center;justify-content:space-between;padding:.6rem .85rem;background:#f8faff;border-radius:10px;border:1px solid #e0efff;">
        <div>
          <div style="font-size:.88rem;font-weight:600;color:#1e293b;">{{ $tlabel }}</div>
          <div style="font-size:.73rem;color:#64748b;" id="{{ $tid }}Desc">{{ $tdesc }}</div>
        </div>
        <label class="toggle-switch">
          <input type="checkbox" name="{{ $tname }}" id="{{ $tid }}" {{ $tval ? 'checked' : '' }} onchange="onToggle('{{ $tid }}')">
          <div class="toggle-track"></div>
        </label>
      </div>
      @endforeach

    </div>
  </div>

  <div style="display:flex;justify-content:flex-end;gap:.75rem;">
    <a href="{{ route('client.pages.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
    <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-save"></i> Simpan Tampilan</button>
  </div>

</div>{{-- end left panel --}}

{{-- ===== RIGHT: LIVE PREVIEW ===== --}}
<div style="position:sticky;top:80px;">
  <div class="card">
    <div class="card-header">
      <span class="card-title"><i class="fas fa-mobile-alt" style="color:#3b82f6;margin-right:.4rem;"></i>Preview Live</span>
      @if(auth()->user()->username)
      <a href="{{ url('/'.auth()->user()->username) }}" target="_blank" class="btn btn-secondary btn-sm"><i class="fas fa-external-link-alt"></i></a>
      @endif
    </div>

    <div style="border:2px solid #e0efff;border-radius:18px;overflow:hidden;max-width:270px;margin:0 auto;box-shadow:0 8px 28px rgba(59,130,246,.12);">
      {{-- phone chrome --}}
      <div style="height:20px;background:#f0f7ff;display:flex;align-items:center;justify-content:center;gap:3px;">
        <div style="width:5px;height:5px;border-radius:50%;background:#bfdbfe;"></div>
        <div style="width:36px;height:5px;border-radius:3px;background:#e0efff;"></div>
        <div style="width:5px;height:5px;border-radius:50%;background:#bfdbfe;"></div>
      </div>

      {{-- preview body - use CSS vars instead of inline bg for easy JS update --}}
      <div id="prevBody" style="padding:1.2rem .8rem .9rem;background-image:none;background-size:cover;background-position:center;">
        {{-- This bg is set entirely by JS on load --}}
        <div style="text-align:center;margin-bottom:.8rem;">
          <div id="prevAvatarWrap" style="width:56px;height:56px;border-radius:50%;background:#fff;margin:0 auto .55rem;border:3px solid rgba(255,255,255,.8);overflow:hidden;display:flex;align-items:center;justify-content:center;box-shadow:0 3px 10px rgba(0,0,0,.1);">
            @if(auth()->user()->avatar)
              <img src="{{ asset('storage/avatars/'.auth()->user()->avatar) }}" style="width:100%;height:100%;object-fit:cover;">
            @else
              <span id="prevAvatarInitial" style="font-size:1.3rem;font-weight:800;color:#3b82f6;">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span>
            @endif
          </div>
          <div id="prevName" style="font-weight:800;font-size:.88rem;color:#1e293b;">{{ $page->title ?? auth()->user()->name }}</div>
          <div id="prevUsername" style="font-size:.7rem;color:#64748b;margin-top:.1rem;">&#64;{{ auth()->user()->username }}</div>
          <div id="prevBio" style="font-size:.68rem;color:#475569;margin-top:.3rem;line-height:1.4;max-width:200px;margin-left:auto;margin-right:auto;">{{ Str::limit($page->bio ?? '',80) }}</div>
          <div id="prevSocialRow" style="{{ $social ? '' : 'display:none;' }}margin-top:.5rem;display:{{ $social ? 'flex' : 'none' }};justify-content:center;gap:.4rem;">
            <div style="width:24px;height:24px;border-radius:50%;background:rgba(255,255,255,.8);display:flex;align-items:center;justify-content:center;font-size:.6rem;color:#64748b;"><i class="fab fa-instagram"></i></div>
            <div style="width:24px;height:24px;border-radius:50%;background:rgba(255,255,255,.8);display:flex;align-items:center;justify-content:center;font-size:.6rem;color:#64748b;"><i class="fab fa-youtube"></i></div>
            <div style="width:24px;height:24px;border-radius:50%;background:rgba(255,255,255,.8);display:flex;align-items:center;justify-content:center;font-size:.6rem;color:#64748b;"><i class="fab fa-twitter"></i></div>
          </div>
        </div>

        <div id="prevLinks">
          @forelse($links->where('is_active',true)->take(4) as $link)
          <div class="prev-link" id="pl_{{ $link->id }}" style="border-radius:{{ $cardBorderRadius }};">
            <div style="width:26px;height:26px;border-radius:7px;background:{{ $link->icon_bg ?? '#eff6ff' }};display:flex;align-items:center;justify-content:center;font-size:.78rem;flex-shrink:0;overflow:hidden;">
              @if($link->link_image)<img src="{{ asset('storage/link-images/'.$link->link_image) }}" style="width:100%;height:100%;object-fit:cover;border-radius:6px;">
              @else<i class="{{ $link->icon ?? 'fas fa-link' }}" style="color:{{ $link->icon_color ?? '#3b82f6' }};"></i>@endif
            </div>
            <span style="font-size:.73rem;font-weight:600;color:#1e293b;">{{ $link->title }}</span>
          </div>
          @empty
          <div class="prev-link" style="border-radius:10px;justify-content:center;">
            <span style="font-size:.7rem;color:#94a3b8;">Link kamu muncul di sini</span>
          </div>
          @endforelse
        </div>

        <div id="prevBranding" style="text-align:center;font-size:.6rem;color:#94a3b8;margin-top:.5rem;{{ $brand ? '' : 'display:none;' }}">⚡ Dibuat dengan LinkGue</div>
        <div id="prevUnpublished" style="text-align:center;font-size:.62rem;background:rgba(239,68,68,.15);color:#991b1b;border-radius:5px;padding:.2rem .5rem;margin-top:.4rem;{{ $pub ? 'display:none;' : '' }}">⚠️ Belum dipublikasikan</div>
      </div>
    </div>
  </div>
</div>

</div>{{-- end grid --}}
</form>

@push('scripts')
<script>
// =============================================
// CONSTANTS & STATE
// =============================================
const APP_URL = '{{ $appUrl }}';
const CARD_RADII = { rounded:'10px', pill:'50px', square:'4px' };
let _bg1 = '{{ $bg1 }}';
let _bg2 = '{{ $bg2 }}';
let _hasBgImg = {{ $hasBgImg ? 'true' : 'false' }};

// =============================================
// INIT: Apply background on page load
// =============================================
function initPreview() {
  if (_hasBgImg) {
    // bg image already set via server-rendered style attr on prevBody (no, we don't)
    // Actually we do it in PHP: the prevBody has no bg style set, so let's set it
    @if($hasBgImg)
    setBgImage('{{ asset('storage/backgrounds/'.$page->bg_image) }}');
    @else
    setGradient(_bg1, _bg2);
    @endif
  } else {
    setGradient(_bg1, _bg2);
  }
  previewUpdate();
  syncToggles();
}

// =============================================
// BG HELPERS - use longhand props consistently
// =============================================
function setGradient(c1, c2) {
  const el = document.getElementById('prevBody');
  el.style.backgroundImage = `linear-gradient(135deg, ${c1}, ${c2})`;
  el.style.backgroundSize  = '';
  el.style.backgroundPosition = '';
}

function setBgImage(url) {
  const el = document.getElementById('prevBody');
  el.style.backgroundImage    = `url(${url})`;
  el.style.backgroundSize     = 'cover';
  el.style.backgroundPosition = 'center';
}

// =============================================
// TAB SWITCHER
// =============================================
function switchTab(tab) {
  ['color','upload','preset'].forEach(t => {
    document.getElementById('tabPanel' + t.charAt(0).toUpperCase() + t.slice(1)).style.display = (t === tab) ? 'block' : 'none';
    const btn = document.getElementById('tabBtn' + t.charAt(0).toUpperCase() + t.slice(1));
    btn.classList.toggle('active', t === tab);
  });
}

// =============================================
// COLOR / THEME
// =============================================
function onColorInput() {
  _bg1 = document.getElementById('fBg1').value;
  _bg2 = document.getElementById('fBg2').value;
  _hasBgImg = false;
  document.getElementById('fRemoveBg').value = '1';
  setGradient(_bg1, _bg2);
}

function applyColors(c1, c2, accent) {
  document.getElementById('fBg1').value    = c1;
  document.getElementById('fBg2').value    = c2;
  document.getElementById('fAccent').value = accent;
  _bg1 = c1; _bg2 = c2;
  _hasBgImg = false;
  document.getElementById('fRemoveBg').value = '1';
  setGradient(c1, c2);
}

function applyGradientPreset(c1, c2) {
  // Update the actual form inputs so they get submitted
  document.getElementById('fBg1').value = c1;
  document.getElementById('fBg2').value = c2;
  _bg1 = c1;
  _bg2 = c2;
  _hasBgImg = false;
  document.getElementById('fRemoveBg').value = '1';
  // Update preview
  setGradient(c1, c2);
}

// =============================================
// BG IMAGE UPLOAD
// =============================================
function onBgImgPick(input) {
  if (!input.files || !input.files[0]) return;
  const reader = new FileReader();
  reader.onload = e => setBgImage(e.target.result);
  reader.readAsDataURL(input.files[0]);
  document.getElementById('fRemoveBg').value = '0';
  _hasBgImg = true;
}

function clearBgImg() {
  document.getElementById('fRemoveBg').value = '1';
  document.getElementById('bgImgInput').value = '';
  _hasBgImg = false;
  setGradient(_bg1, _bg2);
}

// =============================================
// AVATAR
// =============================================
function onAvatarPick(input) {
  if (!input.files || !input.files[0]) return;
  const r = new FileReader();
  r.onload = e => {
    document.getElementById('avatarDisplay').innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;">`;
    document.getElementById('prevAvatarWrap').innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;">`;
  };
  r.readAsDataURL(input.files[0]);
}

// =============================================
// CARD STYLE
// =============================================
function pickCardStyle(style) {
  document.getElementById('fCardStyle').value = style;
  ['rounded','pill','square'].forEach(s => {
    const btn = document.getElementById('csbtn_'+s);
    btn.classList.toggle('active', s === style);
    btn.querySelector('span').style.color = (s === style) ? '#2563eb' : '#374151';
  });
  // Update preview cards
  document.querySelectorAll('#prevLinks .prev-link').forEach(el => {
    el.style.borderRadius = CARD_RADII[style] || '10px';
  });
}

// =============================================
// TOGGLES
// =============================================
function onToggle(id) {
  syncToggles();
}

function syncToggles() {
  const pub    = document.getElementById('togglePublish').checked;
  const brand  = document.getElementById('toggleBranding').checked;
  const social = document.getElementById('toggleSocial').checked;

  // Publish warning
  document.getElementById('prevUnpublished').style.display = pub ? 'none' : 'block';
  document.getElementById('togglePublishDesc').textContent  = pub
    ? 'Halaman bisa diakses publik'
    : 'Halaman disembunyikan dari publik';

  // Branding
  document.getElementById('prevBranding').style.display = brand ? 'block' : 'none';

  // Social icons row in preview
  const sr = document.getElementById('prevSocialRow');
  sr.style.display = social ? 'flex' : 'none';
}

// =============================================
// LIVE TEXT UPDATE
// =============================================
function previewUpdate() {
  const title    = document.getElementById('fTitle').value    || '{{ addslashes(auth()->user()->name) }}';
  const username = document.getElementById('fUsername').value || '{{ auth()->user()->username }}';
  const bio      = document.getElementById('fBio').value      || '';

  document.getElementById('prevName').textContent     = title;
  document.getElementById('prevUsername').textContent = '@' + username;
  document.getElementById('prevBio').textContent      = bio.length > 80 ? bio.substring(0,80)+'...' : bio;
  document.getElementById('urlDisplay').textContent   = APP_URL + '/' + username;
}

// =============================================
// RUN
// =============================================
document.addEventListener('DOMContentLoaded', initPreview);
</script>
@endpush
@endsection
