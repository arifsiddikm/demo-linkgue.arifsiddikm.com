<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $user->name }} | LinkGue</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Sora:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        *{box-sizing:border-box;margin:0;padding:0;}
        body{font-family:'Plus Jakarta Sans',sans-serif;min-height:100vh;background:linear-gradient(135deg,#f0f7ff,#e0efff,#f5f3ff);display:flex;align-items:center;justify-content:center;padding:2rem;}
        .wrap{text-align:center;max-width:380px;}
        .avatar{width:90px;height:90px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#8b5cf6);margin:0 auto 1.25rem;display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:800;color:#fff;border:4px solid #fff;box-shadow:0 8px 24px rgba(59,130,246,.25);}
        h1{font-family:'Sora',sans-serif;font-size:1.4rem;font-weight:800;color:#1e293b;margin-bottom:.4rem;}
        .handle{font-size:.88rem;color:#64748b;margin-bottom:1.5rem;}
        .box{background:#fff;border:1.5px solid #e0efff;border-radius:16px;padding:1.75rem;margin-bottom:1.25rem;box-shadow:0 4px 16px rgba(59,130,246,.08);}
        .box-icon{font-size:2rem;margin-bottom:.75rem;}
        .box h2{font-family:'Sora',sans-serif;font-size:1rem;font-weight:700;color:#1e293b;margin-bottom:.4rem;}
        .box p{font-size:.88rem;color:#64748b;line-height:1.6;}
        .branding{font-size:.78rem;color:#94a3b8;}
        .branding a{color:#3b82f6;text-decoration:none;font-weight:600;}
    </style>
</head>
<body>
<div class="wrap">
    <div class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
    <h1>{{ $user->name }}</h1>
    <div class="handle">&#64;{{ $user->username }}</div>
    <div class="box">
        <div class="box-icon">🚧</div>
        <h2>Halaman Sedang Disiapkan</h2>
        <p>{{ $user->name }} sedang menyiapkan halaman link mereka. Silakan kembali lagi nanti!</p>
    </div>
    <div class="branding">
        Buat halamanmu sendiri di <a href="{{ url('/') }}">LinkGue</a> &mdash; Gratis!
    </div>
</div>
</body>
</html>
