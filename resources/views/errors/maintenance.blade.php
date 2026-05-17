<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance - LinkGue</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Sora:wght@700;800&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0;}
        body{font-family:'Plus Jakarta Sans',sans-serif;min-height:100vh;background:linear-gradient(135deg,#f0f7ff,#e0efff,#f8faff);display:flex;align-items:center;justify-content:center;padding:2rem;}
        .wrap{text-align:center;max-width:480px;}
        .icon{font-size:4rem;margin-bottom:1.25rem;}
        h1{font-family:'Sora',sans-serif;font-size:1.8rem;font-weight:800;color:#1e293b;margin-bottom:.65rem;}
        p{color:#64748b;font-size:1rem;line-height:1.65;margin-bottom:1.5rem;}
        .badge{display:inline-flex;align-items:center;gap:.4rem;background:#fef3c7;color:#92400e;border:1px solid #fde68a;border-radius:50px;padding:.4rem 1rem;font-size:.82rem;font-weight:700;margin-bottom:1.5rem;}
        .card{background:#fff;border:1.5px solid #e0efff;border-radius:16px;padding:2rem;box-shadow:0 4px 20px rgba(59,130,246,.08);}
        .logo{display:flex;align-items:center;justify-content:center;gap:.6rem;margin-bottom:2rem;}
        .logo-icon{width:42px;height:42px;background:linear-gradient(135deg,#3b82f6,#60a5fa);border-radius:11px;display:flex;align-items:center;justify-content:center;}
        .logo span{font-family:'Sora',sans-serif;font-size:1.5rem;font-weight:800;color:#2563eb;}
    </style>
</head>
<body>
<div class="wrap">
    <div class="logo">
        <div class="logo-icon">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" width="22" height="22">
                <path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71"/>
                <path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71"/>
            </svg>
        </div>
        <span>Link<span style="color:#93c5fd;">Gue</span></span>
    </div>

    <div class="card">
        <div class="icon">🔧</div>
        <div class="badge">⚠️ Sedang Maintenance</div>
        <h1>Sedang dalam Pemeliharaan</h1>
        <p>
            Maaf, LinkGue sedang dalam proses pemeliharaan dan peningkatan layanan.
            Kami akan segera kembali online. Terima kasih atas kesabaranmu!
        </p>
        <p style="font-size:.85rem;color:#94a3b8;">
            Jika kamu admin, silakan <a href="{{ route('login') }}" style="color:#3b82f6;font-weight:600;">login di sini</a> untuk mengakses panel admin.
        </p>
    </div>

    <div style="margin-top:1.25rem;font-size:.78rem;color:#94a3b8;">
        &copy; {{ date('Y') }} LinkGue
    </div>
</div>
</body>
</html>
