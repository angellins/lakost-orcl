<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login {{ ucfirst($role) }} — Lakost</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --primary:       #1D4ED8;
            --primary-light: #3B82F6;
            --primary-dark:  #1E3A8A;
            --accent:        #0EA5E9;
            --surface:       #EFF6FF;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            background: var(--surface);
        }

        /* Left Panel */
        .left-panel {
            width: 45%;
            background: linear-gradient(145deg, var(--primary-dark) 0%, var(--primary) 60%, var(--accent) 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }
        @media (max-width: 768px) { .left-panel { display: none; } }

        .left-panel::before {
            content:'';
            position:absolute; inset:0;
            background-image: radial-gradient(circle, rgba(255,255,255,.07) 1px, transparent 1px);
            background-size: 28px 28px;
        }
        .left-panel .lp-logo {
            font-family: 'Sora', sans-serif;
            font-size: 3rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -1px;
            position: relative;
            z-index: 1;
        }
        .left-panel .lp-logo span { color: #7DD3FC; }
        .left-panel .lp-tagline {
            color: rgba(255,255,255,.7);
            font-size: .95rem;
            margin-top: .5rem;
            position: relative;
            z-index: 1;
        }
        .left-panel .role-pill {
            margin-top: 2rem;
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 50px;
            padding: .6rem 1.5rem;
            position: relative; z-index:1;
        }
        .left-panel .role-pill .rp-label { color: rgba(255,255,255,.6); font-size:.8rem; }
        .left-panel .role-pill .rp-value {
            color: #fff; font-size: 1.2rem; font-weight: 700;
            font-family: 'Sora', sans-serif;
        }

        /* Role icons */
        .lp-icon-wrap {
            width: 100px; height: 100px;
            border-radius: 24px;
            background: rgba(255,255,255,.15);
            display: flex; align-items: center; justify-content: center;
            font-size: 3rem; color: #fff;
            margin-top: 2rem;
            position: relative; z-index:1;
        }

        /* Right Panel */
        .right-panel {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .login-box {
            width: 100%;
            max-width: 440px;
            animation: fadeUp .4s ease both;
        }

        @keyframes fadeUp {
            from { opacity:0; transform:translateY(20px); }
            to   { opacity:1; transform:translateY(0); }
        }

        .login-box h2 {
            font-family: 'Sora', sans-serif;
            font-size: 1.9rem;
            font-weight: 800;
            color: var(--primary-dark);
            margin-bottom: .4rem;
        }
        .login-box .subtitle {
            color: #64748B;
            font-size: .9rem;
            margin-bottom: 2rem;
        }
        .login-box .subtitle .role-highlight {
            color: var(--primary);
            font-weight: 700;
        }

        /* Form */
        .form-label-lakost {
            font-weight: 600;
            font-size: .875rem;
            color: #374151;
            margin-bottom: .4rem;
        }
        .input-group-lakost {
            position: relative;
            margin-bottom: 1.2rem;
        }
        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94A3B8;
            font-size: 1.1rem;
            pointer-events: none;
        }
        .form-control-lakost {
            width: 100%;
            border: 2px solid #E2E8F0;
            border-radius: 12px;
            padding: .8rem 1rem .8rem 2.8rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: .95rem;
            transition: border-color .2s, box-shadow .2s;
            background: #fff;
        }
        .form-control-lakost:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(59,130,246,.15);
            outline: none;
        }
        .form-control-lakost.is-invalid {
            border-color: #EF4444;
        }
        .error-msg {
            color: #EF4444;
            font-size: .8rem;
            margin-top: .3rem;
        }

        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
            border: none;
            color: #fff;
            border-radius: 12px;
            padding: .9rem;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all .2s;
            box-shadow: 0 4px 15px rgba(29,78,216,.35);
            margin-top: .5rem;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(29,78,216,.45);
        }

        .divider {
            text-align: center;
            margin: 1.5rem 0;
            color: #94A3B8;
            font-size: .85rem;
            position: relative;
        }
        .divider::before, .divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 40%;
            height: 1px;
            background: #E2E8F0;
        }
        .divider::before { left:0; }
        .divider::after  { right:0; }

        .back-role-link {
            display: block;
            text-align: center;
            color: var(--primary);
            font-size: .875rem;
            font-weight: 600;
            text-decoration: none;
            padding: .6rem;
            border-radius: 10px;
            transition: background .2s;
        }
        .back-role-link:hover {
            background: var(--surface);
            color: var(--primary-dark);
        }

        .role-indicator {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .35rem .9rem;
            border-radius: 20px;
            font-size: .8rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }
        .role-admin   { background: #FEE2E2; color: #991B1B; }
        .role-owner   { background: #FEF3C7; color: #92400E; }
        .role-penyewa { background: #D1FAE5; color: #065F46; }
    </style>
</head>
<body>
    {{-- Left Decorative Panel --}}
    <div class="left-panel">
        @php
            $icons = ['admin' => 'bi-shield-lock-fill', 'owner' => 'bi-house-fill', 'penyewa' => 'bi-person-fill'];
            $icon  = 'bi-person';
            if (isset($role) && is_string($role) && array_key_exists($role, $icons)) {
                $icon = $icons[$role];
            }
        @endphp
        <div class="lp-logo"><i class="bi bi-building"></i> Lakost<span>.</span></div>
        <p class="lp-tagline">Sistem Manajemen Penyewaan Kamar Kos</p>
        <div class="lp-icon-wrap">
            <i class="bi {{ $icon }}"></i>
        </div>
        <div class="role-pill text-center mt-3">
            <div class="rp-label">Login sebagai</div>
            <div class="rp-value">{{ ucfirst($role) }}</div>
        </div>
    </div>

    {{-- Right Login Form --}}
    <div class="right-panel">
        <div class="login-box">

            {{-- Role Indicator Badge --}}
            <div>
                <span class="role-indicator role-{{ $role }}">
                    <i class="bi {{ $icon }}"></i>
                    {{ ucfirst($role) }}
                </span>
            </div>

            <h2>Selamat Datang!</h2>
            <p class="subtitle">Masuk ke akun <span class="role-highlight">{{ ucfirst($role) }}</span> Anda</p>

            {{-- Validation Errors --}}
            @if($errors->any())
                <div style="background:#FEE2E2;border-left:4px solid #EF4444;color:#991B1B;border-radius:10px;padding:.8rem 1rem;margin-bottom:1rem;font-size:.9rem;">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                {{-- Hidden role --}}
                <input type="hidden" name="role" value="{{ $role }}">

                {{-- Email --}}
                <div>
                    <label class="form-label-lakost">Email</label>
                    <div class="input-group-lakost">
                        <i class="bi bi-envelope input-icon"></i>
                        <input
                            type="email"
                            name="email"
                            class="form-control-lakost @error('email') is-invalid @enderror"
                            placeholder="contoh@email.com"
                            value="{{ old('email') }}"
                            required
                            autofocus
                        >
                    </div>
                    @error('email')
                        <p class="error-msg"><i class="bi bi-x-circle"></i> {{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label class="form-label-lakost">Password</label>
                    <div class="input-group-lakost">
                        <i class="bi bi-lock input-icon"></i>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control-lakost @error('password') is-invalid @enderror"
                            placeholder="Masukkan password"
                            required
                        >
                    </div>
                    @error('password')
                        <p class="error-msg"><i class="bi bi-x-circle"></i> {{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember Me --}}
                <div class="d-flex align-items-center gap-2 mb-1">
                    <input type="checkbox" name="remember" id="remember" style="accent-color:var(--primary);">
                    <label for="remember" style="font-size:.875rem;color:#64748B;cursor:pointer;">Ingat saya</label>
                </div>

                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right me-1"></i>
                    Masuk sebagai {{ ucfirst($role) }}
                </button>
            </form>

            <div class="divider">atau</div>

            <a href="{{ route('login.role') }}" class="back-role-link">
                <i class="bi bi-arrow-left me-1"></i>
                Pilih role lain
            </a>

            @if($role !== 'admin')
            <p class="text-center mt-3" style="font-size:.85rem;color:#94A3B8;">
                Belum punya akun?
                <a href="{{ route('register.form', $role) }}" style="color:var(--primary);font-weight:600;">Daftar di sini</a>
            </p>
            @endif
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
