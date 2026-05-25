<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Lakost') — Room Rental Management</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Sora:wght@400;600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary:       #1D4ED8;   /* Blue-700 */
            --primary-light: #3B82F6;   /* Blue-500 */
            --primary-dark:  #1E3A8A;   /* Blue-900 */
            --accent:        #0EA5E9;   /* Sky-500 */
            --surface:       #EFF6FF;   /* Blue-50 */
            --surface-2:     #DBEAFE;   /* Blue-100 */
            --text-main:     #1E293B;
            --text-muted:    #64748B;
            --white:         #FFFFFF;
            --danger:        #EF4444;
            --success:       #10B981;
            --warning:       #F59E0B;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--surface);
            color: var(--text-main);
            min-height: 100vh;
        }

        h1, h2, h3, h4, h5 {
            font-family: 'Sora', sans-serif;
            font-weight: 700;
        }

        /* ── Navbar ── */
        .navbar-lakost {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
            padding: 0.85rem 1.5rem;
            box-shadow: 0 4px 20px rgba(29,78,216,0.25);
        }
        .navbar-lakost .navbar-brand {
            font-family: 'Sora', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--white) !important;
            letter-spacing: -0.5px;
        }
        .navbar-lakost .brand-dot {
            color: var(--accent);
        }
        .navbar-lakost .nav-link {
            color: rgba(255,255,255,0.85) !important;
            font-weight: 500;
            transition: color .2s;
        }
        .navbar-lakost .nav-link:hover { color: var(--white) !important; }
        .navbar-lakost .btn-logout {
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.3);
            color: var(--white);
            border-radius: 8px;
            padding: 0.4rem 1rem;
            font-weight: 600;
            transition: all .2s;
        }
        .navbar-lakost .btn-logout:hover {
            background: rgba(255,255,255,0.25);
        }
        .role-badge {
            background: rgba(14,165,233,0.25);
            border: 1px solid rgba(14,165,233,0.5);
            color: #BAE6FD;
            font-size: .72rem;
            font-weight: 600;
            padding: .2rem .6rem;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: .05em;
        }

        /* ── Cards ── */
        .card-lakost {
            background: var(--white);
            border: 1px solid var(--surface-2);
            border-radius: 16px;
            box-shadow: 0 2px 16px rgba(29,78,216,0.07);
            transition: transform .2s, box-shadow .2s;
        }
        .card-lakost:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 32px rgba(29,78,216,0.14);
        }

        /* ── Stat Card ── */
        .stat-card {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            color: var(--white);
            border-radius: 16px;
            padding: 1.5rem;
        }
        .stat-card.green  { background: linear-gradient(135deg,#065F46,#10B981); }
        .stat-card.yellow { background: linear-gradient(135deg,#92400E,#F59E0B); }
        .stat-card .stat-number { font-size: 2.5rem; font-weight: 800; line-height:1; }
        .stat-card .stat-label  { font-size: .85rem; opacity: .85; margin-top:.25rem; }
        .stat-card .stat-icon   { font-size: 2.2rem; opacity: .3; }

        /* ── Buttons ── */
        .btn-primary-lakost {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border: none;
            color: var(--white);
            border-radius: 10px;
            font-weight: 600;
            padding: .6rem 1.4rem;
            transition: all .2s;
            box-shadow: 0 3px 12px rgba(29,78,216,0.3);
        }
        .btn-primary-lakost:hover {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
            color: var(--white);
            box-shadow: 0 6px 20px rgba(29,78,216,0.4);
            transform: translateY(-1px);
        }
        .btn-outline-lakost {
            border: 2px solid var(--primary);
            color: var(--primary);
            background: transparent;
            border-radius: 10px;
            font-weight: 600;
            padding: .55rem 1.4rem;
            transition: all .2s;
        }
        .btn-outline-lakost:hover {
            background: var(--primary);
            color: var(--white);
        }

        /* ── Badges ── */
        .badge-tersedia {
            background: #D1FAE5;
            color: #065F46;
            padding: .3rem .8rem;
            border-radius: 20px;
            font-size: .78rem;
            font-weight: 600;
        }
        .badge-penuh {
            background: #FEE2E2;
            color: #991B1B;
            padding: .3rem .8rem;
            border-radius: 20px;
            font-size: .78rem;
            font-weight: 600;
        }

        /* ── Page Header ── */
        .page-header {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 60%, var(--accent) 100%);
            color: var(--white);
            padding: 2rem 0;
            margin-bottom: 2rem;
        }
        .page-header h2 { margin:0; font-size:1.8rem; }
        .page-header p  { margin:.3rem 0 0; opacity:.8; font-size:.9rem; }

        /* ── Form inputs ── */
        .form-control-lakost {
            border: 2px solid var(--surface-2);
            border-radius: 10px;
            padding: .65rem 1rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-control-lakost:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(59,130,246,0.15);
            outline: none;
        }

        /* ── Alert ── */
        .alert-lakost-success {
            background: #D1FAE5; border-left: 4px solid var(--success);
            color: #065F46; border-radius: 10px; padding: .9rem 1.2rem;
        }
        .alert-lakost-error {
            background: #FEE2E2; border-left: 4px solid var(--danger);
            color: #991B1B; border-radius: 10px; padding: .9rem 1.2rem;
        }

        /* ── Animations ── */
        @keyframes fadeUp {
            from { opacity:0; transform:translateY(20px); }
            to   { opacity:1; transform:translateY(0); }
        }
        .fade-up { animation: fadeUp .45s ease both; }
        .fade-up-1 { animation-delay: .05s; }
        .fade-up-2 { animation-delay: .12s; }
        .fade-up-3 { animation-delay: .19s; }

        @yield('extra-css')
    </style>

    @stack('styles')
</head>
<body>

{{-- NAVBAR --}}
@auth
<nav class="navbar-lakost navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ url('/') }}">
            <i class="bi bi-building"></i> Lakost<span class="brand-dot">.</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <i class="bi bi-list text-white fs-4"></i>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto">
                @if(Auth::user()->isOwner())
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('owner.dashboard') }}">
                            <i class="bi bi-grid-3x3-gap"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('owner.kos.create') }}">
                            <i class="bi bi-plus-circle"></i> Tambah Kos
                        </a>
                    </li>
                @elseif(Auth::user()->isPenyewa())
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('penyewa.dashboard') }}">
                            <i class="bi bi-search"></i> Katalog Kos
                        </a>
                    </li>
                @elseif(Auth::user()->isAdmin())
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-shield-check"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.kategori.index') }}">
                        <i class="bi bi-tags"></i> Kategori
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.fasilitas.index') }}">
                        <i class="bi bi-star"></i> Fasilitas
                    </a>
                </li>
                @endif

            </ul>
            <div class="d-flex align-items-center gap-3">
                <span class="role-badge">{{ strtoupper(Auth::user()->role) }}</span>
                <span class="text-white opacity-75 small">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-logout btn-sm">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
@endauth

{{-- FLASH MESSAGES --}}
<div class="container mt-3">
    @if(session('success'))
        <div class="alert-lakost-success d-flex align-items-center gap-2 fade-up">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert-lakost-error d-flex align-items-center gap-2 fade-up mt-2">
            <i class="bi bi-exclamation-triangle-fill"></i>
            {{ session('error') }}
        </div>
    @endif
</div>

{{-- MAIN CONTENT --}}
@yield('content')

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
