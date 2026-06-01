<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Lakost')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Cal+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                sans:    ['Inter', 'sans-serif'],
                display: ['Sora', 'Inter', 'sans-serif'],
            },

            letterSpacing: {
                tightest: '-0.01em',
                tight:    '-0.005em',
                normal:   '0',
                wide:     '0.01em',
                wider:    '0.02em',
            },
            colors: {
                slate:   tailwind.colors?.slate   ?? {},
                emerald: tailwind.colors?.emerald ?? {},
                surface:  '#F8FAFC',
                card:     '#FFFFFF',
            },
                    colors: {
                        slate:   tailwind.colors?.slate   ?? {},
                        emerald: tailwind.colors?.emerald ?? {},

                        // ── SUNTIKAN DESIGN TOKENS PALET PREMIUM LAKOST ──
                        lakost: {
                            dark:    '#111844',    // Deep Navy
                            primary: '#4B5694',    // Royal Slate
                            muted:   '#7288AE',    // Muted Blue
                            warm:    '#EAE0CF',    // Warm Beige
                        },
                        surface:  '#F8FAFC',
                        card:     '#FFFFFF',
                    },
                    backdropBlur: { xs: '2px' },
                    boxShadow: {
                        'glass':    '0 8px 32px rgba(15,23,42,0.08), 0 1px 0 rgba(255,255,255,0.6) inset',
                        'glass-sm': '0 4px 16px rgba(15,23,42,0.06), 0 1px 0 rgba(255,255,255,0.5) inset',
                        'glow-emerald': '0 0 24px rgba(16,185,129,0.25)',
                        'glow-slate':   '0 0 24px rgba(100,116,139,0.2)',
                    },
                    animation: {
                        'slide-in': 'slideIn 0.3s cubic-bezier(0.16,1,0.3,1)',
                        'fade-up':  'fadeUp 0.4s cubic-bezier(0.16,1,0.3,1)',
                        'pulse-soft': 'pulseSoft 2.5s ease-in-out infinite',
                    },
                    keyframes: {
                        slideIn:   { from:{transform:'translateX(-100%)', opacity:0}, to:{transform:'translateX(0)', opacity:1} },
                        fadeUp:    { from:{transform:'translateY(12px)', opacity:0}, to:{transform:'translateY(0)', opacity:1} },
                        pulseSoft: { '0%,100%':{opacity:0.6}, '50%':{opacity:1} },
                    },
                }
            }
        }
    </script>

