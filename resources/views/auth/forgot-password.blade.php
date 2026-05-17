@extends('layouts.app')
@section('title', 'Lupa Password')
@section('content')
<div style="min-height:100vh;background:linear-gradient(135deg,#f0f7ff 0%,#e0efff 50%,#f8faff 100%);display:flex;flex-direction:column;">
    <nav style="background:rgba(255,255,255,.9);backdrop-filter:blur(10px);border-bottom:1px solid #e0efff;padding:0 1.5rem;height:56px;display:flex;align-items:center;justify-content:space-between;">
        <a href="{{ route('home') }}" style="display:flex;align-items:center;gap:.6rem;text-decoration:none;">
            <div style="width:32px;height:32px;background:linear-gradient(135deg,#3b82f6,#60a5fa);border-radius:9px;display:flex;align-items:center;justify-content:center;"><i class="fas fa-link" style="color:#fff;font-size:.85rem;"></i></div>
            <span style="font-family:'Sora',sans-serif;font-size:1.25rem;font-weight:700;color:#2563eb;">Link<span style="color:#93c5fd;">Gue</span></span>
        </a>
    </nav>

    <div style="flex:1;display:flex;align-items:center;justify-content:center;padding:2rem 1.5rem;">
        <div style="width:100%;max-width:440px;">
            <div style="text-align:center;margin-bottom:1.75rem;">
                <h1 style="font-family:'Sora',sans-serif;font-size:1.5rem;font-weight:800;color:#0f172a;margin-bottom:.35rem;">Lupa Password?</h1>
                <p style="color:#64748b;font-size:.9rem;">Masukkan email dan kami kirimkan link reset</p>
            </div>

            <div class="card" style="padding:2rem;">
                @if(session('success'))
                <div class="alert alert-success" style="margin-bottom:1rem;">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger" style="margin-bottom:1rem;">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                </div>
                @endif

                @if(session('reset_link'))
                <div style="background:#eff6ff;border:1.5px solid #bfdbfe;border-radius:12px;padding:1rem 1.1rem;margin-bottom:1.25rem;">
                    <div style="font-size:.82rem;font-weight:700;color:#1d4ed8;margin-bottom:.5rem;">🔗 Link Reset Password (Dev Mode):</div>
                    <a href="{{ session('reset_link') }}" style="font-size:.78rem;color:#2563eb;word-break:break-all;line-height:1.5;display:block;margin-bottom:.65rem;">{{ session('reset_link') }}</a>
                    <a href="{{ session('reset_link') }}" class="btn btn-primary btn-sm" style="width:100%;justify-content:center;">
                        <i class="fas fa-key"></i> Buka Link Reset Password
                    </a>
                </div>
                @endif

                @if(!session('success') || session('reset_link'))
                <div class="alert alert-info" style="margin-bottom:1.25rem;font-size:.85rem;">
                    <i class="fas fa-info-circle"></i>
                    Kami akan mengirim link reset ke email kamu. Cek folder <strong>inbox dan spam</strong>.
                </div>

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Alamat Email</label>
                        <input type="email" name="email" class="form-input {{ $errors->has('email') ? 'error' : '' }}"
                               placeholder="email@kamu.com" value="{{ old('email') }}" required autofocus>
                        @error('email')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">
                        <i class="fas fa-paper-plane"></i> Kirim Link Reset
                    </button>
                </form>
                @endif

                <div style="text-align:center;margin-top:1.25rem;font-size:.88rem;color:#64748b;">
                    <a href="{{ route('login') }}" style="color:#3b82f6;font-weight:600;">
                        <i class="fas fa-arrow-left" style="font-size:.8rem;"></i> Kembali ke Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
