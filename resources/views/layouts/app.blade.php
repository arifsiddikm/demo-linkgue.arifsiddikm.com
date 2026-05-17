<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LinkGue') - Buat Halaman Link Personalmu</title>
    <meta name="description" content="@yield('meta_description', 'LinkGue - Platform page maker mirip Linktree. Buat halaman link personal kamu dengan mudah, cepat, dan tampil keren.')">
    <meta name="keywords" content="@yield('meta_keywords', 'linkgue, linktree, link in bio, page maker, link page, bio link')">
    <meta name="author" content="LinkGue">
    <meta property="og:title" content="@yield('og_title', 'LinkGue - Buat Halaman Link Personalmu')">
    <meta property="og:description" content="@yield('og_description', 'Platform page maker untuk semua kebutuhan link-mu.')">
    <meta property="og:image" content="{{ asset('images/og-image.png') }}">
    <meta property="og:type" content="website">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Sora:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'], display: ['Sora', 'sans-serif'] },
                    colors: {
                        primary: { 50:'#eff6ff',100:'#dbeafe',200:'#bfdbfe',300:'#93c5fd',400:'#60a5fa',500:'#3b82f6',600:'#2563eb',700:'#1d4ed8',800:'#1e40af',900:'#1e3a8a' },
                        soft: { 50:'#f0f7ff',100:'#e0efff',200:'#c7e2ff' }
                    }
                }
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        *{box-sizing:border-box}
        body{font-family:'Plus Jakarta Sans',sans-serif;background:#f8faff;color:#1e293b}

        /* FORM */
        .form-input,.form-select,.form-textarea{display:block;width:100%;padding:0.65rem 1rem;border:1.5px solid #bfdbfe;border-radius:10px;background:#fff;color:#1e293b;font-size:0.9rem;font-family:'Plus Jakarta Sans',sans-serif;transition:border-color .2s,box-shadow .2s;outline:none;line-height:1.5}
        .form-input:focus,.form-select:focus,.form-textarea:focus{border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.15)}
        .form-input::placeholder,.form-textarea::placeholder{color:#94a3b8}
        .form-input.error,.form-select.error,.form-textarea.error{border-color:#ef4444;box-shadow:0 0 0 3px rgba(239,68,68,.12)}
        .form-label{display:block;font-size:.85rem;font-weight:600;color:#374151;margin-bottom:.4rem}
        .form-group{margin-bottom:1.25rem}
        .form-error{font-size:.78rem;color:#ef4444;margin-top:.3rem}
        .form-hint{font-size:.78rem;color:#64748b;margin-top:.3rem}
        .form-select{appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right .75rem center;background-size:1.2em;padding-right:2.5rem}
        .form-textarea{resize:vertical;min-height:110px}

        /* CHECKBOX & RADIO */
        .form-checkbox,.form-radio{display:flex;align-items:center;gap:.5rem;cursor:pointer;font-size:.9rem;color:#374151;user-select:none}
        .form-checkbox input[type="checkbox"],.form-radio input[type="radio"]{width:1.1rem;height:1.1rem;accent-color:#3b82f6;cursor:pointer;flex-shrink:0}

        /* BUTTONS */
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:.45rem;padding:.6rem 1.4rem;border-radius:10px;font-size:.9rem;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;cursor:pointer;border:none;transition:all .2s ease;text-decoration:none;line-height:1.4;white-space:nowrap}
        .btn:disabled{opacity:.55;cursor:not-allowed}
        .btn-primary{background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;box-shadow:0 2px 8px rgba(59,130,246,.3)}
        .btn-primary:hover:not(:disabled){background:linear-gradient(135deg,#2563eb,#1d4ed8);box-shadow:0 4px 14px rgba(59,130,246,.4);transform:translateY(-1px);color:#fff}
        .btn-secondary{background:#eff6ff;color:#2563eb;border:1.5px solid #bfdbfe}
        .btn-secondary:hover:not(:disabled){background:#dbeafe;border-color:#93c5fd;color:#1d4ed8}
        .btn-danger{background:linear-gradient(135deg,#ef4444,#dc2626);color:#fff;box-shadow:0 2px 8px rgba(239,68,68,.25)}
        .btn-danger:hover:not(:disabled){background:linear-gradient(135deg,#dc2626,#b91c1c);transform:translateY(-1px);color:#fff}
        .btn-success{background:linear-gradient(135deg,#10b981,#059669);color:#fff;box-shadow:0 2px 8px rgba(16,185,129,.3)}
        .btn-success:hover:not(:disabled){background:linear-gradient(135deg,#059669,#047857);transform:translateY(-1px);color:#fff}
        .btn-warning{background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff;box-shadow:0 2px 8px rgba(245,158,11,.3)}
        .btn-warning:hover:not(:disabled){transform:translateY(-1px);color:#fff}
        .btn-outline{background:transparent;color:#64748b;border:1.5px solid #e2e8f0}
        .btn-outline:hover:not(:disabled){background:#f8fafc;border-color:#cbd5e1;color:#475569}
        .btn-sm{padding:.4rem .9rem;font-size:.82rem;border-radius:8px}
        .btn-lg{padding:.8rem 2rem;font-size:1rem;border-radius:12px}
        .btn-icon{padding:.55rem;border-radius:8px}

        /* SIDEBAR */
        .sidebar{width:260px;min-height:100vh;background:#fff;border-right:1px solid #e0efff;display:flex;flex-direction:column;position:fixed;top:0;left:0;z-index:50;box-shadow:2px 0 16px rgba(59,130,246,.06)}
        .sidebar-logo{padding:1.4rem 1.5rem;border-bottom:1px solid #e0efff;display:flex;align-items:center;gap:.75rem}
        .sidebar-logo-text{font-family:'Sora',sans-serif;font-size:1.3rem;font-weight:700;color:#2563eb;letter-spacing:-.5px}
        .sidebar-nav{flex:1;padding:1rem .75rem;overflow-y:auto}
        .sidebar-section-label{font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#94a3b8;padding:.5rem .75rem .35rem;margin-top:.5rem}
        .sidebar-link{display:flex;align-items:center;gap:.7rem;padding:.65rem .85rem;border-radius:10px;color:#475569;font-size:.88rem;font-weight:500;text-decoration:none;transition:all .18s ease;margin-bottom:.15rem}
        .sidebar-link i{width:18px;text-align:center;font-size:.95rem;color:#94a3b8;transition:color .18s}
        .sidebar-link:hover{background:#eff6ff;color:#2563eb}
        .sidebar-link:hover i{color:#3b82f6}
        .sidebar-link.active{background:linear-gradient(135deg,#eff6ff,#dbeafe);color:#2563eb;font-weight:600;box-shadow:inset 3px 0 0 #3b82f6}
        .sidebar-link.active i{color:#3b82f6}
        .sidebar-footer{padding:1rem .75rem;border-top:1px solid #e0efff}
        .sidebar-user{display:flex;align-items:center;gap:.7rem;padding:.7rem .85rem;border-radius:10px;background:#f0f7ff}
        .sidebar-user-avatar{width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#3b82f6,#60a5fa);display:flex;align-items:center;justify-content:center;color:#fff;font-size:.85rem;font-weight:700;flex-shrink:0;overflow:hidden}
        .sidebar-user-avatar img{width:100%;height:100%;object-fit:cover}
        .sidebar-user-name{font-size:.85rem;font-weight:600;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .sidebar-user-role{font-size:.72rem;color:#64748b}

        /* MAIN */
        .main-content{margin-left:260px;min-height:100vh;background:#f8faff}
        .topbar{background:#fff;border-bottom:1px solid #e0efff;padding:0 1.5rem;height:64px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:40}
        .page-content{padding:1.75rem 2rem}

        /* CARDS */
        .card{background:#fff;border:1px solid #e0efff;border-radius:14px;padding:1.5rem;box-shadow:0 2px 10px rgba(59,130,246,.05)}
        .card-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;padding-bottom:1rem;border-bottom:1px solid #e0efff}
        .card-title{font-family:'Sora',sans-serif;font-size:1rem;font-weight:700;color:#1e293b}
        .stat-card{background:#fff;border:1px solid #e0efff;border-radius:14px;padding:1.25rem 1.5rem;display:flex;align-items:center;gap:1rem;box-shadow:0 2px 10px rgba(59,130,246,.05)}
        .stat-icon{width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0}
        .stat-value{font-family:'Sora',sans-serif;font-size:1.6rem;font-weight:700;color:#1e293b;line-height:1}
        .stat-label{font-size:.8rem;color:#64748b;margin-top:.2rem}

        /* BADGES */
        .badge{display:inline-flex;align-items:center;padding:.2rem .65rem;border-radius:50px;font-size:.72rem;font-weight:600}
        .badge-blue{background:#dbeafe;color:#1d4ed8}
        .badge-green{background:#d1fae5;color:#065f46}
        .badge-red{background:#fee2e2;color:#991b1b}
        .badge-yellow{background:#fef3c7;color:#92400e}
        .badge-gray{background:#f1f5f9;color:#475569}

        /* TABLE */
        .table-wrapper{overflow-x:auto;border-radius:12px;border:1px solid #e0efff}
        table.data-table{width:100%;border-collapse:collapse}
        table.data-table thead th{background:#f0f7ff;padding:.85rem 1rem;text-align:left;font-size:.78rem;font-weight:700;color:#374151;text-transform:uppercase;letter-spacing:.06em;border-bottom:1px solid #e0efff}
        table.data-table tbody td{padding:.85rem 1rem;font-size:.88rem;color:#374151;border-bottom:1px solid #f0f4ff;vertical-align:middle}
        table.data-table tbody tr:last-child td{border-bottom:none}
        table.data-table tbody tr:hover{background:#f8faff}

        /* ALERTS */
        .alert{padding:.85rem 1.1rem;border-radius:10px;font-size:.88rem;display:flex;align-items:flex-start;gap:.6rem;margin-bottom:1rem}
        .alert-success{background:#d1fae5;color:#065f46;border:1px solid #a7f3d0}
        .alert-danger{background:#fee2e2;color:#991b1b;border:1px solid #fca5a5}
        .alert-info{background:#dbeafe;color:#1e40af;border:1px solid #93c5fd}
        .alert-warning{background:#fef3c7;color:#92400e;border:1px solid #fde68a}

        /* TOGGLE */
        .toggle-switch{position:relative;display:inline-flex;align-items:center;cursor:pointer;gap:.6rem;font-size:.88rem;color:#374151}
        .toggle-switch input{display:none}
        .toggle-track{width:44px;height:24px;background:#cbd5e1;border-radius:50px;transition:background .2s;position:relative;flex-shrink:0}
        .toggle-track::after{content:'';position:absolute;width:18px;height:18px;background:#fff;border-radius:50%;top:3px;left:3px;transition:transform .2s;box-shadow:0 1px 4px rgba(0,0,0,.2)}
        .toggle-switch input:checked+.toggle-track{background:#3b82f6}
        .toggle-switch input:checked+.toggle-track::after{transform:translateX(20px)}

        /* LINK CARDS (public page) */
        .link-card-item{display:flex;align-items:center;gap:.75rem;padding:.9rem 1.2rem;border-radius:14px;background:#fff;border:1.5px solid #e0efff;text-decoration:none;color:#1e293b;font-weight:600;font-size:.95rem;transition:all .2s ease;box-shadow:0 2px 8px rgba(59,130,246,.06);margin-bottom:.9rem;cursor:pointer}
        .link-card-item:hover{border-color:#93c5fd;box-shadow:0 4px 16px rgba(59,130,246,.15);transform:translateY(-2px)}
        .link-card-icon{width:38px;height:38px;border-radius:10px;background:#eff6ff;display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0}

        /* DRAG */
        .sortable-ghost{opacity:.4;background:#eff6ff;border:2px dashed #3b82f6}
        .drag-handle{cursor:grab;color:#94a3b8}
        .drag-handle:active{cursor:grabbing}

        @keyframes fadeIn{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}
        .fade-in{animation:fadeIn .3s ease}

        @media(max-width:768px){
            .sidebar{transform:translateX(-100%);transition:transform .3s ease}
            .sidebar.open{transform:translateX(0)}
            .main-content{margin-left:0}
            .page-content{padding:1.25rem 1rem}
        }
        ::-webkit-scrollbar{width:6px;height:6px}
        ::-webkit-scrollbar-thumb{background:#bfdbfe;border-radius:3px}
    </style>
    @stack('styles')
</head>
<body>
@yield('content')

@if(session('success'))
<script>document.addEventListener('DOMContentLoaded',function(){Swal.fire({icon:'success',title:'Berhasil!',text:'{{ addslashes(session('success')) }}',confirmButtonColor:'#3b82f6',timer:3000,timerProgressBar:true})});</script>
@endif
@if(session('error'))
<script>document.addEventListener('DOMContentLoaded',function(){Swal.fire({icon:'error',title:'Gagal!',text:'{{ addslashes(session('error')) }}',confirmButtonColor:'#ef4444'})});</script>
@endif

@stack('scripts')
</body>
</html>