<style>
        /* ── Global ────────────────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; }

        body {
            background: #F1F5F9;
            background-image:
                radial-gradient(ellipse 80% 50% at 20% -10%, rgba(75,86,148,0.08) 0%, transparent 60%),
                radial-gradient(ellipse 60% 40% at 80% 110%, rgba(234,224,207,0.08) 0%, transparent 60%);
            background-attachment: fixed;
        }

        /* ── Sidebar (SINKRON NAVY PREMIUM) ────────────────────── */
        #sidebar {
            background: rgba(17, 24, 68, 0.95); /* Menggunakan warna #111844 */
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border-right: 1px solid rgba(234,224,207,0.1);
            transition: transform 0.35s cubic-bezier(0.16,1,0.3,1),
                        width 0.35s cubic-bezier(0.16,1,0.3,1);
        }

        #main-content {
            transition: margin-left 0.35s cubic-bezier(0.16,1,0.3,1);
        }

        /* ── Nav Items ─────────────────────────────────────────── */
        .nav-item {
            position: relative;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 12px;
            margin-bottom: 2px;
            font-size: 13.5px;
            font-weight: 500;
            color: #94A3B8; /* Memperbaiki typo ccolor menjadi color */
            text-decoration: none;
            transition: all 0.18s ease;
            cursor: pointer;
        }
        .nav-item:hover {
            background: rgba(255,255,255,0.05);
            color: #fff;
        }
        .nav-item.active {
            background: rgba(75,86,148,0.25); /* Memperbaiki tanda titik koma yang kurang */
            color: #EAE0CF; /* Warm Beige text accent */
            font-weight: 600;
        }
        .nav-item.active::before {
            content: '';
            position: absolute;
            left: 0; top: 25%; bottom: 25%;
            width: 3px;
            background: #EAE0CF; /* Penanda bar vertikal warm beige */
            border-radius: 0 3px 3px 0;
        }
        .nav-item .nav-icon {
            width: 32px; height: 32px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 8px;
            background: rgba(255,255,255,0.04);
            font-size: 14px;
            flex-shrink: 0;
            transition: all 0.18s ease;
        }
        .nav-item.active .nav-icon {
            background: rgba(234,224,207,0.15);
            color: #EAE0CF;
        }
        .nav-item:hover .nav-icon { background: rgba(255,255,255,0.08); color: #fff; }

        /* ── Glass Card ────────────────────────────────────────── */
        .glass-card {
            background: rgba(255,255,255,0.72);
            backdrop-filter: blur(20px) saturate(160%);
            -webkit-backdrop-filter: blur(20px) saturate(160%);
            border: 1px solid rgba(255,255,255,0.55);
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(15,23,42,0.07), 0 1px 0 rgba(255,255,255,0.7) inset;
        }

        /* ── Stat Card ─────────────────────────────────────────── */
        .stat-card {
            background: rgba(255,255,255,0.75);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255,255,255,0.6);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 2px 16px rgba(15,23,42,0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 32px rgba(15,23,42,0.1);
        }

        /* ── Top Navbar ────────────────────────────────────────── */
        #topnav {
            background: rgba(248,250,252,0.85);
            backdrop-filter: blur(20px) saturate(160%);
            -webkit-backdrop-filter: blur(20px) saturate(160%);
            border-bottom: 1px solid rgba(17,24,68,0.06);
        }

        /* ── Badge ─────────────────────────────────────────────── */
        .badge-dot {
            position: absolute;
            top: -3px; right: -3px;
            width: 8px; height: 8px;
            background: #4B5694;
            border-radius: 50%;
            border: 2px solid #F1F5F9;
            animation: pulseSoft 2.5s ease-in-out infinite;
        }

        /* ── Scrollbar ─────────────────────────────────────────── */
        #sidebar-nav::-webkit-scrollbar { width: 3px; }
        #sidebar-nav::-webkit-scrollbar-track { background: transparent; }
        #sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.08); border-radius: 3px; }

        /* ── Flash message ─────────────────────────────────────── */
        .flash-msg {
            animation: fadeUp 0.4s cubic-bezier(0.16,1,0.3,1);
        }

        /* ── Section label ─────────────────────────────────────── */
        .sidebar-section {
            padding: 0 14px;
            margin: 20px 0 6px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #64748B;
        }

        /* ── Page enter animation ───────────────────────────────── */
        main > * { animation: fadeUp 0.35s cubic-bezier(0.16,1,0.3,1) both; }
    </style>

    @stack('styles')
</head>

<body class="font-sans antialiased text-slate-800">
@auth

