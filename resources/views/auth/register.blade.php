@extends('layouts.app')
@section('title', 'Daftar Akun')
@section('content')
<div style="min-height:100vh;background:linear-gradient(135deg,#f0f7ff 0%,#e0efff 50%,#f8faff 100%);display:flex;flex-direction:column;">
    <nav style="background:rgba(255,255,255,.9);backdrop-filter:blur(10px);border-bottom:1px solid #e0efff;padding:0 1.5rem;height:56px;display:flex;align-items:center;justify-content:space-between;">
        <a href="{{ route('home') }}" style="display:flex;align-items:center;gap:.6rem;text-decoration:none;">
            <div style="width:32px;height:32px;background:linear-gradient(135deg,#3b82f6,#60a5fa);border-radius:9px;display:flex;align-items:center;justify-content:center;"><i class="fas fa-link" style="color:#fff;font-size:.85rem;"></i></div>
            <span style="font-family:'Sora',sans-serif;font-size:1.25rem;font-weight:700;color:#2563eb;">Link<span style="color:#93c5fd;">Gue</span></span>
        </a>
        <a href="{{ route('login') }}" class="btn btn-outline btn-sm" style="border:1.5px solid #bfdbfe;color:#2563eb;">Sudah punya akun? Masuk</a>
    </nav>

    <div style="flex:1;display:flex;align-items:center;justify-content:center;padding:2rem 1.5rem;">
        <div style="width:100%;max-width:460px;">
            <div style="text-align:center;margin-bottom:1.75rem;">
                <h1 style="font-family:'Sora',sans-serif;font-size:1.6rem;font-weight:800;color:#0f172a;margin-bottom:.35rem;">Buat Akun Gratis</h1>
                <p style="color:#64748b;font-size:.9rem;">Mulai buat halaman link personalmu sekarang!</p>
            </div>

            <div class="card" style="padding:2rem;">
                @if($errors->any())
                <div class="alert alert-danger" style="display:flex;align-items:flex-start;gap:.6rem;line-height:1.55;"><i class="fas fa-circle-exclamation" style="flex-shrink:0;margin-top:.1rem;"></i><span>{{ $errors->first() }}</span></div>
                @endif

                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:.75rem;">
                        <div class="form-group">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" class="form-input {{ $errors->has('name') ? 'error' : '' }}" placeholder="Nama kamu" value="{{ old('name') }}" required>
                            @error('name')<div class="form-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Username</label>
                            <div style="position:relative;">
                                <span style="position:absolute;left:.85rem;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:.88rem;">@</span>
                                <input type="text" name="username" class="form-input {{ $errors->has('username') ? 'error' : '' }}" placeholder="username" value="{{ old('username') }}" required style="padding-left:1.75rem;">
                            </div>
                            @error('username')<div class="form-error">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-input {{ $errors->has('email') ? 'error' : '' }}" placeholder="email@kamu.com" value="{{ old('email') }}" required>
                        @error('email')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-input {{ $errors->has('password') ? 'error' : '' }}" placeholder="Min. 8 karakter" required>
                        @error('password')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-input" placeholder="Ulangi password" required>
                    </div>
                    <div class="form-group">
                        <label class="form-checkbox">
                            <input type="checkbox" name="terms" {{ old('terms') ? 'checked' : '' }} required>
                            <span>Saya setuju dengan <a href="#" style="color:#3b82f6;">Syarat & Ketentuan</a></span>
                        </label>
                        @error('terms')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg" style="width:100%;"><i class="fas fa-user-plus"></i> Daftar Sekarang</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
