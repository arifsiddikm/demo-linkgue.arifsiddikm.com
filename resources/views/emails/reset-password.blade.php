<!DOCTYPE html>
<html><head><meta charset="UTF-8"><style>
body{font-family:'Plus Jakarta Sans',Arial,sans-serif;background:#f0f7ff;margin:0;padding:2rem;}
.wrap{max-width:520px;margin:0 auto;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 20px rgba(59,130,246,.1);}
.header{background:linear-gradient(135deg,#3b82f6,#2563eb);padding:2rem;text-align:center;}
.header h1{color:#fff;font-size:1.5rem;margin:0;}
.body{padding:2rem;}
.btn{display:inline-block;background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;padding:.85rem 2rem;border-radius:10px;text-decoration:none;font-weight:700;font-size:1rem;margin:1.25rem 0;}
.footer{background:#f8faff;padding:1.25rem;text-align:center;font-size:.78rem;color:#94a3b8;}
</style></head>
<body>
<div class="wrap">
    <div class="header"><h1>🔐 Reset Password LinkGue</h1></div>
    <div class="body">
        <p>Halo, <strong>{{ $user->name }}</strong>!</p>
        <p>Kamu baru saja meminta reset password untuk akun LinkGue kamu.</p>
        <p>Klik tombol di bawah untuk mereset password kamu:</p>
        <div style="text-align:center;">
            <a href="{{ $resetUrl }}" class="btn">Reset Password Saya</a>
        </div>
        <p style="font-size:.85rem;color:#64748b;">Link ini akan kadaluarsa dalam <strong>60 menit</strong>.</p>
        <p style="font-size:.82rem;color:#94a3b8;">Jika kamu tidak meminta reset password, abaikan email ini.</p>
        <p style="font-size:.78rem;color:#94a3b8;word-break:break-all;">Atau salin link ini: {{ $resetUrl }}</p>
    </div>
    <div class="footer">&copy; {{ date('Y') }} LinkGue &mdash; Platform Bio Link Indonesia</div>
</div>
</body></html>
