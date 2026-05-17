@extends('layouts.app')
@section('title', 'Reset Password')
@section('content')
<div style="min-height:100vh;background:linear-gradient(135deg,#f0f7ff 0%,#e0efff 50%,#f8faff 100%);display:flex;align-items:center;justify-content:center;padding:1.5rem;">
    <div style="width:100%;max-width:420px;">
        <div style="text-align:center;margin-bottom:2rem;">
            <a href="{{ route('home') }}" style="display:inline-flex;align-items:center;gap:.7rem;text-decoration:none;margin-bottom:.5rem;">
                <div style="width:44px;height:44px;background:linear-gradient(135deg,#3b82f6,#60a5fa);border-radius:12px;display:flex;align-items:center;justify-content:center;"><i class="fas fa-link" style="color:#fff;font-size:1.2rem;"></i></div>
                <span style="font-family:'Sora',sans-serif;font-size:1.8rem;font-weight:700;color:#2563eb;">Link<span style="color:#93c5fd;">Gue</span></span>
            </a>
            <p style="color:#64748b;font-size:.9rem;">Buat password baru</p>
        </div>
        <div class="card" style="padding:2rem;">
            @if($errors->any())
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-input" value="{{ $email }}" disabled style="background:#f8faff;color:#64748b;">
                </div>
                <div class="form-group">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-input {{ $errors->has('password') ? 'error' : '' }}" placeholder="Min. 8 karakter" required>
                    @error('password')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-input" placeholder="Ulangi password baru" required>
                </div>
                <button type="submit" class="btn btn-primary btn-lg" style="width:100%;"><i class="fas fa-key"></i> Reset Password</button>
            </form>
        </div>
    </div>
</div>
@endsection
