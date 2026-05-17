@extends('layouts.app')
@section('title', 'Verifikasi Email')
@section('content')
<div style="min-height:100vh;background:linear-gradient(135deg,#f0f7ff,#e0efff,#f8faff);display:flex;flex-direction:column;">
    <nav style="background:rgba(255,255,255,.9);backdrop-filter:blur(10px);border-bottom:1px solid #e0efff;padding:0 1.5rem;height:56px;display:flex;align-items:center;">
        <a href="{{ route('home') }}" style="display:flex;align-items:center;gap:.6rem;text-decoration:none;">
            <div style="width:32px;height:32px;background:linear-gradient(135deg,#3b82f6,#60a5fa);border-radius:9px;display:flex;align-items:center;justify-content:center;"><i class="fas fa-link" style="color:#fff;font-size:.85rem;"></i></div>
            <span style="font-family:'Sora',sans-serif;font-size:1.25rem;font-weight:700;color:#2563eb;">Link<span style="color:#93c5fd;">Gue</span></span>
        </a>
    </nav>
    <div style="flex:1;display:flex;align-items:center;justify-content:center;padding:2rem 1.5rem;">
        <div style="width:100%;max-width:440px;text-align:center;">
            <div style="font-size:4rem;margin-bottom:1rem;">📧</div>
            <h1 style="font-family:'Sora',sans-serif;font-size:1.5rem;font-weight:800;color:#0f172a;margin-bottom:.5rem;">Cek Email Kamu</h1>
            <p style="color:#64748b;font-size:.95rem;margin-bottom:1.75rem;line-height:1.65;">
                Kami sudah mengirim link verifikasi ke email kamu.<br>Klik link tersebut untuk mengaktifkan akun.
            </p>
            <div class="card" style="padding:1.75rem;text-align:left;">
                @if(session('success'))
                <div class="alert alert-success" style="margin-bottom:1rem;"><i class="fas fa-check-circle"></i> {!! session('success') !!}</div>
                @endif
                @if(session('error'))
                <div class="alert alert-danger" style="margin-bottom:1rem;"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
                @endif

                <div style="font-size:.85rem;color:#374151;margin-bottom:1.25rem;">
                    <strong>Tidak menerima email?</strong> Cek folder spam, atau kirim ulang di bawah.
                </div>

                <form method="POST" action="{{ route('verification.resend') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Email Kamu</label>
                        <input type="email" name="email" class="form-input" placeholder="email@kamu.com" required>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;">
                        <i class="fas fa-paper-plane"></i> Kirim Ulang Email Verifikasi
                    </button>
                </form>
                <div style="text-align:center;margin-top:1rem;font-size:.85rem;">
                    <a href="{{ route('login') }}" style="color:#3b82f6;font-weight:600;"><i class="fas fa-arrow-left" style="font-size:.8rem;"></i> Kembali ke Login</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
