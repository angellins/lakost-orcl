<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lakost — Sistem Manajemen Penyewaan Kos</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&family=Sora:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* ── Reset & Base ─────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        :root {
            --blue-50:  #EFF6FF;
            --blue-100: #DBEAFE;
            --blue-200: #BFDBFE;
            --blue-400: #60A5FA;
            --blue-500: #3B82F6;
            --blue-600: #2563EB;
            --blue-700: #1D4ED8;
            --blue-800: #1E40AF;
            --blue-900: #1E3A8A;
            --sky-400:  #38BDF8;
            --sky-500:  #0EA5E9;
            --white:    #FFFFFF;
            --slate-50: #F8FAFC;
            --slate-100:#F1F5F9;
            --slate-400:#94A3B8;
            --slate-600:#475569;
            --slate-800:#1E293B;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--slate-800);
            background: var(--white);
            overflow-x: hidden;
        }

        h1, h2, h3, h4 { font-family: 'Sora', sans-serif; }

        /* ── Navbar ─────────────────────────────────── */
        .lk-nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            padding: 1rem 0;
            transition: background .3s, box-shadow .3s;
        }
        .lk-nav.scrolled {
            background: rgba(255,255,255,.95);
            backdrop-filter: blur(12px);
            box-shadow: 0 1px 0 rgba(0,0,0,.08);
        }
        .lk-nav .brand {
            font-family: 'Sora', sans-serif;
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--white);
            text-decoration: none;
            letter-spacing: -.5px;
            transition: color .3s;
        }
        .lk-nav.scrolled .brand { color: var(--blue-900); }
        .brand-dot { color: var(--sky-400); }

        .nav-links a {
            color: rgba(255,255,255,.82);
            text-decoration: none;
            font-weight: 500;
            font-size: .9rem;
            transition: color .2s;
        }
        .lk-nav.scrolled .nav-links a { color: var(--slate-600); }
        .nav-links a:hover { color: var(--white); }
        .lk-nav.scrolled .nav-links a:hover { color: var(--blue-700); }

        .btn-nav-login {
            background: var(--white);
            color: var(--blue-700);
            border: none;
            border-radius: 50px;
            padding: .5rem 1.4rem;
            font-weight: 700;
            font-size: .9rem;
            text-decoration: none;
            transition: all .2s;
        }
        .lk-nav.scrolled .btn-nav-login {
            background: var(--blue-700);
            color: var(--white);
        }
        .btn-nav-login:hover { transform: translateY(-1px); box-shadow: 0 4px 16px rgba(29,78,216,.35); }

        /* ── HERO ───────────────────────────────────── */
        .hero {
            min-height: 100vh;
            background: linear-gradient(160deg, var(--blue-900) 0%, var(--blue-700) 45%, #1a6dd4 75%, var(--sky-500) 100%);
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding: 7rem 0 5rem;
        }

        /* Decorative background shapes */
        .hero-blob {
            position: absolute; border-radius: 50%;
            filter: blur(70px); pointer-events: none; opacity: .18;
        }
        .hero-blob-1 { width: 600px; height: 600px; background: #60A5FA; top: -150px; right: -100px; }
        .hero-blob-2 { width: 400px; height: 400px; background: #38BDF8; bottom: -100px; left: -100px; }
        .hero-blob-3 { width: 250px; height: 250px; background: #BFDBFE; top: 40%; left: 38%; }

        /* Dot grid overlay */
        .hero::before {
            content: '';
            position: absolute; inset: 0;
            background-image: radial-gradient(circle, rgba(255,255,255,.07) 1px, transparent 1px);
            background-size: 30px 30px;
            pointer-events: none;
        }

        .hero-content { position: relative; z-index: 2; }

        .hero-badge {
            display: inline-flex; align-items: center; gap: .5rem;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 50px;
            padding: .4rem 1rem;
            font-size: .82rem;
            font-weight: 600;
            color: var(--sky-400);
            margin-bottom: 1.5rem;
            backdrop-filter: blur(8px);
        }
        .hero-badge .dot {
            width: 6px; height: 6px; border-radius: 50%;
            background: var(--sky-400);
            animation: pulse 1.8s ease-in-out infinite;
        }

        .hero h1 {
            font-size: clamp(2.4rem, 5.5vw, 4rem);
            font-weight: 800;
            color: var(--white);
            line-height: 1.15;
            letter-spacing: -.5px;
            margin-bottom: 1.2rem;
        }
        .hero h1 .highlight {
            color: var(--sky-400);
            position: relative;
        }

        .hero-desc {
            font-size: 1.1rem;
            color: rgba(255,255,255,.75);
            line-height: 1.75;
            max-width: 520px;
            margin-bottom: 2.5rem;
        }

        .hero-cta {
            display: flex; gap: 1rem; flex-wrap: wrap; align-items: center;
        }

        .btn-hero-primary {
            display: inline-flex; align-items: center; gap: .5rem;
            background: var(--white);
            color: var(--blue-800);
            border: none; border-radius: 12px;
            padding: .9rem 2rem;
            font-weight: 800; font-size: 1rem;
            text-decoration: none;
            transition: all .25s;
            box-shadow: 0 4px 20px rgba(0,0,0,.15);
        }
        .btn-hero-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(0,0,0,.2);
            color: var(--blue-800);
        }
        .btn-hero-secondary {
            display: inline-flex; align-items: center; gap: .5rem;
            background: rgba(255,255,255,.12);
            border: 1.5px solid rgba(255,255,255,.35);
            color: var(--white);
            border-radius: 12px;
            padding: .9rem 2rem;
            font-weight: 700; font-size: 1rem;
            text-decoration: none;
            backdrop-filter: blur(8px);
            transition: all .25s;
        }
        .btn-hero-secondary:hover {
            background: rgba(255,255,255,.2);
            color: var(--white);
            transform: translateY(-2px);
        }

        .hero-stats {
            display: flex; gap: 2.5rem; flex-wrap: wrap;
            margin-top: 3.5rem;
            padding-top: 2.5rem;
            border-top: 1px solid rgba(255,255,255,.15);
        }
        .hero-stat .num {
            font-family: 'Sora', sans-serif;
            font-size: 2rem; font-weight: 800;
            color: var(--white); line-height: 1;
        }
        .hero-stat .lbl {
            font-size: .8rem; color: rgba(255,255,255,.6);
            margin-top: .2rem;
        }

        /* Hero right: floating card mockup */
        .hero-visual {
            position: relative; z-index: 2;
        }
        .mock-card {
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 20px;
            padding: 1.5rem;
            backdrop-filter: blur(16px);
            color: var(--white);
            animation: float 4s ease-in-out infinite;
        }
        .mock-card-sm {
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 16px;
            padding: 1rem 1.25rem;
            backdrop-filter: blur(12px);
            color: var(--white);
        }
        .mock-card-sm.pos-tl {
            position: absolute; top: -30px; left: -40px;
            animation: floatR 4.5s ease-in-out infinite;
        }
        .mock-card-sm.pos-br {
            position: absolute; bottom: -20px; right: -30px;
            animation: float 5s ease-in-out infinite .5s;
        }

        @keyframes float  { 0%,100%{transform:translateY(0)}    50%{transform:translateY(-12px)} }
        @keyframes floatR { 0%,100%{transform:translateY(0) rotate(-2deg)} 50%{transform:translateY(-10px) rotate(1deg)} }
        @keyframes pulse  { 0%,100%{opacity:.5} 50%{opacity:1} }

        /* ── Section base ───────────────────────────── */
        section { padding: 5.5rem 0; }

        .section-label {
            display: inline-block;
            background: var(--blue-50);
            color: var(--blue-700);
            border-radius: 50px;
            padding: .35rem .9rem;
            font-size: .8rem;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }

        .section-title {
            font-size: clamp(1.8rem, 3.5vw, 2.6rem);
            font-weight: 800;
            color: var(--blue-900);
            line-height: 1.2;
            margin-bottom: 1rem;
        }

        .section-desc {
            font-size: 1.05rem;
            color: var(--slate-600);
            line-height: 1.75;
            max-width: 560px;
        }

        /* ── HOW IT WORKS ───────────────────────────── */
        .how-section { background: var(--slate-50); }

        .step-item {
            display: flex; gap: 1.5rem; align-items: flex-start;
            padding: 1.5rem;
            border-radius: 16px;
            transition: background .2s;
        }
        .step-item:hover { background: var(--white); }
        .step-num {
            flex-shrink: 0;
            width: 48px; height: 48px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--blue-700), var(--blue-500));
            color: var(--white);
            font-family: 'Sora', sans-serif;
            font-weight: 800; font-size: 1.1rem;
            display: flex; align-items: center; justify-content: center;
        }
        .step-text h5 {
            font-family: 'Sora', sans-serif;
            font-size: 1rem; font-weight: 700;
            color: var(--blue-900); margin-bottom: .35rem;
        }
        .step-text p { font-size: .9rem; color: var(--slate-600); line-height: 1.65; margin: 0; }

        /* ── FEATURES ───────────────────────────────── */
        .feat-card {
            background: var(--white);
            border: 1.5px solid var(--blue-100);
            border-radius: 20px;
            padding: 2rem;
            height: 100%;
            transition: transform .25s, box-shadow .25s, border-color .25s;
        }
        .feat-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 40px rgba(29,78,216,.1);
            border-color: var(--blue-300, #93C5FD);
        }
        .feat-icon {
            width: 56px; height: 56px; border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; margin-bottom: 1.25rem;
        }
        .feat-icon.blue   { background: var(--blue-50);  color: var(--blue-700); }
        .feat-icon.sky    { background: #E0F2FE;          color: #0369A1; }
        .feat-icon.indigo { background: #EEF2FF;          color: #4338CA; }
        .feat-icon.green  { background: #ECFDF5;          color: #065F46; }

        .feat-card h5 {
            font-family: 'Sora', sans-serif;
            font-weight: 700; font-size: 1.05rem;
            color: var(--blue-900); margin-bottom: .5rem;
        }
        .feat-card p { font-size: .9rem; color: var(--slate-600); line-height: 1.7; margin: 0; }

        /* ── ROLE CARDS ─────────────────────────────── */
        .role-section { background: linear-gradient(160deg, var(--blue-900), var(--blue-700)); }

        .role-card-item {
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            transition: all .25s;
            text-decoration: none;
            display: block;
            height: 100%;
        }
        .role-card-item:hover {
            background: rgba(255,255,255,.16);
            border-color: rgba(255,255,255,.35);
            transform: translateY(-6px);
        }
        .role-icon-wrap {
            width: 72px; height: 72px; border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem; margin: 0 auto 1.25rem;
        }
        .role-icon-wrap.r-admin   { background: rgba(239,68,68,.2);  color: #FCA5A5; }
        .role-icon-wrap.r-owner   { background: rgba(245,158,11,.2); color: #FCD34D; }
        .role-icon-wrap.r-penyewa { background: rgba(16,185,129,.2); color: #6EE7B7; }

        .role-card-item h4 { font-family: 'Sora', sans-serif; font-size: 1.2rem; font-weight: 700; color: var(--white); margin-bottom: .5rem; }
        .role-card-item p  { font-size: .88rem; color: rgba(255,255,255,.65); line-height: 1.6; margin-bottom: 1.25rem; }
        .role-cta-link {
            display: inline-flex; align-items: center; gap: .4rem;
            color: var(--sky-400); font-size: .88rem; font-weight: 700;
        }

        /* ── TESTIMONIALS ───────────────────────────── */
        .testi-section { background: var(--slate-50); }

        .testi-card {
            background: var(--white);
            border: 1.5px solid var(--blue-100);
            border-radius: 20px;
            padding: 2rem;
            height: 100%;
        }
        .testi-stars { color: #F59E0B; font-size: 1rem; margin-bottom: 1rem; }
        .testi-quote { font-size: .95rem; color: var(--slate-600); line-height: 1.75; margin-bottom: 1.5rem; font-style: italic; }
        .testi-author { display: flex; align-items: center; gap: .8rem; }
        .testi-avatar {
            width: 42px; height: 42px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: .85rem; color: var(--white);
            flex-shrink: 0;
        }
        .testi-name { font-weight: 700; font-size: .9rem; color: var(--blue-900); }
        .testi-role { font-size: .78rem; color: var(--slate-400); }

        /* ── CTA SECTION ────────────────────────────── */
        .cta-section {
            background: linear-gradient(135deg, var(--blue-900), var(--blue-700) 50%, var(--sky-500));
            padding: 6rem 0;
            position: relative; overflow: hidden;
        }
        .cta-section::before {
            content: '';
            position: absolute; inset: 0;
            background-image: radial-gradient(circle, rgba(255,255,255,.07) 1px, transparent 1px);
            background-size: 30px 30px;
        }
        .cta-section h2 {
            font-size: clamp(1.8rem, 3.5vw, 2.8rem);
            font-weight: 800; color: var(--white); text-align: center;
            margin-bottom: 1rem;
        }
        .cta-section p { color: rgba(255,255,255,.75); text-align: center; font-size: 1.05rem; margin-bottom: 2.5rem; }

        .btn-cta {
            display: inline-flex; align-items: center; gap: .5rem;
            background: var(--white); color: var(--blue-800);
            border: none; border-radius: 12px;
            padding: 1rem 2.5rem;
            font-weight: 800; font-size: 1.05rem;
            text-decoration: none;
            transition: all .25s;
            box-shadow: 0 4px 20px rgba(0,0,0,.15);
        }
        .btn-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(0,0,0,.2);
            color: var(--blue-800);
        }

        /* ── FOOTER ─────────────────────────────────── */
        footer {
            background: var(--blue-900);
            color: rgba(255,255,255,.6);
            padding: 3rem 0 2rem;
        }
        .footer-brand {
            font-family: 'Sora', sans-serif;
            font-size: 1.4rem; font-weight: 800;
            color: var(--white);
        }
        .footer-desc { font-size: .875rem; line-height: 1.7; margin-top: .5rem; max-width: 260px; }
        .footer-heading { color: var(--white); font-weight: 700; font-size: .9rem; margin-bottom: .9rem; }
        .footer-links { list-style: none; padding: 0; }
        .footer-links li { margin-bottom: .5rem; }
        .footer-links a { color: rgba(255,255,255,.55); text-decoration: none; font-size: .875rem; transition: color .2s; }
        .footer-links a:hover { color: var(--white); }
        .footer-divider { border-color: rgba(255,255,255,.1); margin: 2rem 0 1.5rem; }
        .footer-copy { font-size: .8rem; }

        /* ── Animations ─────────────────────────────── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(28px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .anim { opacity: 0; }
        .anim.visible { animation: fadeUp .55s ease both; }
        .anim-d1 { animation-delay: .1s; }
        .anim-d2 { animation-delay: .2s; }
        .anim-d3 { animation-delay: .3s; }
        .anim-d4 { animation-delay: .4s; }

        @media (max-width: 768px) {
            .hero-visual { display: none; }
            .mock-card-sm { display: none; }
        }
    </style>
</head>
<body>

<!-- ═══════════════════════════════════════════════
     NAVBAR
════════════════════════════════════════════════ -->
<nav class="lk-nav" id="navbar">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="#" class="brand">
            <i class="bi bi-building me-1"></i>Lakost<span class="brand-dot">.</span>
        </a>
        <div class="nav-links d-none d-md-flex gap-4">
            <a href="#cara-kerja">Cara Kerja</a>
            <a href="#fitur">Fitur</a>
            <a href="#peran">Untuk Siapa</a>
            <a href="#testimoni">Testimoni</a>
        </div>
        <a href="{{ route('login.role') }}" class="btn-nav-login">
            <i class="bi bi-box-arrow-in-right me-1"></i>Login
        </a>
    </div>
</nav>


<!-- ═══════════════════════════════════════════════
     HERO
════════════════════════════════════════════════ -->
<section class="hero">
    <div class="hero-blob hero-blob-1"></div>
    <div class="hero-blob hero-blob-2"></div>
    <div class="hero-blob hero-blob-3"></div>

    <div class="container">
        <div class="row align-items-center gy-5">

            <!-- Left: Text -->
            <div class="col-lg-6 hero-content">
                <div class="hero-badge">
                    <span class="dot"></span>
                    Platform Manajemen Kos #1 di Indonesia
                </div>

                <h1>
                    Kelola Kos Anda<br>
                    Lebih <span class="highlight">Mudah & Cerdas</span>
                </h1>

                <p class="hero-desc">
                    Lakost hadir sebagai solusi lengkap bagi pemilik kos dan penyewa. Kelola properti, temukan kamar impian, semua dalam satu platform.
                </p>

                <div class="hero-cta">
                    <a href="{{ route('login.role') }}" class="btn-hero-primary">
                        <i class="bi bi-rocket-takeoff-fill"></i>
                        Mulai Sekarang
                    </a>
                    <a href="#cara-kerja" class="btn-hero-secondary">
                        <i class="bi bi-play-circle"></i>
                        Pelajari Lebih Lanjut
                    </a>
                </div>

                <div class="hero-stats">
                    <div class="hero-stat">
                        <div class="num">2.400+</div>
                        <div class="lbl">Kos Terdaftar</div>
                    </div>
                    <div class="hero-stat">
                        <div class="num">850+</div>
                        <div class="lbl">Owner Aktif</div>
                    </div>
                    <div class="hero-stat">
                        <div class="num">12.000+</div>
                        <div class="lbl">Penyewa Puas</div>
                    </div>
                </div>
            </div>

            <!-- Right: Visual Mockup -->
            <div class="col-lg-6 hero-visual">
                <div class="position-relative" style="padding: 40px 40px 20px 20px;">

                    <!-- Floating small card top-left -->
                    <div class="mock-card-sm pos-tl">
                        <div style="display:flex;align-items:center;gap:.6rem;">
                            <div style="width:32px;height:32px;border-radius:10px;background:rgba(16,185,129,.3);display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-check-circle-fill" style="color:#6EE7B7;font-size:.9rem;"></i>
                            </div>
                            <div>
                                <div style="font-size:.75rem;font-weight:700;color:#fff;">Kamar Tersedia</div>
                                <div style="font-size:.7rem;color:rgba(255,255,255,.6);">Kos Melati Indah</div>
                            </div>
                        </div>
                    </div>

                    <!-- Main floating card -->
                    <div class="mock-card">
                        <div style="font-size:.75rem;color:rgba(255,255,255,.6);margin-bottom:.8rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em;">Dashboard Owner</div>

                        <!-- Stats row -->
                        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:.6rem;margin-bottom:1.2rem;">
                            <div style="background:rgba(255,255,255,.1);border-radius:12px;padding:.7rem;text-align:center;">
                                <div style="font-family:'Sora',sans-serif;font-size:1.4rem;font-weight:800;">12</div>
                                <div style="font-size:.65rem;opacity:.65;">Total Kos</div>
                            </div>
                            <div style="background:rgba(16,185,129,.2);border-radius:12px;padding:.7rem;text-align:center;">
                                <div style="font-family:'Sora',sans-serif;font-size:1.4rem;font-weight:800;color:#6EE7B7;">9</div>
                                <div style="font-size:.65rem;opacity:.65;">Tersedia</div>
                            </div>
                            <div style="background:rgba(239,68,68,.15);border-radius:12px;padding:.7rem;text-align:center;">
                                <div style="font-family:'Sora',sans-serif;font-size:1.4rem;font-weight:800;color:#FCA5A5;">3</div>
                                <div style="font-size:.65rem;opacity:.65;">Penuh</div>
                            </div>
                        </div>

                        <!-- Kos list items -->
                        @foreach([['Kos Melati Indah','Rp 750.000','tersedia'],['Kos Bintang Lima','Rp 1.200.000','tersedia'],['Kos Anggrek Putih','Rp 600.000','penuh']] as $item)
                        <div style="display:flex;align-items:center;justify-content:space-between;padding:.6rem .8rem;background:rgba(255,255,255,.07);border-radius:10px;margin-bottom:.4rem;">
                            <div>
                                <div style="font-size:.82rem;font-weight:600;">{{ $item[0] }}</div>
                                <div style="font-size:.7rem;opacity:.6;">{{ $item[1] }}/bulan</div>
                            </div>
                            <span style="font-size:.68rem;font-weight:700;padding:.2rem .6rem;border-radius:20px;background:{{ $item[2]==='tersedia' ? 'rgba(16,185,129,.25)' : 'rgba(239,68,68,.25)' }};color:{{ $item[2]==='tersedia' ? '#6EE7B7' : '#FCA5A5' }};">
                                {{ ucfirst($item[2]) }}
                            </span>
                        </div>
                        @endforeach
                    </div>

                    <!-- Floating small card bottom-right -->
                    <div class="mock-card-sm pos-br">
                        <div style="font-size:.7rem;color:rgba(255,255,255,.6);margin-bottom:.3rem;">Pendapatan Bulan Ini</div>
                        <div style="font-family:'Sora',sans-serif;font-size:1.1rem;font-weight:800;color:#fff;">Rp 9.450.000</div>
                        <div style="font-size:.68rem;color:#6EE7B7;margin-top:.1rem;"><i class="bi bi-arrow-up-short"></i>+12% dari bulan lalu</div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════
     CARA KERJA
════════════════════════════════════════════════ -->
<section class="how-section" id="cara-kerja">
    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-5 anim">
                <div class="section-label">Cara Kerja</div>
                <h2 class="section-title">Mulai Dalam 3 Langkah Mudah</h2>
                <p class="section-desc">Tidak perlu instalasi rumit. Cukup daftar, pilih peran Anda, dan langsung produktif bersama Lakost.</p>
            </div>
            <div class="col-lg-7">
                <div class="d-flex flex-column gap-2">
                    <div class="step-item anim anim-d1">
                        <div class="step-num">1</div>
                        <div class="step-text">
                            <h5>Pilih Role Anda</h5>
                            <p>Daftar atau login sebagai Admin, Owner kos, atau Penyewa. Setiap peran mendapat akses fitur yang disesuaikan.</p>
                        </div>
                    </div>
                    <div class="step-item anim anim-d2">
                        <div class="step-num">2</div>
                        <div class="step-text">
                            <h5>Atur Profil & Properti</h5>
                            <p>Owner dapat langsung menambahkan kos beserta detail lengkapnya. Penyewa bisa langsung menjelajahi katalog yang tersedia.</p>
                        </div>
                    </div>
                    <div class="step-item anim anim-d3">
                        <div class="step-num">3</div>
                        <div class="step-text">
                            <h5>Kelola & Nikmati</h5>
                            <p>Monitor hunian, kelola data, dan pantau semua aktivitas dari satu dashboard yang intuitif dan responsif.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════
     FITUR UNGGULAN
════════════════════════════════════════════════ -->
<section id="fitur" style="background:var(--white);">
    <div class="container">
        <div class="text-center mb-5 anim">
            <div class="section-label">Fitur Unggulan</div>
            <h2 class="section-title mx-auto" style="max-width:500px;">Semua yang Anda Butuhkan, Dalam Satu Platform</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3 anim anim-d1">
                <div class="feat-card">
                    <div class="feat-icon blue"><i class="bi bi-house-gear-fill"></i></div>
                    <h5>Manajemen Kos Lengkap</h5>
                    <p>Tambah, edit, dan hapus data kos dengan mudah. Pantau status setiap kamar secara real-time.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 anim anim-d2">
                <div class="feat-card">
                    <div class="feat-icon sky"><i class="bi bi-search-heart"></i></div>
                    <h5>Pencarian Cerdas</h5>
                    <p>Penyewa dapat mencari kos berdasarkan lokasi, harga, dan fasilitas yang diinginkan dengan cepat.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 anim anim-d3">
                <div class="feat-card">
                    <div class="feat-icon indigo"><i class="bi bi-shield-check-fill"></i></div>
                    <h5>Akses Berbasis Role</h5>
                    <p>Sistem middleware yang ketat memastikan setiap pengguna hanya bisa mengakses data miliknya.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 anim anim-d4">
                <div class="feat-card">
                    <div class="feat-icon green"><i class="bi bi-graph-up-arrow"></i></div>
                    <h5>Dashboard Statistik</h5>
                    <p>Lihat ringkasan data kos Anda — total unit, kamar tersedia, dan yang sudah penuh secara sekilas.</p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════
     UNTUK SIAPA
════════════════════════════════════════════════ -->
<section class="role-section" id="peran">
    <div class="container">
        <div class="text-center mb-5 anim">
            <div class="section-label" style="background:rgba(255,255,255,.15);color:var(--sky-400);">Untuk Siapa?</div>
            <h2 class="section-title" style="color:var(--white);max-width:480px;margin:0 auto;">Satu Platform untuk Semua Kebutuhan</h2>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4 anim anim-d1">
                <a href="{{ route('login.form', 'admin') }}" class="role-card-item">
                    <div class="role-icon-wrap r-admin"><i class="bi bi-shield-lock-fill"></i></div>
                    <h4>Admin</h4>
                    <p>Kelola seluruh ekosistem platform — pengguna, data, dan laporan sistem secara menyeluruh.</p>
                    <span class="role-cta-link">Masuk sebagai Admin <i class="bi bi-arrow-right"></i></span>
                </a>
            </div>
            <div class="col-md-4 anim anim-d2">
                <a href="{{ route('login.form', 'owner') }}" class="role-card-item">
                    <div class="role-icon-wrap r-owner"><i class="bi bi-house-fill"></i></div>
                    <h4>Owner Kos</h4>
                    <p>Daftarkan properti, atur harga, pantau status kamar, dan raih penyewa lebih cepat.</p>
                    <span class="role-cta-link">Masuk sebagai Owner <i class="bi bi-arrow-right"></i></span>
                </a>
            </div>
            <div class="col-md-4 anim anim-d3">
                <a href="{{ route('login.form', 'penyewa') }}" class="role-card-item">
                    <div class="role-icon-wrap r-penyewa"><i class="bi bi-person-fill"></i></div>
                    <h4>Penyewa</h4>
                    <p>Jelajahi ratusan pilihan kos tersedia, bandingkan harga, dan temukan yang cocok untuk Anda.</p>
                    <span class="role-cta-link">Cari Kos Sekarang <i class="bi bi-arrow-right"></i></span>
                </a>
            </div>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════
     TESTIMONI
════════════════════════════════════════════════ -->
<section class="testi-section" id="testimoni">
    <div class="container">
        <div class="text-center mb-5 anim">
            <div class="section-label">Testimoni</div>
            <h2 class="section-title">Mereka Sudah Merasakannya</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4 anim anim-d1">
                <div class="testi-card">
                    <div class="testi-stars">★★★★★</div>
                    <p class="testi-quote">"Lakost benar-benar mengubah cara saya mengelola 8 unit kos. Dulu repot pakai spreadsheet, sekarang semua terpantau dari satu dashboard."</p>
                    <div class="testi-author">
                        <div class="testi-avatar" style="background:var(--blue-700);">BW</div>
                        <div>
                            <div class="testi-name">Budi Wijaya</div>
                            <div class="testi-role">Owner Kos, Surabaya</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 anim anim-d2">
                <div class="testi-card">
                    <div class="testi-stars">★★★★★</div>
                    <p class="testi-quote">"Nyari kos yang sesuai budget jadi jauh lebih gampang. Filter harganya langsung kepilih, langsung bisa lihat yang tersedia aja."</p>
                    <div class="testi-author">
                        <div class="testi-avatar" style="background:#065F46;">SR</div>
                        <div>
                            <div class="testi-name">Sari Rahayu</div>
                            <div class="testi-role">Mahasiswa, Surabaya</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 anim anim-d3">
                <div class="testi-card">
                    <div class="testi-stars">★★★★★</div>
                    <p class="testi-quote">"Sebagai admin, fitur manajemen pengguna dan role-nya sangat solid. Tidak ada celah pengguna mengakses data yang bukan miliknya."</p>
                    <div class="testi-author">
                        <div class="testi-avatar" style="background:#7C3AED;">AH</div>
                        <div>
                            <div class="testi-name">Andi Hartono</div>
                            <div class="testi-role">System Admin, Jakarta</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════
     CTA
════════════════════════════════════════════════ -->
<section class="cta-section">
    <div class="container position-relative" style="z-index:2;">
        <h2>Siap Mulai Bersama Lakost?</h2>
        <p>Bergabunglah dengan ribuan owner dan penyewa yang sudah mempercayai platform kami.</p>
        <div class="text-center">
            <a href="{{ route('login.role') }}" class="btn-cta">
                <i class="bi bi-rocket-takeoff-fill"></i>
                Mulai Gratis Sekarang
            </a>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════
     FOOTER
════════════════════════════════════════════════ -->
<footer>
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-4">
                <div class="footer-brand">
                    <i class="bi bi-building me-1"></i>Lakost<span style="color:var(--sky-400);">.</span>
                </div>
                <p class="footer-desc">Sistem manajemen penyewaan kos modern yang dirancang untuk memudahkan owner dan penyewa.</p>
            </div>
            <div class="col-6 col-lg-2">
                <div class="footer-heading">Platform</div>
                <ul class="footer-links">
                    <li><a href="#fitur">Fitur</a></li>
                    <li><a href="#cara-kerja">Cara Kerja</a></li>
                    <li><a href="#peran">Untuk Siapa</a></li>
                    <li><a href="#testimoni">Testimoni</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <div class="footer-heading">Akun</div>
                <ul class="footer-links">
                    <li><a href="{{ route('login.form', 'admin') }}">Login Admin</a></li>
                    <li><a href="{{ route('login.form', 'owner') }}">Login Owner</a></li>
                    <li><a href="{{ route('login.form', 'penyewa') }}">Login Penyewa</a></li>
                    <li><a href="{{ route('register.form', 'owner') }}">Daftar Owner</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <div class="footer-heading">Kontak</div>
                <ul class="footer-links">
                    <li><i class="bi bi-envelope me-2"></i>halo@lakost.id</li>
                    <li><i class="bi bi-telephone me-2"></i>+62 812-3456-7890</li>
                    <li><i class="bi bi-geo-alt me-2"></i>Surabaya, Jawa Timur</li>
                </ul>
            </div>
        </div>

        <hr class="footer-divider">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 footer-copy">
            <span>© {{ date('Y') }} Lakost. Dibuat dengan <i class="bi bi-heart-fill text-danger"></i> di Indonesia.</span>
            <span>Laravel + Oracle Database</span>
        </div>
    </div>
</footer>


<!-- ═══════════════════════════════════════════════
     SCRIPTS
════════════════════════════════════════════════ -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Navbar scroll effect
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('scrolled', window.scrollY > 40);
    });

    // Intersection Observer for animations
    const animEls = document.querySelectorAll('.anim');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                e.target.classList.add('visible');
                observer.unobserve(e.target);
            }
        });
    }, { threshold: 0.15 });
    animEls.forEach(el => observer.observe(el));
</script>

</body>
</html>
