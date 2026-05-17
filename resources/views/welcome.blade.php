<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LinkGue - Satu Link untuk Semua Link Kamu</title>
    <meta name="description" content="LinkGue adalah platform bio link page maker terbaik di Indonesia. Buat halaman link personal kamu dalam menit, gratis selamanya!">
    <meta name="keywords" content="linkgue, linktree indonesia, link in bio, bio link, page maker, link page, social media link">
    <meta property="og:title" content="LinkGue - Satu Link untuk Semua Link Kamu">
    <meta property="og:description" content="Buat halaman link personal kamu dengan mudah, cepat, dan tampil keren.">
    <meta property="og:image" content="{{ asset('images/og-image.png') }}">
    <meta property="og:type" content="website">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Sora:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        *{box-sizing:border-box;margin:0;padding:0;scroll-behavior:smooth;}
        body{font-family:'Plus Jakarta Sans',sans-serif;background:#fff;color:#1e293b;}
        .font-display{font-family:'Sora',sans-serif;}

        /* NAV */
        .navbar{background:rgba(255,255,255,.96);backdrop-filter:blur(12px);border-bottom:1px solid #e0efff;position:sticky;top:0;z-index:100;transition:box-shadow .2s;}
        .navbar.scrolled{box-shadow:0 4px 20px rgba(59,130,246,.1);}
        .nav-inner{max-width:1160px;margin:0 auto;padding:0 1.5rem;height:68px;display:flex;align-items:center;justify-content:space-between;}
        .nav-logo{display:flex;align-items:center;gap:.6rem;text-decoration:none;}
        .nav-logo-icon{width:38px;height:38px;background:linear-gradient(135deg,#3b82f6,#60a5fa);border-radius:11px;display:flex;align-items:center;justify-content:center;}
        .nav-logo-text{font-family:'Sora',sans-serif;font-size:1.45rem;font-weight:800;color:#2563eb;letter-spacing:-.5px;}
        .nav-links{display:flex;align-items:center;gap:.25rem;}
        .nav-link{padding:.5rem .9rem;border-radius:8px;font-size:.9rem;font-weight:500;color:#475569;text-decoration:none;transition:all .18s;}
        .nav-link:hover{background:#eff6ff;color:#2563eb;}
        .nav-cta{display:flex;align-items:center;gap:.6rem;}

        /* BUTTONS */
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:.45rem;padding:.6rem 1.4rem;border-radius:10px;font-size:.9rem;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;cursor:pointer;border:none;transition:all .2s;text-decoration:none;line-height:1.4;white-space:nowrap;}
        .btn-primary{background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;box-shadow:0 2px 10px rgba(59,130,246,.3);}
        .btn-primary:hover{transform:translateY(-1px);box-shadow:0 6px 20px rgba(59,130,246,.4);color:#fff;}
        .btn-outline-blue{background:transparent;color:#2563eb;border:1.5px solid #bfdbfe;}
        .btn-outline-blue:hover{background:#eff6ff;border-color:#93c5fd;}
        .btn-white{background:#fff;color:#2563eb;border:1.5px solid rgba(255,255,255,.3);box-shadow:0 2px 10px rgba(0,0,0,.08);}
        .btn-white:hover{transform:translateY(-1px);box-shadow:0 6px 20px rgba(0,0,0,.12);color:#1d4ed8;}
        .btn-lg{padding:.85rem 2.2rem;font-size:1rem;border-radius:12px;}
        .btn-sm{padding:.4rem .9rem;font-size:.82rem;border-radius:8px;}

        /* HERO */
        .hero{position:relative;overflow:hidden;background:linear-gradient(160deg,#f0f7ff 0%,#e0efff 45%,#f5f3ff 100%);padding:6rem 1.5rem 5rem;}
        .hero-blob{position:absolute;border-radius:50%;filter:blur(70px);pointer-events:none;}
        .hero-inner{max-width:1160px;margin:0 auto;display:grid;grid-template-columns:1.15fr 1fr;gap:3.5rem;align-items:center;position:relative;z-index:1;}
        .hero-tag{display:inline-flex;align-items:center;gap:.5rem;background:linear-gradient(135deg,#dbeafe,#ede9fe);border:1px solid #c4b5fd;padding:.38rem 1rem;border-radius:50px;font-size:.78rem;font-weight:700;color:#5b21b6;margin-bottom:1.5rem;}
        .hero-title{font-family:'Sora',sans-serif;font-size:3.2rem;font-weight:800;color:#0f172a;line-height:1.12;margin-bottom:1.25rem;}
        .hero-title .accent{background:linear-gradient(135deg,#3b82f6,#8b5cf6);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;}
        .hero-sub{font-size:1.05rem;color:#475569;line-height:1.75;margin-bottom:2rem;max-width:480px;}
        .hero-actions{display:flex;gap:.85rem;flex-wrap:wrap;margin-bottom:2.25rem;}
        .hero-social-proof{display:flex;align-items:center;gap:.85rem;}
        .avatars-stack{display:flex;}
        .avatars-stack div{width:32px;height:32px;border-radius:50%;border:2px solid #fff;display:flex;align-items:center;justify-content:center;font-size:.72rem;font-weight:800;color:#fff;margin-left:-8px;flex-shrink:0;}
        .avatars-stack div:first-child{margin-left:0;}
        .hero-proof-text{font-size:.85rem;color:#64748b;}
        .hero-proof-text strong{color:#1e293b;}
        .stars{color:#f59e0b;font-size:.82rem;}

        /* PHONE MOCK */
        .phone-wrap{display:flex;justify-content:center;align-items:center;}
        .phone-device{background:#fff;border:2.5px solid #bfdbfe;border-radius:28px;padding:0;width:260px;box-shadow:0 24px 64px rgba(59,130,246,.18),0 0 0 8px rgba(191,219,254,.3);overflow:hidden;}
        .phone-bar{height:28px;background:#f0f7ff;display:flex;align-items:center;justify-content:center;border-bottom:1px solid #e0efff;}
        .phone-bar-dot{width:8px;height:8px;border-radius:50%;background:#bfdbfe;margin:0 2px;}
        .phone-content{padding:1.25rem .9rem 1rem;}
        .phone-profile{text-align:center;padding-bottom:.9rem;border-bottom:1px solid #e0efff;margin-bottom:.8rem;}
        .phone-avatar{width:58px;height:58px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#8b5cf6);margin:0 auto .5rem;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.3rem;font-weight:800;border:3px solid #fff;box-shadow:0 4px 12px rgba(59,130,246,.3);}
        .phone-name{font-weight:800;font-size:.88rem;color:#1e293b;margin-bottom:.15rem;}
        .phone-handle{font-size:.7rem;color:#64748b;}
        .phone-bio{font-size:.68rem;color:#475569;margin-top:.3rem;}
        .phone-link{display:flex;align-items:center;gap:.55rem;padding:.55rem .75rem;border-radius:10px;background:#f8faff;border:1.5px solid #e0efff;margin-bottom:.5rem;transition:all .2s;}
        .phone-link:hover{border-color:#93c5fd;box-shadow:0 2px 8px rgba(59,130,246,.1);}
        .phone-link-icon{width:26px;height:26px;border-radius:7px;display:flex;align-items:center;justify-content:center;font-size:.82rem;flex-shrink:0;}
        .phone-link-text{font-size:.77rem;font-weight:600;color:#1e293b;}
        .phone-branding{text-align:center;font-size:.6rem;color:#94a3b8;margin-top:.5rem;}

        /* SECTIONS */
        .section{padding:5.5rem 1.5rem;}
        .section-inner{max-width:1160px;margin:0 auto;}
        .section-tag{display:inline-flex;align-items:center;gap:.4rem;font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;margin-bottom:.85rem;}
        .section-title{font-family:'Sora',sans-serif;font-size:2.1rem;font-weight:800;color:#0f172a;line-height:1.25;margin-bottom:.85rem;}
        .section-sub{font-size:1rem;color:#64748b;max-width:520px;line-height:1.7;}
        .section-header{text-align:center;margin-bottom:3.5rem;}
        .section-header .section-sub{margin:0 auto;}

        /* STATS BAR */
        .stats-bar{background:linear-gradient(135deg,#2563eb,#1d4ed8);padding:2.5rem 1.5rem;}
        .stats-inner{max-width:900px;margin:0 auto;display:grid;grid-template-columns:repeat(4,1fr);gap:1.5rem;text-align:center;}
        .stat-item-val{font-family:'Sora',sans-serif;font-size:2.2rem;font-weight:800;color:#fff;}
        .stat-item-label{font-size:.82rem;color:#bfdbfe;margin-top:.25rem;}

        /* FEATURES */
        .feature-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem;}
        .feature-card{background:#fff;border:1.5px solid #e0efff;border-radius:16px;padding:1.75rem;transition:all .25s;}
        .feature-card:hover{border-color:#93c5fd;box-shadow:0 8px 30px rgba(59,130,246,.12);transform:translateY(-3px);}
        .feature-icon{width:52px;height:52px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;margin-bottom:1rem;}
        .feature-title{font-family:'Sora',sans-serif;font-weight:700;font-size:1rem;color:#0f172a;margin-bottom:.5rem;}
        .feature-desc{font-size:.88rem;color:#64748b;line-height:1.6;}

        /* HOW IT WORKS */
        .steps-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:2rem;position:relative;}
        .steps-grid::before{content:'';position:absolute;top:32px;left:16%;right:16%;height:2px;background:linear-gradient(90deg,#bfdbfe,#93c5fd,#bfdbfe);z-index:0;}
        .step-card{text-align:center;position:relative;z-index:1;}
        .step-num{width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;font-family:'Sora',sans-serif;font-size:1.4rem;font-weight:800;display:flex;align-items:center;justify-content:center;margin:0 auto 1.25rem;box-shadow:0 6px 20px rgba(59,130,246,.3);border:4px solid #fff;}
        .step-title{font-family:'Sora',sans-serif;font-weight:700;font-size:1rem;color:#0f172a;margin-bottom:.5rem;}
        .step-desc{font-size:.88rem;color:#64748b;line-height:1.6;max-width:220px;margin:0 auto;}

        /* VS COMPARISON */
        .vs-table{width:100%;border-collapse:separate;border-spacing:0;border-radius:16px;overflow:hidden;border:1.5px solid #e0efff;}
        .vs-table th{padding:1rem 1.25rem;font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;}
        .vs-table td{padding:.9rem 1.25rem;font-size:.88rem;border-top:1px solid #f0f4ff;}
        .vs-table .col-us{background:linear-gradient(135deg,#eff6ff,#f0f7ff);font-weight:600;}
        .vs-table .col-head{background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;}
        .vs-table .col-other-head{background:#f1f5f9;color:#64748b;}
        .check{color:#10b981;font-size:1rem;}
        .cross{color:#ef4444;font-size:.9rem;}
        .partial{color:#f59e0b;}

        /* TESTIMONIALS */
        .testi-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.25rem;}
        .testi-card{background:#fff;border:1.5px solid #e0efff;border-radius:16px;padding:1.5rem;transition:all .2s;}
        .testi-card:hover{border-color:#bfdbfe;box-shadow:0 6px 24px rgba(59,130,246,.1);}
        .testi-stars{color:#f59e0b;font-size:.85rem;margin-bottom:.75rem;}
        .testi-text{font-size:.9rem;color:#374151;line-height:1.65;font-style:italic;margin-bottom:1rem;}
        .testi-author{display:flex;align-items:center;gap:.7rem;}
        .testi-avatar{width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:.9rem;color:#fff;flex-shrink:0;}
        .testi-name{font-weight:700;font-size:.88rem;color:#1e293b;}
        .testi-role{font-size:.75rem;color:#64748b;}

        /* CTA SECTION */
        .cta-section{background:linear-gradient(135deg,#1d4ed8 0%,#2563eb 50%,#3b82f6 100%);padding:5rem 1.5rem;position:relative;overflow:hidden;}
        .cta-blob{position:absolute;border-radius:50%;filter:blur(60px);opacity:.25;pointer-events:none;}
        .cta-inner{max-width:680px;margin:0 auto;text-align:center;position:relative;z-index:1;}
        .cta-title{font-family:'Sora',sans-serif;font-size:2.4rem;font-weight:800;color:#fff;line-height:1.2;margin-bottom:1rem;}
        .cta-sub{font-size:1.05rem;color:#bfdbfe;margin-bottom:2.25rem;line-height:1.65;}
        .cta-actions{display:flex;gap:.85rem;justify-content:center;flex-wrap:wrap;}
        .cta-input-row{display:flex;gap:.6rem;max-width:440px;margin:0 auto 1.5rem;}
        .cta-input{flex:1;padding:.8rem 1.1rem;border-radius:10px;border:2px solid rgba(255,255,255,.25);background:rgba(255,255,255,.15);color:#fff;font-size:.95rem;font-family:'Plus Jakarta Sans',sans-serif;outline:none;transition:border .2s;}
        .cta-input::placeholder{color:rgba(255,255,255,.55);}
        .cta-input:focus{border-color:rgba(255,255,255,.6);}
        .cta-note{font-size:.8rem;color:rgba(255,255,255,.55);}

        /* FOOTER */
        .footer{background:#0f172a;padding:4rem 1.5rem 0;}
        .footer-inner{max-width:1160px;margin:0 auto;}
        .footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:2.5rem;padding-bottom:3rem;border-bottom:1px solid #1e293b;}
        .footer-brand p{font-size:.88rem;color:#64748b;line-height:1.65;margin:1rem 0 1.25rem;max-width:280px;}
        .footer-social{display:flex;gap:.6rem;}
        .footer-social-icon{width:36px;height:36px;border-radius:50%;background:#1e293b;display:flex;align-items:center;justify-content:center;color:#64748b;font-size:.88rem;text-decoration:none;transition:all .2s;}
        .footer-social-icon:hover{background:#3b82f6;color:#fff;}
        .footer-col-title{font-family:'Sora',sans-serif;font-size:.88rem;font-weight:700;color:#fff;margin-bottom:1rem;}
        .footer-link{display:block;font-size:.85rem;color:#64748b;text-decoration:none;margin-bottom:.6rem;transition:color .18s;}
        .footer-link:hover{color:#93c5fd;}
        .footer-bottom{padding:1.5rem 0;display:flex;align-items:center;justify-content:space-between;font-size:.8rem;color:#475569;}
        .footer-bottom-links{display:flex;gap:1.25rem;}
        .footer-bottom-link{color:#475569;text-decoration:none;transition:color .2s;}
        .footer-bottom-link:hover{color:#93c5fd;}

        /* SCROLL TO TOP */
        #scrollTop{position:fixed;bottom:1.75rem;right:1.75rem;width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;display:flex;align-items:center;justify-content:center;font-size:.95rem;cursor:pointer;box-shadow:0 4px 16px rgba(59,130,246,.4);border:none;opacity:0;transform:translateY(10px);transition:all .3s;z-index:99;}
        #scrollTop.visible{opacity:1;transform:translateY(0);}
        #scrollTop:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(59,130,246,.5);}

        /* ANIMATIONS */
        @keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-14px)}}
        .float{animation:float 4s ease-in-out infinite;}
        @keyframes fadeUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
        .anim-1{animation:fadeUp .55s .1s both}
        .anim-2{animation:fadeUp .55s .25s both}
        .anim-3{animation:fadeUp .55s .4s both}
        .anim-4{animation:fadeUp .55s .55s both}

        @media(max-width:900px){
            .hero-inner{grid-template-columns:1fr;text-align:center;}
            .hero-sub{margin:0 auto 2rem;}
            .hero-actions{justify-content:center;}
            .hero-social-proof{justify-content:center;}
            .phone-wrap{display:none;}
            .feature-grid{grid-template-columns:1fr 1fr;}
            .steps-grid{grid-template-columns:1fr;}
            .steps-grid::before{display:none;}
            .testi-grid{grid-template-columns:1fr 1fr;}
            .stats-inner{grid-template-columns:repeat(2,1fr);}
            .footer-grid{grid-template-columns:1fr 1fr;}
            .vs-table td,.vs-table th{padding:.7rem .85rem;font-size:.8rem;}
        }
        @media(max-width:600px){
            .hero-title{font-size:2.2rem;}
            .feature-grid{grid-template-columns:1fr;}
            .testi-grid{grid-template-columns:1fr;}
            .footer-grid{grid-template-columns:1fr;}
            .nav-links{display:none;}
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar" id="navbar">
    <div class="nav-inner">
        <a href="/" class="nav-logo">
            <div class="nav-logo-icon"><i class="fas fa-link" style="color:#fff;font-size:1rem;"></i></div>
            <span class="nav-logo-text">Link<span style="color:#93c5fd;">Gue</span></span>
        </a>
        <div class="nav-links">
            <a href="#features" class="nav-link">Fitur</a>
            <a href="#how-it-works" class="nav-link">Cara Kerja</a>
            <a href="#comparison" class="nav-link">Keunggulan</a>
            <a href="#testimonials" class="nav-link">Testimoni</a>
        </div>
        <div class="nav-cta">
            <a href="{{ route('login') }}" class="btn btn-outline-blue btn-sm">Masuk</a>
            <a href="{{ route('register') }}" class="btn btn-primary btn-sm"><i class="fas fa-rocket"></i> Daftar Gratis</a>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-blob" style="width:500px;height:500px;background:#bfdbfe;top:-150px;right:-150px;opacity:.4;"></div>
    <div class="hero-blob" style="width:350px;height:350px;background:#ddd6fe;bottom:-100px;left:-100px;opacity:.35;"></div>

    <div class="hero-inner">
        <div>
            <div class="hero-tag anim-1">
                <i class="fas fa-link" style="color:#7c3aed;"></i>
                Platform Bio Link #1 di Indonesia
            </div>
            <h1 class="hero-title anim-2">
                Satu Link untuk<br><span class="accent">Semua Link</span><br>Kamu
            </h1>
            <p class="hero-sub anim-3">
                Buat halaman link personal yang keren dan profesional dalam hitungan menit. Bagikan ke semua platform — Instagram, TikTok, YouTube, dan lebih banyak lagi.
            </p>
            <div class="hero-actions anim-3">
                <a href="{{ route('register') }}" class="btn btn-primary btn-lg"><i class="fas fa-rocket"></i> Mulai Gratis Sekarang</a>
                <a href="#how-it-works" class="btn btn-outline-blue btn-lg"><i class="fas fa-play-circle"></i> Lihat Cara Kerja</a>
            </div>
            <div class="hero-social-proof anim-4">
                <div class="avatars-stack">
                    @foreach(['#3b82f6','#10b981','#f59e0b','#a855f7','#ef4444'] as $i => $c)
                    <div style="background:{{ $c }};">{{ chr(65+$i) }}</div>
                    @endforeach
                </div>
                <div>
                    <div class="stars">★★★★★</div>
                    <div class="hero-proof-text"><strong>1.200+</strong> pengguna aktif &bull; Gratis untuk semua</div>
                </div>
            </div>
        </div>

        <div class="phone-wrap">
            <div class="float">
                <div class="phone-device">
                    <div class="phone-bar">
                        <div class="phone-bar-dot"></div>
                        <div class="phone-bar-dot"></div>
                        <div class="phone-bar-dot" style="background:#bfdbfe;"></div>
                    </div>
                    <div class="phone-content">
                        <div class="phone-profile">
                            <div class="phone-avatar">A</div>
                            <div class="phone-name">Arif Siddik</div>
                            <div class="phone-handle">@arifsiddik</div>
                            <div class="phone-bio">Content Creator & Full-Stack Dev 🚀</div>
                        </div>
                        @foreach([
                            ['fab fa-instagram','#fdf2f8','#a855f7','Instagram'],
                            ['fab fa-youtube','#fef2f2','#ef4444','YouTube'],
                            ['fab fa-tiktok','#f0fdf4','#10b981','TikTok'],
                            ['fas fa-globe','#eff6ff','#3b82f6','Portfolio Website'],
                            ['fab fa-github','#f8fafc','#1e293b','GitHub'],
                        ] as $l)
                        <div class="phone-link">
                            <div class="phone-link-icon" style="background:{{ $l[1] }};"><i class="{{ $l[0] }}" style="color:{{ $l[2] }};"></i></div>
                            <span class="phone-link-text">{{ $l[3] }}</span>
                            <i class="fas fa-chevron-right" style="color:#cbd5e1;font-size:.65rem;margin-left:auto;"></i>
                        </div>
                        @endforeach
                        <div class="phone-branding">⚡ Dibuat dengan LinkGue</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STATS BAR -->
<div class="stats-bar">
    <div class="stats-inner">
        <div><div class="stat-item-val">1.200+</div><div class="stat-item-label">Pengguna Aktif</div></div>
        <div><div class="stat-item-val">8.500+</div><div class="stat-item-label">Link Dibuat</div></div>
        <div><div class="stat-item-val">250K+</div><div class="stat-item-label">Total Klik</div></div>
        <div><div class="stat-item-val">100%</div><div class="stat-item-label">Gratis Selamanya</div></div>
    </div>
</div>

<!-- FEATURES -->
<section class="section" id="features" style="background:#f8faff;">
    <div class="section-inner">
        <div class="section-header">
            <div class="section-tag" style="color:#2563eb;background:#eff6ff;padding:.3rem .85rem;border-radius:50px;">
                <i class="fas fa-star"></i> Fitur Unggulan
            </div>
            <h2 class="section-title">Semua yang kamu butuhkan</h2>
            <p class="section-sub">Platform lengkap untuk membuat halaman link yang tampil profesional di semua perangkat.</p>
        </div>

        <div class="feature-grid">
            @foreach([
                ['fas fa-bolt','#fef3c7','#f59e0b','Setup dalam Menit','Tidak perlu coding sama sekali. Buat dan publikasikan halaman link dalam 3 langkah mudah.'],
                ['fas fa-palette','#fdf2f8','#a855f7','Kustomisasi Penuh','Pilih warna, tema, gaya kartu, dan avatar sesuai kepribadianmu. Hasilnya selalu keren.'],
                ['fas fa-chart-bar','#f0fdf4','#10b981','Analitik Real-time','Pantau berapa orang yang mengunjungi dan mengklik halamanmu setiap hari.'],
                ['fas fa-link','#eff6ff','#3b82f6','Link Tak Terbatas','Tambahkan sebanyak apapun link — sosial media, toko online, portfolio, dan lainnya.'],
                ['fas fa-mobile-alt','#fff1f2','#ef4444','Responsif Sempurna','Tampilanmu akan selalu rapi dan cantik, baik di HP maupun desktop.'],
                ['fas fa-arrows-alt-v','#f0fdfa','#0d9488','Drag & Drop Order','Urutkan link kamu dengan mudah hanya dengan drag dan drop. Tanpa kerumitan.'],
                ['fas fa-shield-alt','#fefce8','#ca8a04','Keamanan Terjamin','Data dan akunmu dilindungi dengan enkripsi dan sistem keamanan modern.'],
                ['fas fa-share-alt','#fdf2f8','#a855f7','URL Personal','Dapatkan URL cantik linkgue.id/@username yang mudah dibagikan ke siapapun.'],
                ['fas fa-eye','#f0fdf4','#10b981','Preview Langsung','Lihat perubahan halamanmu secara real-time saat kamu mengedit. Tidak perlu save dulu.'],
            ] as $f)
            <div class="feature-card">
                <div class="feature-icon" style="background:{{ $f[1] }};"><i class="{{ $f[0] }}" style="color:{{ $f[2] }};"></i></div>
                <div class="feature-title">{{ $f[3] }}</div>
                <p class="feature-desc">{{ $f[4] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section class="section" id="how-it-works">
    <div class="section-inner">
        <div class="section-header">
            <div class="section-tag" style="color:#059669;background:#f0fdf4;padding:.3rem .85rem;border-radius:50px;">
                <i class="fas fa-list-ol"></i> Cara Pembuatan
            </div>
            <h2 class="section-title">Siap dalam 3 langkah mudah</h2>
            <p class="section-sub">Tidak butuh keahlian khusus. Dalam 5 menit, halamanmu sudah bisa diakses oleh siapapun.</p>
        </div>

        <div class="steps-grid">
            @foreach([
                ['1','fas fa-user-plus','Daftar Akun','Buat akun gratis dengan email kamu. Tidak perlu kartu kredit, tidak ada biaya tersembunyi.'],
                ['2','fas fa-plus-circle','Tambahkan Link','Masukkan semua link penting kamu — Instagram, YouTube, toko online, portfolio, dan lainnya.'],
                ['3','fas fa-share-nodes','Bagikan Halamanmu','Salin URL unikmu dan pasang di bio Instagram, TikTok, Twitter, atau platform apapun.'],
            ] as $s)
            <div class="step-card">
                <div class="step-num"><i class="{{ $s[1] }}" style="font-size:1.5rem;"></i></div>
                <div class="step-title">{{ $s[2] }}</div>
                <p class="step-desc">{{ $s[3] }}</p>
            </div>
            @endforeach
        </div>

        <div style="text-align:center;margin-top:3rem;">
            <a href="{{ route('register') }}" class="btn btn-primary btn-lg"><i class="fas fa-rocket"></i> Mulai Sekarang — Gratis!</a>
        </div>
    </div>
</section>

<!-- COMPARISON / KEUNGGULAN -->
<section class="section" id="comparison" style="background:#f8faff;">
    <div class="section-inner">
        <div class="section-header">
            <div class="section-tag" style="color:#7c3aed;background:#faf5ff;padding:.3rem .85rem;border-radius:50px;">
                <i class="fas fa-trophy"></i> Keunggulan Kami
            </div>
            <h2 class="section-title">Kenapa pilih LinkGue?</h2>
            <p class="section-sub">Bandingkan sendiri — apa yang platform lain tawarkan berbayar, di LinkGue semuanya gratis.</p>
        </div>

        <div style="overflow-x:auto;border-radius:16px;box-shadow:0 4px 20px rgba(59,130,246,.1);">
            <table class="vs-table">
                <thead>
                    <tr>
                        <th style="background:#f8faff;color:#64748b;text-align:left;" class="col-other-head">Fitur</th>
                        <th class="col-head" style="text-align:center;">
                            <div style="display:flex;align-items:center;justify-content:center;gap:.4rem;">
                                <i class="fas fa-link"></i> LinkGue
                                <span style="background:rgba(255,255,255,.2);padding:.1rem .5rem;border-radius:50px;font-size:.65rem;">GRATIS</span>
                            </div>
                        </th>
                        <th class="col-other-head" style="text-align:center;">Linktree Free</th>
                        <th class="col-other-head" style="text-align:center;">Linktree Pro</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach([
                        ['Link Tak Terbatas', true, false, true],
                        ['Analitik Klik & Tampilan', true, false, true],
                        ['Kustomisasi Warna & Tema', true, false, true],
                        ['Drag & Drop Reorder', true, false, true],
                        ['Avatar / Foto Profil', true, true, true],
                        ['URL Personal (@username)', true, true, true],
                        ['Tampilan Responsif Mobile', true, true, true],
                        ['Tanpa Iklan', true, false, true],
                        ['Preview Live', true, false, true],
                        ['Bahasa Indonesia', true, false, false],
                        ['Harga', 'Gratis', 'Gratis (terbatas)', '$9/bln'],
                    ] as $row)
                    <tr>
                        <td style="font-weight:600;color:#374151;">{{ $row[0] }}</td>
                        <td class="col-us" style="text-align:center;">
                            @if($row[1] === true)<i class="fas fa-check-circle check"></i>
                            @elseif($row[1] === false)<i class="fas fa-times-circle cross"></i>
                            @else<span style="font-weight:700;color:#1d4ed8;font-size:.88rem;">{{ $row[1] }}</span>@endif
                        </td>
                        <td style="text-align:center;color:#64748b;">
                            @if($row[2] === true)<i class="fas fa-check-circle check"></i>
                            @elseif($row[2] === false)<i class="fas fa-times-circle cross"></i>
                            @else<span style="font-size:.88rem;">{{ $row[2] }}</span>@endif
                        </td>
                        <td style="text-align:center;color:#64748b;">
                            @if($row[3] === true)<i class="fas fa-check-circle check"></i>
                            @elseif($row[3] === false)<i class="fas fa-times-circle cross"></i>
                            @else<span style="font-size:.88rem;">{{ $row[3] }}</span>@endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top:2.5rem;display:grid;grid-template-columns:repeat(3,1fr);gap:1.25rem;">
            @foreach([
                ['fas fa-heart','#fdf2f8','#a855f7','Dibuat untuk Indonesia','Antarmuka dalam Bahasa Indonesia, lebih mudah dipahami dan digunakan oleh semua kalangan.'],
                ['fas fa-infinity','#eff6ff','#3b82f6','Gratis Selamanya','Tidak ada batas waktu trial, tidak ada fitur yang dikunci. Semua tersedia 100% gratis.'],
                ['fas fa-headset','#f0fdf4','#10b981','Dukungan Aktif','Tim kami siap membantu kamu via email dan media sosial kapanpun kamu butuhkan.'],
            ] as $v)
            <div style="background:#fff;border:1.5px solid #e0efff;border-radius:14px;padding:1.5rem;display:flex;gap:1rem;align-items:flex-start;">
                <div style="width:44px;height:44px;border-radius:12px;background:{{ $v[1] }};display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;">
                    <i class="{{ $v[0] }}" style="color:{{ $v[2] }};"></i>
                </div>
                <div>
                    <div style="font-family:'Sora',sans-serif;font-weight:700;font-size:.95rem;color:#0f172a;margin-bottom:.3rem;">{{ $v[3] }}</div>
                    <p style="font-size:.85rem;color:#64748b;line-height:1.6;">{{ $v[4] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="section" id="testimonials">
    <div class="section-inner">
        <div class="section-header">
            <div class="section-tag" style="color:#d97706;background:#fefce8;padding:.3rem .85rem;border-radius:50px;">
                <i class="fas fa-quote-left"></i> Testimoni
            </div>
            <h2 class="section-title">Apa kata mereka?</h2>
            <p class="section-sub">Lebih dari 1.200 pengguna sudah merasakan manfaatnya. Ini cerita mereka.</p>
        </div>

        <div class="testi-grid">
            @foreach([
                ['Raka Pratama','Content Creator','RP','#3b82f6','LinkGue bener-bener game changer buat aku! Sekarang semua link ada di satu tempat yang keren. Followersku langsung nanya bikin apa ini. Rekomen banget!'],
                ['Siti Nurhaliza','Online Seller','SN','#10b981','Jualan makin lancar semenjak pake LinkGue! Customer tinggal klik satu link, langsung ke semua platform toko online ku. Simple dan profesional.'],
                ['Budi Santoso','Freelance Designer','BS','#a855f7','Sebagai designer, aku butuh portfolio yang keren. LinkGue kasih tampilan yang bersih dan modern. Klien makin percaya pas lihat halaman link ku.'],
                ['Dewi Rahayu','Beauty Influencer','DR','#ef4444','Fitur analitiknya keren banget! Aku jadi tau link mana yang paling sering diklik. Sangat membantu buat strategi kontenku. Terus berkembang ya LinkGue!'],
                ['Ahmad Fauzi','Musisi','AF','#f59e0b','Akhirnya ada platform kayak gini tapi in Bahasa Indonesia! Lebih gampang dipahami. Langsung auto suka. Streaming music ku makin banyak yang dengerin.'],
                ['Lisa Permata','Fotografer','LP','#0d9488','Setup-nya cepet banget, ga sampe 10 menit udah jadi. Tampilannya clean dan profesional. Teman-teman pada penasaran link bio aku yang baru!'],
            ] as $t)
            <div class="testi-card">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-text">"{{ $t[4] }}"</p>
                <div class="testi-author">
                    <div class="testi-avatar" style="background:{{ $t[3] }};">{{ $t[2] }}</div>
                    <div>
                        <div class="testi-name">{{ $t[0] }}</div>
                        <div class="testi-role">{{ $t[1] }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA BOTTOM -->
<section class="cta-section">
    <div class="cta-blob" style="width:400px;height:400px;background:#60a5fa;top:-100px;right:-100px;"></div>
    <div class="cta-blob" style="width:300px;height:300px;background:#8b5cf6;bottom:-80px;left:-80px;"></div>

    <div class="cta-inner">
        <div style="display:inline-flex;align-items:center;gap:.4rem;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);padding:.35rem .9rem;border-radius:50px;font-size:.78rem;color:rgba(255,255,255,.85);font-weight:600;margin-bottom:1.25rem;">
            <i class="fas fa-gift"></i> 100% Gratis, Tanpa Kartu Kredit
        </div>
        <h2 class="cta-title">Siap buat halaman linkmu yang keren?</h2>
        <p class="cta-sub">Bergabung dengan lebih dari 1.200 kreator, influencer, dan pebisnis yang sudah menggunakan LinkGue. Mulai gratis, selamanya.</p>

        <div class="cta-input-row">
            <input type="text" class="cta-input" placeholder="username pilihanmu..." id="ctaUsername">
            <a href="{{ route('register') }}" onclick="passFill()" class="btn btn-white btn-lg" style="flex-shrink:0;">Daftar <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="cta-note">linkgue.id/<span id="ctaPreview" style="color:rgba(255,255,255,.8);">usernamemu</span></div>

        <div style="margin-top:2rem;display:flex;gap:1.5rem;justify-content:center;flex-wrap:wrap;">
            @foreach(['Tanpa kartu kredit','Setup 5 menit','Gratis selamanya','Link tak terbatas'] as $p)
            <div style="display:flex;align-items:center;gap:.4rem;font-size:.82rem;color:rgba(255,255,255,.75);">
                <i class="fas fa-check-circle" style="color:#86efac;"></i> {{ $p }}
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-inner">
        <div class="footer-grid">
            <div class="footer-brand">
                <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:.5rem;">
                    <div style="width:34px;height:34px;background:linear-gradient(135deg,#3b82f6,#60a5fa);border-radius:9px;display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-link" style="color:#fff;font-size:.9rem;"></i>
                    </div>
                    <span style="font-family:'Sora',sans-serif;font-size:1.3rem;font-weight:800;color:#fff;">Link<span style="color:#93c5fd;">Gue</span></span>
                </div>
                <p>Platform bio link terbaik di Indonesia. Buat halaman link personalmu yang keren, cepat, dan gratis selamanya.</p>
                <div class="footer-social">
                    @foreach([['fab fa-instagram','#'],['fab fa-twitter','#'],['fab fa-tiktok','#'],['fab fa-youtube','#'],['fab fa-github','#']] as $s)
                    <a href="{{ $s[1] }}" class="footer-social-icon"><i class="{{ $s[0] }}"></i></a>
                    @endforeach
                </div>
            </div>
            <div>
                <div class="footer-col-title">Produk</div>
                <a href="#features" class="footer-link">Fitur</a>
                <a href="#how-it-works" class="footer-link">Cara Kerja</a>
                <a href="#comparison" class="footer-link">Keunggulan</a>
                <a href="{{ route('register') }}" class="footer-link">Daftar Gratis</a>
            </div>
            <div>
                <div class="footer-col-title">Akun</div>
                <a href="{{ route('login') }}" class="footer-link">Masuk</a>
                <a href="{{ route('register') }}" class="footer-link">Daftar</a>
                <a href="{{ route('password.request') }}" class="footer-link">Lupa Password</a>
            </div>
            <div>
                <div class="footer-col-title">Info</div>
                <a href="#" class="footer-link">Syarat & Ketentuan</a>
                <a href="#" class="footer-link">Kebijakan Privasi</a>
                <a href="#" class="footer-link">Hubungi Kami</a>
                <a href="#" class="footer-link">Blog</a>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} LinkGue. Dibuat dengan ❤️ di Indonesia.</span>
            <div class="footer-bottom-links">
                <a href="#" class="footer-bottom-link">Privasi</a>
                <a href="#" class="footer-bottom-link">Syarat</a>
                <a href="#" class="footer-bottom-link">Kontak</a>
            </div>
        </div>
    </div>
</footer>

<!-- SCROLL TO TOP -->
<button id="scrollTop" onclick="window.scrollTo({top:0,behavior:'smooth'})" title="Kembali ke atas">
    <i class="fas fa-chevron-up"></i>
</button>

<script>
// Navbar scroll
const navbar = document.getElementById('navbar');
const scrollTopBtn = document.getElementById('scrollTop');
window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 50);
    scrollTopBtn.classList.toggle('visible', window.scrollY > 400);
});

// CTA username preview
const ctaInput = document.getElementById('ctaUsername');
const ctaPreview = document.getElementById('ctaPreview');
if (ctaInput) {
    ctaInput.addEventListener('input', function() {
        ctaPreview.textContent = this.value || 'usernamemu';
    });
}

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', function(e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
    });
});

// Scroll reveal (simple)
const observer = new IntersectionObserver(entries => {
    entries.forEach(e => { if(e.isIntersecting) { e.target.style.opacity='1'; e.target.style.transform='translateY(0)'; } });
}, { threshold: 0.1 });
document.querySelectorAll('.feature-card,.testi-card,.step-card').forEach(el => {
    el.style.opacity='0'; el.style.transform='translateY(20px)'; el.style.transition='all .5s ease';
    observer.observe(el);
});
</script>
</body>
</html>
