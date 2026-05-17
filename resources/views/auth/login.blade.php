@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div style="min-height:100vh;background:linear-gradient(135deg,#f0f7ff 0%,#e0efff 50%,#f8faff 100%);display:flex;flex-direction:column;">
    <!-- Minimal Navbar -->
    <nav style="background:rgba(255,255,255,.9);backdrop-filter:blur(10px);border-bottom:1px solid #e0efff;padding:0 1.5rem;height:56px;display:flex;align-items:center;justify-content:space-between;">
        <a href="{{ route('home') }}" style="display:flex;align-items:center;gap:.6rem;text-decoration:none;">
            <div style="width:32px;height:32px;background:linear-gradient(135deg,#3b82f6,#60a5fa);border-radius:9px;display:flex;align-items:center;justify-content:center;"><i class="fas fa-link" style="color:#fff;font-size:.85rem;"></i></div>
            <span style="font-family:'Sora',sans-serif;font-size:1.25rem;font-weight:700;color:#2563eb;">Link<span style="color:#93c5fd;">Gue</span></span>
        </a>
        <a href="{{ route('register') }}" class="btn btn-primary btn-sm"><i class="fas fa-user-plus"></i> Daftar Gratis</a>
    </nav>

    <div style="flex:1;display:flex;align-items:center;justify-content:center;padding:2rem 1.5rem;">
        <div style="width:100%;max-width:420px;">
            <div style="text-align:center;margin-bottom:1.75rem;">
                <h1 style="font-family:'Sora',sans-serif;font-size:1.6rem;font-weight:800;color:#0f172a;margin-bottom:.35rem;">Masuk ke Akunmu</h1>
                <p style="color:#64748b;font-size:.9rem;">Selamat datang kembali! 👋</p>
            </div>

            <div class="card" style="padding:2rem;">
                @if($errors->any())
                <div class="alert alert-danger" style="display:flex;align-items:flex-start;gap:.6rem;line-height:1.55;"><i class="fas fa-circle-exclamation" style="flex-shrink:0;margin-top:.1rem;"></i><span>{{ $errors->first() }}</span></div>
                @if(session('unverified_email'))
                <div style="font-size:.82rem;color:#64748b;margin-top:.4rem;margin-bottom:.5rem;">
                    <a href="{{ route('verification.notice') }}" style="color:#3b82f6;font-weight:600;"><i class="fas fa-paper-plane" style="font-size:.8rem;"></i> Kirim ulang email verifikasi</a>
                </div>
                @endif
                @endif
                @if(session('success'))
                <div class="alert alert-success" style="display:flex;align-items:flex-start;gap:.6rem;line-height:1.55;"><i class="fas fa-check-circle" style="flex-shrink:0;margin-top:.1rem;"></i><span>{{ session('success') }}</span></div>
                @endif
                @if(session('verify_link'))
                <div style="background:#eff6ff;border:1.5px solid #bfdbfe;border-radius:10px;padding:1rem;margin-bottom:1rem;">
                    <div style="font-size:.82rem;font-weight:700;color:#1d4ed8;margin-bottom:.5rem;">⚠️ Email verifikasi gagal terkirim. Gunakan link ini:</div>
                    <a href="{{ session('verify_link') }}" class="btn btn-primary btn-sm" style="width:100%;justify-content:center;margin-bottom:.4rem;">
                        <i class="fas fa-check-circle"></i> Verifikasi Email Saya
                    </a>
                    <div style="font-size:.72rem;color:#64748b;">Error: {{ session('verify_email_error') }}</div>
                </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Email atau Username</label>
                        <input type="text" name="login" class="form-input {{ $errors->has('login') ? 'error' : '' }}" placeholder="email@kamu.com atau username" value="{{ old('login', session('prefill_email', '')) }}" required {{ session('prefill_email') ? '' : 'autofocus' }} id="loginInput">
                    </div>
                    <div class="form-group">
                        <label class="form-label" style="display:flex;justify-content:space-between;">
                            <span>Password</span>
                            <a href="{{ route('password.request') }}" style="font-weight:400;color:#3b82f6;font-size:.82rem;">Lupa password?</a>
                        </label>
                        <div style="position:relative;">
                            <input type="password" name="password" id="passwordInput" class="form-input {{ $errors->has('password') ? 'error' : '' }}" placeholder="Masukkan password" required style="padding-right:2.8rem;" {{ session('prefill_email') ? 'autofocus' : '' }}>
                            <button type="button" onclick="togglePass()" style="position:absolute;right:.85rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#94a3b8;padding:0;font-size:1rem;">
                                <i class="fas fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;">
                        <label class="form-checkbox">
                            <input type="checkbox" name="remember">
                            <span>Ingat saya</span>
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg" style="width:100%;"><i class="fas fa-sign-in-alt"></i> Masuk</button>
                </form>

                <div style="text-align:center;margin-top:1.25rem;font-size:.88rem;color:#64748b;">
                    Belum punya akun? <a href="{{ route('register') }}" style="color:#3b82f6;font-weight:600;">Daftar Gratis</a>
                </div>

                @if(config('app.env') !== 'production')
                <div style="margin-top:1.5rem;padding-top:1.25rem;border-top:1px solid #e0efff;">
                    <p style="font-size:.72rem;color:#94a3b8;text-align:center;margin-bottom:.65rem;">🔧 Quick Fill (Testing)</p>
                    <div style="display:flex;gap:.5rem;">
                        <button type="button" onclick="autofillAdmin()" class="btn btn-warning btn-sm" style="flex:1;font-size:.78rem;"><i class="fas fa-shield-alt"></i> Admin</button>
                        <button type="button" onclick="autofillDemo()" class="btn btn-secondary btn-sm" style="flex:1;font-size:.78rem;"><i class="fas fa-user"></i> Demo User</button>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
<script>
function togglePass(){
    const i=document.getElementById('passwordInput'),ic=document.getElementById('eyeIcon');
    if(i.type==='password'){i.type='text';ic.className='fas fa-eye-slash';}
    else{i.type='password';ic.className='fas fa-eye';}
}
function autofillAdmin(){
    document.querySelector('input[name="login"]').value='admin@linkgue.com';
    document.getElementById('passwordInput').value='admin123456';
}
function autofillDemo(){
    document.querySelector('input[name="login"]').value='demo@linkgue.com';
    document.getElementById('passwordInput').value='demo123456';
}
</script>
@endsection
