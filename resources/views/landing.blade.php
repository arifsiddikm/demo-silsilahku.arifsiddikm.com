<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SilsilahKu – Pohon Keluarga Digital</title>
    <meta name="description" content="Buat, simpan, dan bagikan silsilah keluarga Anda secara digital. Mudah, indah, dan abadi.">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *{box-sizing:border-box;margin:0;padding:0;scroll-behavior:smooth !important;}
        body{font-family:'Plus Jakarta Sans',sans-serif;color:#1e293b;overflow-x:hidden;}
        h1,h2,h3{font-family:'Playfair Display',serif;}

        /* NAVBAR */
        .navbar{position:fixed;top:0;left:0;right:0;z-index:100;padding:15px 0;transition:all 0.3s;}
        .navbar.scrolled{background:rgba(255,255,255,0.93);backdrop-filter:blur(20px);box-shadow:0 1px 18px rgba(0,0,0,0.08);padding:11px 0;}
        .nav-inner{max-width:1200px;margin:0 auto;padding:0 24px;display:flex;align-items:center;justify-content:space-between;}
        .nav-logo{display:flex;align-items:center;gap:9px;text-decoration:none;}
        .nav-logo img{width:34px;}
        .nav-logo span{font-family:'Playfair Display',serif;font-size:1.35rem;font-weight:700;background:linear-gradient(135deg,#2563eb,#ec4899);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;}
        .nav-links{display:flex;align-items:center;gap:6px;}
        .nav-link{padding:7px 14px;border-radius:7px;text-decoration:none;font-size:0.865rem;font-weight:500;color:#fff;transition:all 0.2s;}
        .navbar.scrolled .nav-link{color:#374151;}
        .nav-link:hover{background:rgba(255,255,255,0.15);}
        .navbar.scrolled .nav-link:hover{background:#f1f5f9;}
        .nav-btn{padding:8px 20px;border-radius:9px;text-decoration:none;font-size:0.865rem;font-weight:600;transition:all 0.2s;white-space:nowrap;}
        .nav-btn-outline{border:1.5px solid rgba(255,255,255,0.65);color:#fff;}
        .navbar.scrolled .nav-btn-outline{border-color:#d1d5db;color:#374151;}
        .nav-btn-fill{background:linear-gradient(135deg,#2563eb,#ec4899);color:#fff;box-shadow:0 2px 10px rgba(37,99,235,0.28);}
        .nav-btn-fill:hover{box-shadow:0 4px 18px rgba(37,99,235,0.38);transform:translateY(-1px);}
        .nav-btn-dashboard{background:linear-gradient(135deg,#2563eb,#ec4899);color:#fff;box-shadow:0 2px 10px rgba(37,99,235,0.28);display:flex;align-items:center;gap:7px;}
        .nav-btn-dashboard:hover{box-shadow:0 4px 18px rgba(37,99,235,0.38);transform:translateY(-1px);}

        /* HERO */
        .hero{min-height:100vh;position:relative;display:flex;align-items:center;overflow:hidden;}
        .hero-bg{position:absolute;inset:0;background-image:url('https://images.unsplash.com/photo-1529156069898-49953e39b3ac?w=1600&q=80');background-size:cover;background-position:center;}
        .hero-overlay{position:absolute;inset:0;background:linear-gradient(135deg,rgba(30,58,138,0.84) 0%,rgba(29,78,216,0.72) 40%,rgba(219,39,119,0.65) 100%);}
        .hero-grid{position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,0.05) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.05) 1px,transparent 1px);background-size:60px 60px;}
        .hero-content{position:relative;z-index:2;max-width:1200px;margin:0 auto;padding:120px 24px 80px;display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center;}
        .hero-badge{display:inline-flex;align-items:center;gap:7px;background:rgba(255,255,255,0.14);backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,0.22);border-radius:100px;padding:5px 15px;font-size:0.78rem;font-weight:600;color:#fff;margin-bottom:18px;}
        .hero-title{font-family:'Playfair Display',serif;font-size:clamp(2rem,3.8vw,3.4rem);font-weight:700;color:#fff;line-height:1.2;margin-bottom:18px;}
        .hero-title em{font-style:italic;background:linear-gradient(135deg,#fbcfe8,#fce7f3);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;}
        .hero-desc{font-size:1rem;color:rgba(255,255,255,0.83);line-height:1.7;margin-bottom:28px;}
        .hero-actions{display:flex;gap:12px;flex-wrap:wrap;}
        .hero-btn-primary{padding:13px 28px;border-radius:11px;text-decoration:none;font-size:0.95rem;font-weight:700;color:#fff;background:linear-gradient(135deg,#ec4899,#db2777);box-shadow:0 4px 18px rgba(236,72,153,0.38);transition:all 0.2s;}
        .hero-btn-primary:hover{transform:translateY(-2px);box-shadow:0 8px 26px rgba(236,72,153,0.48);}
        .hero-btn-secondary{padding:13px 28px;border-radius:11px;text-decoration:none;font-size:0.95rem;font-weight:600;color:#fff;background:rgba(255,255,255,0.14);border:1.5px solid rgba(255,255,255,0.38);backdrop-filter:blur(10px);transition:all 0.2s;}
        .hero-btn-secondary:hover{background:rgba(255,255,255,0.24);}
        .hero-card{background:rgba(255,255,255,0.11);backdrop-filter:blur(16px);border:1px solid rgba(255,255,255,0.22);border-radius:18px;padding:20px 22px;color:#fff;animation:float 4s ease-in-out infinite;}
        .hero-card-main{margin-bottom:14px;}
        .hero-card-small{max-width:200px;font-size:0.84rem;animation-delay:1s;animation-duration:3.5s;margin-left:auto;}
        @keyframes float{0%,100%{transform:translateY(0);}50%{transform:translateY(-9px);}}
        .tree-row{display:flex;gap:10px;}
        .tree-node{display:flex;align-items:center;gap:5px;background:rgba(255,255,255,0.14);border-radius:28px;padding:5px 12px;font-size:0.75rem;font-weight:600;}
        .dot{width:7px;height:7px;border-radius:50%;}
        .tree-connector{width:1px;height:18px;background:rgba(255,255,255,0.28);}

        /* STATS BAR */
        .stats-bar{background:linear-gradient(135deg,#1e3a8a,#2563eb);padding:24px 0;}
        .stats-inner{max-width:1200px;margin:0 auto;padding:0 24px;display:grid;grid-template-columns:repeat(3,1fr);}
        .stat-item{text-align:center;padding:0 24px;border-right:1px solid rgba(255,255,255,0.14);}
        .stat-item:last-child{border-right:none;}
        .stat-num{font-family:'Playfair Display',serif;font-size:2.1rem;font-weight:700;color:#fff;}
        .stat-lbl{font-size:0.83rem;color:rgba(255,255,255,0.68);margin-top:3px;}

        /* SECTION */
        .section{padding:88px 0;}
        .section-inner{max-width:1200px;margin:0 auto;padding:0 24px;}
        .section-badge{display:inline-block;background:linear-gradient(135deg,#dbeafe,#fce7f3);color:#2563eb;padding:4px 15px;border-radius:100px;font-size:0.75rem;font-weight:700;letter-spacing:0.5px;text-transform:uppercase;margin-bottom:12px;}
        .section-title{font-family:'Playfair Display',serif;font-size:clamp(1.75rem,3vw,2.4rem);font-weight:700;color:#1e293b;line-height:1.25;margin-bottom:14px;}
        .section-title span{background:linear-gradient(135deg,#2563eb,#ec4899);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;}
        .section-desc{font-size:0.95rem;color:#64748b;line-height:1.7;max-width:520px;}

        /* ══ HOW IT WORKS ══ */
        .how-grid{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:start;}
        .steps-list{display:flex;flex-direction:column;gap:0;}
        .step-item{display:flex;gap:18px;padding:18px 0;cursor:pointer;border-radius:12px;transition:all 0.2s;position:relative;}
        .step-item::before{content:'';position:absolute;left:19px;top:52px;bottom:-18px;width:2px;background:linear-gradient(to bottom,#3b82f6,transparent);}
        .step-item:last-child::before{display:none;}
        .step-dot{width:40px;height:40px;border-radius:50%;background:#e2e8f0;display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0;transition:all 0.3s;z-index:1;}
        .step-item.active .step-dot{background:linear-gradient(135deg,#2563eb,#ec4899);box-shadow:0 4px 16px rgba(37,99,235,0.3);}
        .step-item.active .step-dot i{color:#fff;}
        .step-dot i{color:#94a3b8;font-size:0.9rem;}
        .step-body{}
        .step-num{font-size:0.68rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#ec4899;margin-bottom:3px;}
        .step-title{font-size:0.95rem;font-weight:700;color:#1e293b;margin-bottom:4px;}
        .step-item.active .step-title{color:#2563eb;}
        .step-desc{font-size:0.83rem;color:#94a3b8;line-height:1.55;}
        .step-item.active .step-desc{color:#64748b;}

        /* Preview card right side */
        .preview-wrap{position:sticky;top:90px;}
        .preview-card{background:#fff;border-radius:22px;border:1px solid #e2e8f0;box-shadow:0 8px 40px rgba(0,0,0,0.09);overflow:hidden;transition:all 0.4s;}
        .preview-header{padding:16px 20px;background:linear-gradient(135deg,#1e3a8a,#2563eb);color:#fff;display:flex;align-items:center;justify-content:space-between;}
        .preview-header-title{font-size:0.82rem;font-weight:700;display:flex;align-items:center;gap:8px;}
        .preview-live{background:rgba(255,255,255,0.2);padding:3px 10px;border-radius:100px;font-size:0.68rem;font-weight:700;border:1px solid rgba(255,255,255,0.3);}
        .preview-body{padding:20px;}

        /* Step previews */
        .step-preview{display:none;}
        .step-preview.active{display:block;animation:fadeSlide 0.35s ease;}
        @keyframes fadeSlide{from{opacity:0;transform:translateY(8px);}to{opacity:1;transform:translateY(0);}}

        /* form mockup */
        .mock-field{background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:8px;padding:9px 12px;font-size:0.8rem;color:#94a3b8;margin-bottom:8px;}
        .mock-field.filled{color:#1e293b;background:#fff;}
        .mock-label{font-size:0.72rem;font-weight:600;color:#374151;margin-bottom:4px;}
        .mock-btn{width:100%;padding:10px;background:linear-gradient(135deg,#ec4899,#db2777);color:#fff;border-radius:9px;text-align:center;font-size:0.82rem;font-weight:700;margin-top:10px;}

        /* tree mockup */
        .tree-mock{padding:10px 0;}
        .tm-node{display:flex;align-items:center;gap:8px;background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:10px;padding:8px 12px;margin-bottom:6px;}
        .tm-avatar{width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:0.72rem;font-weight:700;flex-shrink:0;}
        .tm-info .tm-name{font-size:0.78rem;font-weight:700;color:#1e293b;}
        .tm-info .tm-role{font-size:0.65rem;color:#94a3b8;}
        .tm-line{width:2px;height:20px;background:linear-gradient(to bottom,#3b82f6,#ec4899);margin:0 auto 6px;margin-left:28px;}
        .tm-row{display:flex;gap:8px;}
        .tm-connector{background:#eff6ff;border:1.5px solid #dbeafe;}

        /* share mockup */
        .share-code{background:linear-gradient(135deg,#1e3a8a,#2563eb);color:#fff;border-radius:12px;padding:18px;text-align:center;margin-bottom:14px;}
        .share-code-val{font-size:2rem;font-weight:700;letter-spacing:8px;margin-bottom:4px;}
        .share-code-lbl{font-size:0.72rem;opacity:0.7;}
        .share-channels{display:flex;gap:8px;}
        .share-ch{flex:1;padding:9px 0;border-radius:9px;text-align:center;font-size:0.75rem;font-weight:600;}

        /* dashboard mockup */
        .dash-stat{background:#f8fafc;border-radius:10px;padding:12px;margin-bottom:10px;}
        .dash-stats-row{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px;}
        .dash-stat-item{background:#fff;border:1px solid #e2e8f0;border-radius:9px;padding:10px;text-align:center;}
        .dash-stat-val{font-size:1.3rem;font-weight:700;color:#2563eb;}
        .dash-stat-lbl{font-size:0.7rem;color:#94a3b8;}
        .dash-row{display:flex;align-items:center;justify-content:space-between;padding:7px 0;border-bottom:1px solid #f1f5f9;font-size:0.78rem;}
        .dash-avatar{width:24px;height:24px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:0.65rem;font-weight:700;color:#fff;flex-shrink:0;}
        .dash-export-btn{background:linear-gradient(135deg,#22c55e,#16a34a);color:#fff;border-radius:8px;padding:9px 0;text-align:center;font-size:0.8rem;font-weight:700;margin-top:10px;display:flex;align-items:center;justify-content:center;gap:7px;}

        /* FEATURES */
        .features-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;}
        .feat-card{background:#fff;border-radius:18px;padding:24px 20px;border:1px solid #e2e8f0;box-shadow:0 2px 10px rgba(0,0,0,0.04);transition:all 0.28s;}
        .feat-card:hover{transform:translateY(-4px);box-shadow:0 10px 30px rgba(0,0,0,0.09);}
        .feat-icon{width:48px;height:48px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;margin-bottom:14px;}
        .feat-title{font-size:0.95rem;font-weight:700;color:#1e293b;margin-bottom:7px;}
        .feat-desc{font-size:0.83rem;color:#64748b;line-height:1.6;}

        /* TESTIMONIALS */
        .testi-bg{background:linear-gradient(135deg,#f8faff 0%,#fdf2f8 100%);}
        .testi-track-wrap{overflow:hidden;padding:4px 0;}
        .testi-track{display:flex;gap:18px;animation:scroll-left 30s linear infinite;width:max-content;}
        .testi-track:hover{animation-play-state:paused;}
        @keyframes scroll-left{0%{transform:translateX(0);}100%{transform:translateX(-50%);}}
        .testi-card{background:#fff;border-radius:18px;padding:22px 24px;width:300px;flex-shrink:0;border:1px solid #e2e8f0;box-shadow:0 2px 10px rgba(0,0,0,0.04);}
        .testi-stars{color:#fbbf24;font-size:0.8rem;margin-bottom:10px;}
        .testi-msg{font-size:0.875rem;color:#374151;line-height:1.63;margin-bottom:14px;font-style:italic;}
        .testi-author{display:flex;align-items:center;gap:9px;}
        .testi-av{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#dbeafe,#fce7f3);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.85rem;color:#2563eb;}
        .testi-name{font-weight:600;font-size:0.84rem;color:#1e293b;}

        /* CTA */
        .cta-sec{background:linear-gradient(135deg,#1e3a8a 0%,#1d4ed8 50%,#db2777 100%);position:relative;overflow:hidden;}
        .cta-sec::before{content:'';position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,0.04) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.04) 1px,transparent 1px);background-size:50px 50px;}
        .cta-inner{position:relative;z-index:1;max-width:680px;margin:0 auto;padding:88px 24px;text-align:center;}
        .cta-title{font-family:'Playfair Display',serif;font-size:clamp(1.9rem,3.5vw,2.8rem);font-weight:700;color:#fff;margin-bottom:14px;}
        .cta-desc{font-size:1rem;color:rgba(255,255,255,0.78);margin-bottom:32px;line-height:1.68;}
        .cta-btn{display:inline-flex;align-items:center;gap:9px;padding:15px 36px;border-radius:13px;background:#fff;color:#1d4ed8;font-size:1rem;font-weight:700;text-decoration:none;box-shadow:0 4px 22px rgba(0,0,0,0.18);transition:all 0.2s;}
        .cta-btn:hover{transform:translateY(-2px);box-shadow:0 8px 30px rgba(0,0,0,0.22);}

        /* FOOTER */
        footer{background:#0f172a;color:rgba(255,255,255,0.65);padding:44px 0 24px;}
        .footer-inner{max-width:1200px;margin:0 auto;padding:0 24px;}
        .footer-top{display:grid;grid-template-columns:2fr 1fr 1fr;gap:44px;margin-bottom:36px;}
        .footer-logo{display:flex;align-items:center;gap:9px;margin-bottom:10px;}
        .footer-logo img{width:30px;}
        .footer-logo span{font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:700;color:#fff;}
        .footer-brand-desc{font-size:0.84rem;line-height:1.7;color:rgba(255,255,255,0.5);}
        .footer-col-title{font-weight:700;color:#fff;font-size:0.84rem;margin-bottom:14px;}
        .footer-link{display:block;font-size:0.8rem;color:rgba(255,255,255,0.52);text-decoration:none;margin-bottom:9px;transition:color 0.2s;}
        .footer-link:hover{color:#fff;}
        .footer-bottom{border-top:1px solid rgba(255,255,255,0.07);padding-top:22px;display:flex;align-items:center;justify-content:space-between;font-size:0.77rem;}

        /* AOS */
        .aos-up{opacity:0;transform:translateY(22px);transition:all 0.55s;}
        .aos-up.visible{opacity:1;transform:translateY(0);}

        @media(max-width:768px){
            .hero-content,.how-grid,.features-grid,.stats-inner,.footer-top{grid-template-columns:1fr;}
            .hero-visual,.preview-wrap{display:none;}
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar" id="navbar">
    <div class="nav-inner">
        <a href="{{ route('landing') }}" class="nav-logo">
            <img src="{{ asset('images/logo.svg') }}" alt="SilsilahKu">
            <span>SilsilahKu</span>
        </a>
        <div class="nav-links">
            <a href="#fitur" class="nav-link">Fitur</a>
            <a href="#cara-kerja" class="nav-link">Cara Kerja</a>
            <a href="#testimoni" class="nav-link">Testimoni</a>

            @auth
                {{-- Sudah login: tampilkan tombol Dashboard --}}
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="nav-btn nav-btn-dashboard" style="margin-left:10px;">
                        <i class="fas fa-chart-pie"></i> Admin Panel
                    </a>
                @else
                    <a href="{{ route('client.dashboard') }}" class="nav-btn nav-btn-dashboard" style="margin-left:10px;">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                @endif
            @else
                {{-- Belum login --}}
                <a href="{{ route('login') }}" class="nav-btn nav-btn-outline" style="margin-left:8px;">Masuk</a>
                <a href="{{ route('register') }}" class="nav-btn nav-btn-fill">Daftar Gratis</a>
            @endauth
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-bg"></div><div class="hero-overlay"></div><div class="hero-grid"></div>
    <div class="hero-content">
        <div>
            <div class="hero-badge"><i class="fas fa-star" style="color:#fbbf24;font-size:0.65rem;"></i> Platform Silsilah #1 di Indonesia</div>
            <h1 class="hero-title">Simpan <em>Warisan</em> Keluarga untuk Generasi Mendatang</h1>
            <p class="hero-desc">Buat pohon keluarga yang indah, dokumentasikan cerita setiap anggota, dan bagikan kenangan berharga dengan mudah.</p>
            <div class="hero-actions">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('client.dashboard') }}" class="hero-btn-primary">
                        <i class="fas fa-home"></i> Ke Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="hero-btn-primary"><i class="fas fa-seedling"></i> Mulai Gratis</a>
                    <a href="#cara-kerja" class="hero-btn-secondary"><i class="fas fa-play-circle"></i> Lihat Cara Kerja</a>
                @endauth
            </div>
        </div>
        <div class="hero-visual">
            <div class="hero-card hero-card-main">
                <div style="font-size:0.72rem;color:rgba(255,255,255,0.6);margin-bottom:12px;font-weight:600;text-transform:uppercase;letter-spacing:1px;">Pohon Keluarga Anda</div>
                <div style="display:flex;flex-direction:column;align-items:center;gap:6px;">
                    <div class="tree-node"><div class="dot" style="background:#fbbf24;"></div> Kakek & Nenek</div>
                    <div class="tree-connector"></div>
                    <div class="tree-row"><div class="tree-node"><div class="dot" style="background:#60a5fa;"></div> Ayah</div><div class="tree-node"><div class="dot" style="background:#f472b6;"></div> Ibu</div></div>
                    <div class="tree-connector"></div>
                    <div class="tree-row"><div class="tree-node"><div class="dot" style="background:#34d399;"></div> Saya</div><div class="tree-node"><div class="dot" style="background:#a78bfa;"></div> Adik</div></div>
                </div>
            </div>
            <div class="hero-card hero-card-small">
                <div style="display:flex;align-items:center;gap:8px;">
                    <div style="width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,#fbcfe8,#dbeafe);display:flex;align-items:center;justify-content:center;color:#2563eb;font-weight:700;font-size:0.75rem;">A</div>
                    <div><div style="font-weight:700;font-size:0.82rem;">Anggota baru!</div><div style="font-size:0.68rem;opacity:0.7;">Ahmad Fauzi ditambahkan</div></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STATS BAR -->
<div class="stats-bar">
    <div class="stats-inner">
        <div class="stat-item"><div class="stat-num">{{ number_format($stats['total_users']) }}+</div><div class="stat-lbl"><i class="fas fa-users" style="margin-right:4px;opacity:0.7;"></i> Pengguna Terdaftar</div></div>
        <div class="stat-item"><div class="stat-num">{{ number_format($stats['total_families']) }}+</div><div class="stat-lbl"><i class="fas fa-sitemap" style="margin-right:4px;opacity:0.7;"></i> Silsilah Dibuat</div></div>
        <div class="stat-item"><div class="stat-num">{{ number_format($stats['total_members']) }}+</div><div class="stat-lbl"><i class="fas fa-heart" style="margin-right:4px;opacity:0.7;"></i> Anggota Keluarga</div></div>
    </div>
</div>

<!-- HOW IT WORKS (Interactive) -->
<section class="section" id="cara-kerja" style="background:#fafbfc;">
    <div class="section-inner">
        <div style="text-align:center;max-width:520px;margin:0 auto 52px;">
            <div class="section-badge">Cara Kerja</div>
            <h2 class="section-title" style="text-align:center;">Mudah & <span>Menyenangkan!</span></h2>
            <p class="section-desc" style="margin:0 auto;">Dari buat silsilah sampai lihat hasilnya — simpel, cepat, dan seru.</p>
        </div>
        <div class="how-grid">
            <!-- Steps list -->
            <div class="steps-list">
                <div class="step-item active" onclick="setStep(0)">
                    <div class="step-dot"><i class="fas fa-user-plus"></i></div>
                    <div class="step-body">
                        <div class="step-num">Langkah 1</div>
                        <div class="step-title">Daftar & Masuk Akun</div>
                        <div class="step-desc">Buat akun gratis dalam hitungan detik, tidak perlu kartu kredit.</div>
                    </div>
                </div>
                <div class="step-item" onclick="setStep(1)">
                    <div class="step-dot"><i class="fas fa-folder-plus"></i></div>
                    <div class="step-body">
                        <div class="step-num">Langkah 2</div>
                        <div class="step-title">Buat Silsilah Keluarga</div>
                        <div class="step-desc">Tambahkan anggota keluarga dengan foto, profil, dan posisi di diagram pohon.</div>
                    </div>
                </div>
                <div class="step-item" onclick="setStep(2)">
                    <div class="step-dot"><i class="fas fa-project-diagram"></i></div>
                    <div class="step-body">
                        <div class="step-num">Langkah 3</div>
                        <div class="step-title">Hubungkan Relasi</div>
                        <div class="step-desc">Drag-drop node, sambungkan relasi orang tua, pasangan, dan saudara dengan garis.</div>
                    </div>
                </div>
                <div class="step-item" onclick="setStep(3)">
                    <div class="step-dot"><i class="fas fa-file-pdf"></i></div>
                    <div class="step-body">
                        <div class="step-num">Langkah 4</div>
                        <div class="step-title">Pantau & Cetak PDF</div>
                        <div class="step-desc">Lihat ringkasan silsilah di dashboard dan ekspor ke PDF landscape berkualitas tinggi.</div>
                    </div>
                </div>
            </div>

            <!-- Preview card -->
            <div class="preview-wrap">
                <div class="preview-card">
                    <div class="preview-header">
                        <div class="preview-header-title"><i class="fas fa-eye" style="opacity:0.8;"></i> <span id="preview-title">Preview: Registrasi</span></div>
                        <div class="preview-live">LIVE</div>
                    </div>
                    <div class="preview-body">
                        <!-- Step 0: Register -->
                        <div class="step-preview active" id="preview-0">
                            <div style="text-align:center;margin-bottom:16px;">
                                <div style="font-family:'Playfair Display',serif;font-size:1.05rem;font-weight:700;color:#1e293b;margin-bottom:3px;">Buat Akun Gratis</div>
                                <div style="font-size:0.75rem;color:#94a3b8;">Bergabung ribuan keluarga Indonesia</div>
                            </div>
                            <div><div class="mock-label">Nama Lengkap</div><div class="mock-field filled">Ahmad Fauzi</div></div>
                            <div><div class="mock-label">Email</div><div class="mock-field filled">ahmad@email.com</div></div>
                            <div><div class="mock-label">Password</div><div class="mock-field">••••••••</div></div>
                            <div class="mock-btn"><i class="fas fa-user-plus" style="margin-right:6px;"></i> Daftar Sekarang</div>
                            <div style="text-align:center;margin-top:12px;font-size:0.72rem;color:#94a3b8;">Gratis selamanya · Tanpa kartu kredit</div>
                        </div>

                        <!-- Step 1: Add member -->
                        <div class="step-preview" id="preview-1">
                            <div style="margin-bottom:14px;">
                                <div style="font-family:'Playfair Display',serif;font-size:0.95rem;font-weight:700;color:#1e293b;margin-bottom:8px;">Keluarga Besar Ahmad</div>
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px;">
                                    <div><div class="mock-label">Nama</div><div class="mock-field filled">H. Ahmad Fauzi</div></div>
                                    <div><div class="mock-label">Jenis Kelamin</div><div class="mock-field filled">Laki-laki</div></div>
                                </div>
                                <div><div class="mock-label">Pekerjaan</div><div class="mock-field filled">Pengusaha</div></div>
                                <div><div class="mock-label">Tanggal Lahir</div><div class="mock-field filled">15 Maret 1955</div></div>
                            </div>
                            <div class="mock-btn" style="background:linear-gradient(135deg,#22c55e,#16a34a);"><i class="fas fa-user-plus" style="margin-right:6px;"></i> Tambah Anggota</div>
                        </div>

                        <!-- Step 2: Tree diagram -->
                        <div class="step-preview" id="preview-2">
                            <div style="margin-bottom:10px;font-size:0.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;">Diagram Pohon</div>
                            <div class="tree-mock">
                                <div class="tm-node">
                                    <div class="tm-avatar" style="background:linear-gradient(135deg,#dbeafe,#bfdbfe);color:#2563eb;">H</div>
                                    <div class="tm-info"><div class="tm-name">H. Ahmad Fauzi</div><div class="tm-role">Kakek – Pengusaha</div></div>
                                </div>
                                <div class="tm-line"></div>
                                <div class="tm-row">
                                    <div class="tm-node tm-connector" style="flex:1;">
                                        <div class="tm-avatar" style="background:linear-gradient(135deg,#dbeafe,#bfdbfe);color:#2563eb;">B</div>
                                        <div class="tm-info"><div class="tm-name">Budi</div><div class="tm-role">Ayah</div></div>
                                    </div>
                                    <div class="tm-node tm-connector" style="flex:1;">
                                        <div class="tm-avatar" style="background:linear-gradient(135deg,#fce7f3,#fbcfe8);color:#ec4899;">S</div>
                                        <div class="tm-info"><div class="tm-name">Sari</div><div class="tm-role">Paman</div></div>
                                    </div>
                                </div>
                                <div style="background:#eff6ff;border:1.5px dashed #bfdbfe;border-radius:8px;padding:7px 10px;margin-top:8px;font-size:0.72rem;color:#2563eb;text-align:center;">
                                    <i class="fas fa-arrows-alt" style="margin-right:4px;"></i> Drag node untuk atur posisi
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Dashboard -->
                        <div class="step-preview" id="preview-3">
                            <div class="dash-stats-row">
                                <div class="dash-stat-item"><div class="dash-stat-val">{{ $stats['total_members'] ?: 12 }}</div><div class="dash-stat-lbl">Total Anggota</div></div>
                                <div class="dash-stat-item"><div class="dash-stat-val" style="color:#ec4899;">{{ $stats['total_families'] ?: 3 }}</div><div class="dash-stat-lbl">Silsilah</div></div>
                            </div>
                            <div style="font-size:0.72rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px;">Anggota Terbaru</div>
                            <div class="dash-row"><div style="display:flex;align-items:center;gap:7px;"><div class="dash-avatar" style="background:#3b82f6;">B</div>Budi Santoso</div><span class="badge" style="background:#dcfce7;color:#15803d;font-size:0.65rem;">Ayah</span></div>
                            <div class="dash-row"><div style="display:flex;align-items:center;gap:7px;"><div class="dash-avatar" style="background:#ec4899;">S</div>Sri Wahyuni</div><span class="badge" style="background:#fce7f3;color:#be185d;font-size:0.65rem;">Ibu</span></div>
                            <div class="dash-row" style="border:none;"><div style="display:flex;align-items:center;gap:7px;"><div class="dash-avatar" style="background:#22c55e;">F</div>Fajar Santoso</div><span class="badge" style="background:#dbeafe;color:#1d4ed8;font-size:0.65rem;">Anak</span></div>
                            <div class="dash-export-btn"><i class="fas fa-file-pdf"></i> Export PDF Landscape</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section class="section" id="fitur">
    <div class="section-inner">
        <div style="text-align:center;max-width:520px;margin:0 auto 48px;">
            <div class="section-badge">Fitur Unggulan</div>
            <h2 class="section-title" style="text-align:center;">Semua yang Anda Butuhkan untuk <span>Silsilah Digital</span></h2>
        </div>
        <div class="features-grid">
            <div class="feat-card aos-up">
                <div class="feat-icon" style="background:linear-gradient(135deg,#dbeafe,#eff6ff);"><i class="fas fa-project-diagram" style="color:#2563eb;"></i></div>
                <div class="feat-title">Diagram Pohon Interaktif</div>
                <div class="feat-desc">Visualisasikan silsilah dalam diagram yang bisa di-drag. Hubungkan relasi dengan garis berwarna.</div>
            </div>
            <div class="feat-card aos-up" style="transition-delay:0.1s">
                <div class="feat-icon" style="background:linear-gradient(135deg,#fce7f3,#fdf2f8);"><i class="fas fa-camera" style="color:#ec4899;"></i></div>
                <div class="feat-title">Upload Foto Anggota</div>
                <div class="feat-desc">Tambahkan foto untuk setiap anggota keluarga agar silsilah semakin personal.</div>
            </div>
            <div class="feat-card aos-up" style="transition-delay:0.2s">
                <div class="feat-icon" style="background:linear-gradient(135deg,#dcfce7,#f0fdf4);"><i class="fas fa-file-pdf" style="color:#16a34a;"></i></div>
                <div class="feat-title">Export PDF Landscape</div>
                <div class="feat-desc">Cetak silsilah dalam format PDF landscape berkualitas tinggi untuk reuni keluarga.</div>
            </div>
            <div class="feat-card aos-up">
                <div class="feat-icon" style="background:linear-gradient(135deg,#fef9c3,#fefce8);"><i class="fas fa-layer-group" style="color:#ca8a04;"></i></div>
                <div class="feat-title">Multi Silsilah</div>
                <div class="feat-desc">Buat beberapa kelompok silsilah terpisah. Kelola keluarga ayah dan ibu secara terpisah.</div>
            </div>
            <div class="feat-card aos-up" style="transition-delay:0.1s">
                <div class="feat-icon" style="background:linear-gradient(135deg,#ede9fe,#f5f3ff);"><i class="fas fa-edit" style="color:#7c3aed;"></i></div>
                <div class="feat-title">Edit via Popup</div>
                <div class="feat-desc">Edit profil setiap anggota langsung dari popup tanpa berpindah halaman.</div>
            </div>
            <div class="feat-card aos-up" style="transition-delay:0.2s">
                <div class="feat-icon" style="background:linear-gradient(135deg,#fee2e2,#fef2f2);"><i class="fas fa-shield-alt" style="color:#dc2626;"></i></div>
                <div class="feat-title">Data Aman & Private</div>
                <div class="feat-desc">Setiap silsilah hanya bisa diakses oleh pemilik akun. Privasi Anda adalah prioritas kami.</div>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="section testi-bg" id="testimoni" style="padding-bottom:72px;">
    <div class="section-inner" style="margin-bottom:36px;">
        <div style="text-align:center;max-width:480px;margin:0 auto;">
            <div class="section-badge">Testimoni</div>
            <h2 class="section-title" style="text-align:center;">Kata Mereka tentang <span>SilsilahKu</span></h2>
        </div>
    </div>
    <div class="testi-track-wrap">
        <div class="testi-track">
            @foreach($testimonials as $t)
            <div class="testi-card">
                <div class="testi-stars">@for($i=0;$i<$t->rating;$i++)<i class="fas fa-star"></i>@endfor</div>
                <p class="testi-msg">"{{ $t->message }}"</p>
                <div class="testi-author"><div class="testi-av">{{ strtoupper(substr($t->name,0,1)) }}</div><div class="testi-name">{{ $t->name }}</div></div>
            </div>
            @endforeach
            @foreach($testimonials as $t)
            <div class="testi-card">
                <div class="testi-stars">@for($i=0;$i<$t->rating;$i++)<i class="fas fa-star"></i>@endfor</div>
                <p class="testi-msg">"{{ $t->message }}"</p>
                <div class="testi-author"><div class="testi-av">{{ strtoupper(substr($t->name,0,1)) }}</div><div class="testi-name">{{ $t->name }}</div></div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-sec">
    <div class="cta-inner">
        <div style="display:inline-block;background:rgba(255,255,255,0.13);border:1px solid rgba(255,255,255,0.22);border-radius:100px;padding:4px 15px;font-size:0.75rem;font-weight:700;color:#fff;letter-spacing:0.5px;text-transform:uppercase;margin-bottom:16px;">Mulai Gratis</div>
        <h2 class="cta-title">Abadikan Cerita Keluarga Anda Hari Ini</h2>
        <p class="cta-desc">Bergabung bersama ribuan keluarga Indonesia yang sudah mendokumentasikan silsilah mereka.</p>
        @auth
            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('client.dashboard') }}" class="cta-btn">
                <i class="fas fa-home" style="color:#ec4899;"></i> Ke Dashboard Saya
            </a>
        @else
            <a href="{{ route('register') }}" class="cta-btn">
                <i class="fas fa-seedling" style="color:#ec4899;"></i> Daftar Gratis Sekarang
            </a>
        @endauth
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="footer-inner">
        <div class="footer-top">
            <div>
                <div class="footer-logo"><img src="{{ asset('images/logo.svg') }}" alt="SilsilahKu"><span>SilsilahKu</span></div>
                <p class="footer-brand-desc">Platform silsilah keluarga digital terpercaya. Abadikan kenangan untuk generasi mendatang.</p>
            </div>
            <div>
                <div class="footer-col-title">Navigasi</div>
                <a href="{{ route('landing') }}" class="footer-link">Beranda</a>
                <a href="#fitur" class="footer-link">Fitur</a>
                <a href="#cara-kerja" class="footer-link">Cara Kerja</a>
                <a href="#testimoni" class="footer-link">Testimoni</a>
            </div>
            <div>
                <div class="footer-col-title">Akun</div>
                <a href="{{ route('login') }}" class="footer-link">Masuk</a>
                <a href="{{ route('register') }}" class="footer-link">Daftar Gratis</a>
            </div>
        </div>
        <div class="footer-bottom">
            <div>© {{ date('Y') }} SilsilahKu. Hak cipta dilindungi.</div>
            <div style="display:flex;align-items:center;gap:5px;color:rgba(255,255,255,0.35);font-size:0.75rem;">Dibuat dengan <i class="fas fa-heart" style="color:#ec4899;font-size:0.65rem;margin:0 2px;"></i> di Indonesia</div>
        </div>
    </div>
</footer>

<script>
// Navbar scroll
const navbar=document.getElementById('navbar');
window.addEventListener('scroll',()=>navbar.classList.toggle('scrolled',window.scrollY>40));

// Animate on scroll
const obs=new IntersectionObserver(entries=>entries.forEach(e=>{if(e.isIntersecting)e.target.classList.add('visible');}),{threshold:0.15});
document.querySelectorAll('.aos-up').forEach(el=>obs.observe(el));

// How it works - interactive step switcher
const stepTitles=['Preview: Registrasi','Preview: Tambah Anggota','Preview: Diagram Pohon','Preview: Dashboard & PDF'];
function setStep(i){
    document.querySelectorAll('.step-item').forEach((s,j)=>s.classList.toggle('active',j===i));
    document.querySelectorAll('.step-preview').forEach((p,j)=>p.classList.toggle('active',j===i));
    document.getElementById('preview-title').textContent=stepTitles[i];
}

// Auto advance steps
let currentStep=0;
setInterval(()=>{ currentStep=(currentStep+1)%4; setStep(currentStep); },3500);
</script>
</body>
</html>
