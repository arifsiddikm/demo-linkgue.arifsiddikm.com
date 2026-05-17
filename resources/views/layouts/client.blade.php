@extends('layouts.app')
@section('content')
<div style="display:flex;">
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <img src="{{ asset('images/favicon.svg') }}" alt="LinkGue" style="width:34px;height:34px;">
            <span class="sidebar-logo-text">Link<span style="color:#93c5fd;">Gue</span></span>
        </div>

        <nav class="sidebar-nav">
            <span class="sidebar-section-label">Halaman Saya</span>
            <a href="{{ route('client.dashboard') }}" class="sidebar-link {{ request()->routeIs('client.dashboard') ? 'active' : '' }}">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <a href="{{ route('client.pages.index') }}" class="sidebar-link {{ request()->routeIs('client.pages.*') ? 'active' : '' }}">
                <i class="fas fa-link"></i> Kelola Link
            </a>
            <a href="{{ route('client.appearance') }}" class="sidebar-link {{ request()->routeIs('client.appearance') ? 'active' : '' }}">
                <i class="fas fa-palette"></i> Tampilan
            </a>
            <a href="{{ route('client.analytics') }}" class="sidebar-link {{ request()->routeIs('client.analytics') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i> Analitik
            </a>

            <span class="sidebar-section-label">Akun</span>
            <a href="{{ route('client.profile') }}" class="sidebar-link {{ request()->routeIs('client.profile') ? 'active' : '' }}">
                <i class="fas fa-user-circle"></i> Profil
            </a>
            <a href="{{ route('client.settings') }}" class="sidebar-link {{ request()->routeIs('client.settings') ? 'active' : '' }}">
                <i class="fas fa-cog"></i> Pengaturan
            </a>
        </nav>

        <div class="sidebar-footer">
            {{-- User info --}}
            <div class="sidebar-user" style="margin-bottom:.6rem;">
                <div class="sidebar-user-avatar">
                    @if(auth()->user()->avatar)
                        <img src="{{ asset('storage/avatars/'.auth()->user()->avatar) }}" alt="Avatar">
                    @else
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    @endif
                </div>
                <div style="flex:1;min-width:0;">
                    <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                    <div class="sidebar-user-role">{{ auth()->user()->username ? '@'.auth()->user()->username : 'Belum set username' }}</div>
                </div>
            </div>

            {{-- View public page button --}}
            @if(auth()->user()->username)
            <a href="{{ url('/'.auth()->user()->username) }}" target="_blank" class="btn btn-secondary btn-sm" style="width:100%;margin-bottom:.5rem;">
                <i class="fas fa-external-link-alt"></i> Lihat Halamanku
            </a>
            @endif

            <form action="{{ route('logout') }}" method="POST" id="logoutFormClient">
                @csrf
                <button type="button" onclick="confirmLogout('logoutFormClient')" class="btn btn-outline btn-sm" style="width:100%;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="main-content" style="flex:1;">
        <header class="topbar">
            <div style="display:flex;align-items:center;gap:1rem;">
                <button onclick="toggleSidebar()" class="btn btn-outline btn-icon" id="menuToggle" style="display:none;">
                    <i class="fas fa-bars"></i>
                </button>
                <div>
                    <div style="font-family:'Sora',sans-serif;font-size:1.05rem;font-weight:700;color:#1e293b;">@yield('page_title','Dashboard')</div>
                    <div style="font-size:.75rem;color:#94a3b8;">@yield('page_subtitle','')</div>
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:.75rem;">
                @if(auth()->user()->username)
                <a href="{{ url('/'.auth()->user()->username) }}" target="_blank" class="btn btn-secondary btn-sm">
                    <i class="fas fa-external-link-alt"></i> Lihat Halaman
                </a>
                @endif
            </div>
        </header>

        <main class="page-content fade-in">
            @yield('client_content')
        </main>
    </div>
</div>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('open');
}
function confirmLogout(formId) {
    Swal.fire({
        title: 'Konfirmasi Logout',
        text: 'Apakah kamu yakin ingin keluar?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Logout',
        cancelButtonText: 'Batal'
    }).then(r => { if (r.isConfirmed) document.getElementById(formId).submit(); });
}
if (window.innerWidth <= 768) document.getElementById('menuToggle').style.display = 'flex';
window.addEventListener('resize', () => {
    document.getElementById('menuToggle').style.display = window.innerWidth <= 768 ? 'flex' : 'none';
});
</script>
@stack('scripts')
@endsection