<div class="flex min-h-screen" id="app-wrapper">

    {{-- ════════════════════════════════════════════
         SIDEBAR (DEEP NAVY PALETTE)
    ════════════════════════════════════════════ --}}
    <aside id="sidebar" class="fixed top-0 left-0 z-40 h-screen w-64 flex flex-col" style="will-change: transform;">

        {{-- Logo --}}
        <div class="flex items-center justify-between px-5 py-5" style="border-bottom: 1px solid rgba(234,224,207,0.08);">
            <a href="{{ url('/') }}" class="flex items-center gap-3 no-underline group">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
                     style="background: linear-gradient(135deg, #4B5694, #2A315C);
                            box-shadow: 0 0 20px rgba(75,86,148,0.3);">
                    <i class="bi bi-building text-white text-sm"></i>
                </div>
                <div>
                    <div class="text-white font-display font-bold text-lg leading-none tracking-tight">
                        Lakost
                    </div>
                    <div class="text-lakost-warm text-[10px] font-medium tracking-widest uppercase mt-0.5">
                        Platform
                    </div>
                </div>
            </a>
            <button id="sidebar-close-btn" class="w-7 h-7 rounded-lg flex items-center justify-center text-slate-500 hover:text-white hover:bg-white/10 transition-all">
                <i class="bi bi-x-lg text-xs"></i>
            </button>
        </div>

        {{-- User Profile --}}
        <div class="px-4 py-4" style="border-bottom: 1px solid rgba(234,224,207,0.08);">
            <div class="flex items-center gap-3">
                <div class="relative flex-shrink-0">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center text-sm font-bold text-lakost-dark"
                         style="background: linear-gradient(135deg, #EAE0CF 0%, #C5BBA4 100%);">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                    <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-lakost-warm rounded-full border-2 border-slate-900"></span>
                </div>
                <div class="min-w-0">
                    <p class="text-white text-sm font-semibold truncate leading-tight">
                        {{ Str::limit(Auth::user()->name, 18) }}
                    </p>
                    <p class="text-lakost-muted text-xs mt-0.5 truncate">
                        @php
                            $roleLabel = ['admin'=>'Administrator','owner'=>'Pemilik Kos','penyewa'=>'Penyewa'][Auth::user()->role] ?? Auth::user()->role;
                        @endphp
                        {{ $roleLabel }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Navigation --}}
        <nav id="sidebar-nav" class="flex-1 overflow-y-auto px-3 py-3">

            {{-- ── ADMIN ── --}}
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="bi bi-grid-1x2"></i></span>
                    <span>Dashboard</span>
                </a>
                <div class="sidebar-section">Konten</div>
                <a href="{{ route('admin.kategori.index') }}" class="nav-item {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="bi bi-tags"></i></span>
                    <span>Kategori Kos</span>
                </a>
                <a href="{{ route('admin.fasilitas.index') }}" class="nav-item {{ request()->routeIs('admin.fasilitas.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="bi bi-stars"></i></span>
                    <span>Fasilitas</span>
                </a>
                <div class="sidebar-section">Transaksi</div>
                <a href="{{ route('admin.booking.index') }}" class="nav-item {{ request()->routeIs('admin.booking.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="bi bi-calendar3"></i></span>
                    <span>Semua Booking</span>
                </a>
                <a href="{{ route('admin.payment.index') }}" class="nav-item {{ request()->routeIs('admin.payment.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="bi bi-shield-check"></i></span>
                    <span>Verifikasi Bayar</span>
                </a>
                <a href="{{ route('admin.withdrawal.index') }}" class="nav-item {{ request()->routeIs('admin.withdrawal.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="bi bi-cash-coin"></i></span>
                    <span>Penarikan Dana</span>
                </a>
                <div class="sidebar-section">Manajemen</div>
                <a href="{{ route('admin.user.index') }}" class="nav-item {{ request()->routeIs('admin.user.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="bi bi-people"></i></span>
                    <span>Kelola User</span>
                </a>

            {{-- ── OWNER ── --}}
            @elseif(Auth::user()->role === 'owner')
                <a href="{{ route('owner.dashboard') }}" class="nav-item {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="bi bi-grid-1x2"></i></span>
                    <span>Dashboard</span>
                </a>
                <div class="sidebar-section">Properti</div>
                <a href="{{ route('owner.booking.index') }}" class="nav-item {{ request()->routeIs('owner.booking.index') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="bi bi-house-check"></i></span>
                    <span>Kos Disewa</span>
                </a>
                <a href="{{ route('owner.dashboard') }}" class="nav-item {{ request()->routeIs('owner.kos.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="bi bi-house-door"></i></span>
                    <span>Kos Tersedia</span>
                </a>
                <a href="{{ route('owner.booking.menunggu') }}" class="nav-item {{ request()->routeIs('owner.booking.menunggu') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="bi bi-hourglass-split"></i></span>
                    <span>Menunggu Konfirmasi</span>
                </a>
                <div class="sidebar-section">Keuangan</div>
                <a href="{{ route('owner.wallet.index') }}" class="nav-item {{ request()->routeIs('owner.wallet.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="bi bi-wallet2"></i></span>
                    <span>Wallet</span>
                </a>
                <a href="{{ route('owner.withdrawal.index') }}" class="nav-item {{ request()->routeIs('owner.withdrawal.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="bi bi-cash-stack"></i></span>
                    <span>Penarikan Dana</span>
                </a>
                <div class="sidebar-section">Kelola</div>
                <a href="{{ route('owner.kos.create') }}" class="nav-item {{ request()->routeIs('owner.kos.create') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="bi bi-plus-circle"></i></span>
                    <span>Tambah Kos</span>
                </a>

            {{-- ── PENYEWA ── --}}
            @elseif(Auth::user()->role === 'penyewa')
                <a href="{{ route('penyewa.dashboard') }}" class="nav-item {{ request()->routeIs('penyewa.dashboard') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="bi bi-search"></i></span>
                    <span>Cari Kos</span>
                </a>
                <div class="sidebar-section">Aktivitas</div>
                <a href="{{ route('penyewa.booking.index') }}" class="nav-item {{ request()->routeIs('penyewa.booking.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="bi bi-calendar3"></i></span>
                    <span>Riwayat Booking</span>
                </a>
                <div class="sidebar-section">Bantuan</div>
                <a href="{{ route('penyewa.kendala.index') }}"
                class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all font-bold text-sm no-underline
                        {{ Request::routeIs('penyewa.kendala.*') ? 'bg-[#1D4ED8] text-white shadow-sm' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800' }}">
                    <i class="bi bi-exclamation-triangle-fill text-lg"></i>
                    <span>Lapor Kendala</span>
                </a>
            @endif
        </nav>

        {{-- Logout --}}
        <div class="px-3 py-4" style="border-top: 1px solid rgba(234,224,207,0.08);">
            <form method="POST" action="{{ route('logout') }}"
                onsubmit="return confirm('Yakin ingin keluar dari akun Lakost Anda?')">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-slate-500 hover:bg-rose-50 hover:text-rose-600 transition-all font-bold text-sm">
                    <i class="bi bi-box-arrow-right text-lg"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- ════════════════════════════════════════════
         MAIN CONTENT
    ════════════════════════════════════════════ --}}
    <div id="main-content" class="flex-1 flex flex-col min-h-screen" style="margin-left: 256px;">

        {{-- Top Navbar --}}
        <header id="topnav" class="sticky top-0 z-30 px-5 py-3">
            <div class="flex items-center justify-between">

                {{-- Kiri --}}
                <div class="flex items-center gap-3">
                    <button id="sidebar-toggle-btn" class="w-9 h-9 rounded-xl flex items-center justify-center text-slate-500 hover:text-slate-800 hover:bg-white/80 border border-slate-200/80 transition-all">
                        <i class="bi bi-layout-sidebar text-sm" id="toggle-icon"></i>
                    </button>
                    <div class="hidden sm:flex items-center gap-2 text-sm text-slate-400">
                        <span>Lakost</span>
                        <i class="bi bi-chevron-right text-xs text-slate-300"></i>
                        <span class="text-slate-700 font-medium">@yield('page-title', 'Dashboard')</span>
                    </div>
                </div>

                {{-- Kanan --}}
                <div class="flex items-center gap-2">
                    {{-- Notif Bell --}}
                    <button class="relative w-9 h-9 rounded-xl flex items-center justify-center text-slate-500 hover:text-slate-800 hover:bg-white/80 border border-slate-200/80 transition-all">
                        <i class="bi bi-bell text-sm"></i>
                        @if(($totalNotif ?? 0) > 0)
                        <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-lakost-primary text-white text-[9px] font-bold flex items-center justify-center border-2 border-slate-100">
                            {{ $totalNotif }}
                        </span>
                        @endif
                    </button>

                    <div class="w-px h-6 bg-slate-200 mx-1"></div>

                    {{-- User Chip --}}
                    <div class="flex items-center gap-2.5 pl-1">
                        <div class="w-8 h-8 rounded-xl text-lakost-dark text-xs font-bold flex items-center justify-center" style="background: linear-gradient(135deg, #EAE0CF, #C5BBA4);">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </div>
                        <div class="hidden md:block">
                            <p class="text-sm font-semibold text-slate-700 leading-none">
                                {{ Str::limit(Auth::user()->name, 16) }}
                            </p>
                            <p class="text-xs text-slate-400 mt-0.5">{{ $roleLabel }}</p>
                        </div>
                    </div>
                </div>

            </div>
        </header>

        {{-- Flash Messages --}}
        <div class="px-6 pt-4 space-y-2">
            @if(session('success'))
            <div class="flash-msg flex items-center gap-3 px-4 py-3 rounded-2xl bg-emerald-50 border border-emerald-200/80 text-emerald-800 text-sm font-medium" id="flash-success">
                <div class="w-7 h-7 rounded-lg bg-emerald-100 flex items-center justify-center flex-shrink-0">
                    <i class="bi bi-check-lg text-emerald-600 text-sm"></i>
                </div>
                {{ session('success') }}
                <button onclick="this.parentElement.remove()" class="ml-auto text-emerald-400 hover:text-emerald-600 transition-colors">
                    <i class="bi bi-x text-base"></i>
                </button>
            </div>
            @endif
        </div>

        {{-- Page Content --}}
        <main class="flex-1 p-6">
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer class="px-6 py-4 border-t border-slate-200/60">
            <p class="text-xs text-slate-400 text-center">
                © {{ date('Y') }}
                <span class="font-semibold text-slate-600">Lakost</span>
                — Sistem Manajemen Penyewaan Kos
            </p>
        </footer>
    </div>

    {{-- Overlay mobile --}}
    <div id="sidebar-overlay" class="fixed inset-0 z-30 bg-slate-900/50 backdrop-blur-sm hidden lg:hidden"></div>

