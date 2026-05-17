<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $page->title ?? $user->name }} | LinkGue</title>
    <meta name="description" content="{{ $page->bio ?? 'Halaman link '.$user->name.' di LinkGue' }}">
    <meta property="og:title" content="{{ $page->title ?? $user->name }}">
    <meta property="og:description" content="{{ $page->bio ?? '' }}">
    <meta property="og:image" content="{{ $user->avatar ? asset('storage/avatars/'.$user->avatar) : asset('images/og-image.png') }}">
    <meta property="og:type" content="profile">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    @php
        $radius = match($page->card_style ?? 'rounded') {
            'pill'   => '50px',
            'square' => '6px',
            default  => '14px',
        };
        $bgImage = $page->bg_image ? 'url('.asset('storage/backgrounds/'.$page->bg_image).')' : null;
        $bgStyle = $bgImage
            ? "background-image:{$bgImage};background-size:cover;background-position:center;background-attachment:fixed;"
            : "background:linear-gradient(135deg,{$page->bg_color_1},{$page->bg_color_2});";
    @endphp

    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Plus Jakarta Sans',sans-serif;min-height:100vh;{{ $bgStyle }}}
        .overlay{min-height:100vh;background:{{ $bgImage ? 'rgba(0,0,0,0.35)' : 'transparent' }};}
        .page-wrap{max-width:480px;margin:0 auto;min-height:100vh;padding:2.5rem 1.25rem 3rem;}
        .profile-section{text-align:center;margin-bottom:1.75rem;}
        .avatar{width:90px;height:90px;border-radius:50%;margin:0 auto 1rem;overflow:hidden;border:4px solid rgba(255,255,255,.85);box-shadow:0 6px 24px rgba(0,0,0,.15);background:#fff;display:flex;align-items:center;justify-content:center;}
        .avatar img{width:100%;height:100%;object-fit:cover;}
        .avatar-placeholder{font-size:2.2rem;font-weight:800;color:{{ $page->accent_color ?? '#3b82f6' }};}
        .profile-name{font-size:1.3rem;font-weight:800;color:{{ $bgImage ? '#fff' : '#1e293b' }};margin-bottom:.25rem;text-shadow:{{ $bgImage ? '0 1px 4px rgba(0,0,0,.4)' : 'none' }};}
        .profile-username{font-size:.85rem;color:{{ $bgImage ? 'rgba(255,255,255,.8)' : '#64748b' }};margin-bottom:.6rem;}
        .profile-bio{font-size:.88rem;color:{{ $bgImage ? 'rgba(255,255,255,.85)' : '#475569' }};line-height:1.55;max-width:340px;margin:0 auto;}
        .social-row{display:flex;align-items:center;justify-content:center;gap:.7rem;margin-top:.85rem;}
        .social-icon{width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,.85);display:flex;align-items:center;justify-content:center;font-size:.9rem;color:#475569;text-decoration:none;transition:all .2s;border:1px solid rgba(255,255,255,.5);}
        .social-icon:hover{background:#fff;box-shadow:0 4px 12px rgba(0,0,0,.1);color:{{ $page->accent_color ?? '#3b82f6' }};}
        .link-btn{display:flex;align-items:center;gap:.85rem;padding:.9rem 1.15rem;border-radius:{{ $radius }};background:rgba(255,255,255,.92);backdrop-filter:blur(8px);border:1.5px solid rgba(255,255,255,.9);text-decoration:none;color:#1e293b;font-weight:700;font-size:.95rem;transition:all .22s ease;box-shadow:0 2px 12px rgba(0,0,0,.06);margin-bottom:.8rem;cursor:pointer;}
        .link-btn:hover{background:#fff;box-shadow:0 6px 24px rgba(0,0,0,.12);transform:translateY(-2px);border-color:{{ $page->accent_color ?? '#3b82f6' }}30;}
        .link-btn-icon{width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;overflow:hidden;}
        .link-btn-icon img{width:100%;height:100%;object-fit:cover;}
        .link-btn-text{flex:1;}
        .link-btn-arr{color:#94a3b8;font-size:.8rem;flex-shrink:0;}
        .branding{text-align:center;margin-top:2rem;padding-top:1.5rem;border-top:1px solid rgba(255,255,255,.25);}
        .branding a{display:inline-flex;align-items:center;gap:.4rem;font-size:.78rem;color:{{ $bgImage ? 'rgba(255,255,255,.65)' : '#64748b' }};text-decoration:none;font-weight:600;transition:color .2s;}
        .branding a:hover{color:{{ $page->accent_color ?? '#3b82f6' }};}

        /* Link animations */
        .anim-none:hover{}
        .anim-pulse:hover{animation:pulse .6s;}
        .anim-tada:hover{animation:tada .8s;}
        .anim-bounce:hover{animation:bounce .8s;}
        .anim-shake:hover{animation:shakeX .6s;}
        .anim-heartbeat:hover{animation:heartBeat .8s;}
        .anim-rubber:hover{animation:rubberBand .8s;}
        .anim-wobble:hover{animation:wobble .8s;}
        .anim-swing:hover{animation:swing .6s;}
        .anim-jello:hover{animation:jello .8s;}
        .anim-zoom:hover{transform:scale(1.04);transition:transform .2s !important;}
        .anim-glow:hover{box-shadow:0 0 18px {{ $page->accent_color ?? '#3b82f6' }}55 !important;}

        @keyframes fadeUp{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:translateY(0)}}
        .link-btn{animation:fadeUp .35s ease both;}
        @for($i=0;$i<30;$i++)
        .link-btn:nth-child({{ $i+1 }}){animation-delay:{{ $i*0.07 }}s;}
        @endfor
    </style>
</head>
<body>
<div class="overlay">
<div class="page-wrap">
    <div class="profile-section">
        <div class="avatar">
            @if($user->avatar)
                <img src="{{ asset('storage/avatars/'.$user->avatar) }}" alt="{{ $user->name }}">
            @else
                <div class="avatar-placeholder">{{ strtoupper(substr($user->name,0,1)) }}</div>
            @endif
        </div>
        <div class="profile-name">{{ $page->title ?? $user->name }}</div>
        <div class="profile-username">&#64;{{ $user->username }}</div>
        @if($page->bio)
        <div class="profile-bio">{{ $page->bio }}</div>
        @endif

        @if(($page->show_social_icons ?? true) && $socialLinks->isNotEmpty())
        <div class="social-row">
            @foreach($socialLinks as $s)
            <a href="{{ $s->url }}" target="_blank" rel="noopener" class="social-icon" onclick="trackClick({{ $s->id }})">
                @if($s->link_image)
                    <img src="{{ asset('storage/link-images/'.$s->link_image) }}" alt="{{ $s->title }}" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                @else
                    <i class="{{ $s->icon ?? 'fas fa-link' }}"></i>
                @endif
            </a>
            @endforeach
        </div>
        @endif
    </div>

    <div>
        @foreach($links as $link)
        @php $animClass = 'anim-'.($link->hover_animation ?? 'none'); @endphp
        <a href="{{ $link->url }}" target="_blank" rel="noopener" class="link-btn {{ $animClass }}" onclick="trackClick({{ $link->id }})">
            <div class="link-btn-icon" style="background:{{ $link->icon_bg ?? '#eff6ff' }};">
                @if($link->link_image)
                    <img src="{{ asset('storage/link-images/'.$link->link_image) }}" alt="{{ $link->title }}">
                @else
                    <i class="{{ $link->icon ?? 'fas fa-link' }}" style="color:{{ $link->icon_color ?? '#3b82f6' }};"></i>
                @endif
            </div>
            <div class="link-btn-text">{{ $link->title }}</div>
            <div class="link-btn-arr"><i class="fas fa-chevron-right"></i></div>
        </a>
        @endforeach
    </div>

    @if($page->show_branding ?? true)
    <div class="branding">
        <a href="{{ config('app.url') }}" target="_blank">
            <i class="fas fa-link"></i> Dibuat dengan <strong>LinkGue</strong>
        </a>
    </div>
    @endif
</div>
</div>

<script>
function trackClick(linkId) {
    fetch(`/track/click/${linkId}`, { method:'POST', headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Content-Type':'application/json'} });
}
fetch(`/track/view/{{ $user->username }}`, { method:'POST', headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Content-Type':'application/json'} });
</script>
</body>
</html>
