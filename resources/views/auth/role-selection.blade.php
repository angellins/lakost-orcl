<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Role — Lakost</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Sora:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --primary:       #1D4ED8;
            --primary-light: #3B82F6;
            --primary-dark:  #1E3A8A;
            --accent:        #0EA5E9;
            --white:         #FFFFFF;
        }
        * { box-sizing: border-box; margin:0; padding:0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 50%, #1e6fd9 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* Decorative blobs */
        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: .18;
            pointer-events: none;
        }
        .blob-1 { width:500px; height:500px; background:#60A5FA; top:-100px; right:-100px; }
        .blob-2 { width:350px; height:350px; background:#0EA5E9; bottom:-80px; left:-80px; }
        .blob-3 { width:200px; height:200px; background:#BFDBFE; bottom:40%; left:40%; }

        /* Grid pattern overlay */
        body::before {
            content:'';
            position:absolute; inset:0;
            background-image: radial-gradient(circle, rgba(255,255,255,.06) 1px, transparent 1px);
            background-size: 32px 32px;
            pointer-events: none;
        }

        .role-wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 900px;
            padding: 2rem;
        }

        .brand-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        .brand-header .logo {
            font-family: 'Sora', sans-serif;
            font-size: 2.8rem;
            font-weight: 800;
            color: var(--white);
            letter-spacing: -1px;
        }
        .brand-header .logo .dot { color: var(--accent); }
        .brand-header .tagline {
            color: rgba(255,255,255,.7);
            font-size: .95rem;
            margin-top: .5rem;
        }
        .brand-header .section-title {
            font-family: 'Sora', sans-serif;
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--white);
            margin-top: 1.5rem;
        }

        /* Role Cards */
        .role-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }
        @media (max-width: 700px) {
            .role-cards { grid-template-columns: 1fr; }
        }

        .role-card {
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 20px;
            padding: 2.5rem 1.8rem;
            text-align: center;
            cursor: pointer;
            text-decoration: none;
            backdrop-filter: blur(10px);
            transition: all .3s cubic-bezier(.25,.8,.25,1);
            display: block;
            animation: fadeUp .5s ease both;
        }
        .role-card:nth-child(1) { animation-delay: .1s; }
        .role-card:nth-child(2) { animation-delay: .2s; }
        .role-card:nth-child(3) { animation-delay: .3s; }

        .role-card:hover {
            background: rgba(255,255,255,.2);
            border-color: rgba(255,255,255,.5);
            transform: translateY(-8px);
            box-shadow: 0 20px 50px rgba(0,0,0,.25);
        }

        .role-card .icon-wrap {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2.2rem;
        }
        .role-card.admin  .icon-wrap { background: rgba(239,68,68,.25);  color: #FCA5A5; }
        .role-card.owner  .icon-wrap { background: rgba(245,158,11,.25); color: #FCD34D; }
        .role-card.penyewa .icon-wrap { background: rgba(16,185,129,.25); color: #6EE7B7; }

        .role-card .role-name {
            font-family: 'Sora', sans-serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: .5rem;
        }
        .role-card .role-desc {
            color: rgba(255,255,255,.65);
            font-size: .88rem;
            line-height: 1.6;
        }
        .role-card .role-arrow {
            margin-top: 1.5rem;
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            color: rgba(255,255,255,.8);
            font-size: .9rem;
            font-weight: 600;
            transition: gap .2s;
        }
        .role-card:hover .role-arrow { gap: .8rem; }

        @keyframes fadeUp {
            from { opacity:0; transform:translateY(24px); }
            to   { opacity:1; transform:translateY(0); }
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 2rem;
            color: rgba(255,255,255,.6);
            text-decoration: none;
            font-size: .9rem;
            transition: color .2s;
        }
        .back-link:hover { color: var(--white); }
    </style>
</head>
<body>
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>

    <div class="role-wrapper">
        {{-- Brand Header --}}
        <div class="brand-header">
            <div class="logo">
                <i class="bi bi-building"></i> Lakost<span class="dot">.</span>
            </div>
            <p class="tagline">Sistem Manajemen Penyewaan Kamar Kos</p>
            <p class="section-title">Masuk sebagai siapa?</p>
        </div>

        {{-- Flash Error --}}
        @if(session('error'))
            <div class="alert alert-danger text-center mb-3">{{ session('error') }}</div>
        @endif

        {{-- Role Cards --}}
        <div class="role-cards">

            {{-- Admin --}}
            <a href="{{ route('login.form', 'admin') }}" class="role-card admin">
                <div class="icon-wrap">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
                <div class="role-name">Admin</div>
                <p class="role-desc">Kelola seluruh sistem, pengguna, dan data platform Lakost.</p>
                <div class="role-arrow">
                    Login sebagai Admin <i class="bi bi-arrow-right"></i>
                </div>
            </a>

            {{-- Owner --}}
            <a href="{{ route('login.form', 'owner') }}" class="role-card owner">
                <div class="icon-wrap">
                    <i class="bi bi-house-fill"></i>
                </div>
                <div class="role-name">Owner</div>
                <p class="role-desc">Kelola properti kos Anda — tambah, edit, dan pantau hunian.</p>
                <div class="role-arrow">
                    Login sebagai Owner <i class="bi bi-arrow-right"></i>
                </div>
            </a>

            {{-- Penyewa --}}
            <a href="{{ route('login.form', 'penyewa') }}" class="role-card penyewa">
                <div class="icon-wrap">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div class="role-name">Penyewa</div>
                <p class="role-desc">Temukan dan sewa kamar kos impian Anda dengan mudah.</p>
                <div class="role-arrow">
                    Login sebagai Penyewa <i class="bi bi-arrow-right"></i>
                </div>
            </a>

        </div>

        <a href="{{ url('/') }}" class="back-link">
            <i class="bi bi-arrow-left"></i> Kembali ke halaman utama
        </a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