</div>

@else
    @yield('content')
@endauth

<script>
(function () {
    const sidebar  = document.getElementById('sidebar');
    const main     = document.getElementById('main-content');
    const toggleBtn= document.getElementById('sidebar-toggle-btn');
    const closeBtn = document.getElementById('sidebar-close-btn');
    const overlay  = document.getElementById('sidebar-overlay');
    const icon     = document.getElementById('toggle-icon');
    if (!sidebar) return;

    let open = localStorage.getItem('sb') !== 'false';

    function apply() {
        if (open) {
            sidebar.style.transform = 'translateX(0)';
            if (window.innerWidth >= 1024) main.style.marginLeft = '256px';
            if (overlay) overlay.classList.add('hidden');
            if (icon) icon.className = 'bi bi-layout-sidebar text-sm';
        } else {
            sidebar.style.transform = 'translateX(-100%)';
            main.style.marginLeft = '0';
            if (icon) icon.className = 'bi bi-layout-sidebar-reverse text-sm';
            if (window.innerWidth < 1024 && overlay) overlay.classList.remove('hidden');
        }
        localStorage.setItem('sb', open);
    }

    if (toggleBtn) toggleBtn.addEventListener('click', () => { open = !open; apply(); });
    if (closeBtn)  closeBtn.addEventListener('click',  () => { open = false; apply(); });
    if (overlay)   overlay.addEventListener('click',   () => { open = false; apply(); });

    window.addEventListener('resize', () => {
        if (window.innerWidth < 1024 && open && overlay) overlay.classList.remove('hidden');
        else if (overlay) overlay.classList.add('hidden');
        if (window.innerWidth >= 1024 && open) main.style.marginLeft = '256px';
    });

    apply();

    // Auto-hide flash
    setTimeout(() => {
        ['flash-success','flash-error'].forEach(id => {
            const el = document.getElementById(id);
            if (el) { el.style.opacity='0'; el.style.transition='opacity .5s'; setTimeout(()=>el.remove(),500); }
        });
    }, 4500);
})();
</script>

@stack('scripts')
</body>
</html>
