<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login {{ ucfirst($role) }} — Lakost</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Sora:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Bootstrap Icons (Untuk Icon tetap jalan) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Konfigurasi Kustom Tailwind untuk Animasi -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    animation: {
                        fadeUp: 'fadeUp 0.4s ease both',
                    },
                    keyframes: {
                        fadeUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#eff6ff] font-['Plus_Jakarta_Sans'] min-h-screen flex flex-col md:flex-row overflow-y-auto">

    {{-- Left Decorative Panel (Otomatis tersembunyi di HP, muncul di Desktop) --}}
    <div class="hidden md:flex md:w-[45%] bg-gradient-to-br from-[#111844] via-[#4B5694] to-[#4B5694] flex-col items-center justify-center p-12 relative overflow-hidden before:content-[''] before:absolute before:inset-0 before:bg-[radial-gradient(circle,rgba(255,255,255,0.07)_1px,transparent_1px)] before:bg-[size:28px_28px]">
        @php
            $icons = ['admin' => 'bi-shield-lock-fill', 'owner' => 'bi-house-fill', 'penyewa' => 'bi-person-fill'];
            $icon  = 'bi-person';
            if (isset($role) && is_string($role) && array_key_exists($role, $icons)) {
                $icon = $icons[$role];
            }
        @endphp
        <div class="font-['Sora'] text-5xl font-extrabold text-white tracking-tight relative z-10">
            <i class="bi bi-building"></i> Lakost<span class="text-[#7DD3FC]">.</span>
        </div>
        <p class="text-white/70 text-sm mt-2 relative z-10">Sistem Manajemen Penyewaan Kamar Kos</p>
        <div class="w-[100px] h-[100px] rounded-[24px] bg-white/15 flex items-center justify-center text-5xl text-white mt-8 relative z-10">
            <i class="bi {{ $icon }}"></i>
        </div>
        <div class="mt-8 bg-white/15 border border-white/25 rounded-full px-6 py-2.5 text-center relative z-10">
            <div class="text-white/60 text-xs">Login sebagai</div>
            <div class="text-white text-xl font-bold font-['Sora']">{{ ucfirst($role) }}</div>
        </div>
    </div>

    {{-- Right Login Form Panel (Fleksibel & Bisa Di-scroll Penuh) --}}
    <div class="flex-1 min-h-screen flex items-center justify-center p-6 sm:p-8 bg-[#EFF6FF]">
        <div class="w-full max-w-[440px] animate-fadeUp">

            {{-- Role Indicator Badge --}}
            <div class="mb-6">
                @if($role === 'admin')
                    <span class="inline-flex items-center gap-1.5 bg-red-100 text-red-800 px-3.5 py-1.5 rounded-full text-xs font-bold">
                        <i class="bi {{ $icon }}"></i> {{ ucfirst($role) }}
                    </span>
                @elseif($role === 'owner')
                    <span class="inline-flex items-center gap-1.5 bg-amber-100 text-amber-800 px-3.5 py-1.5 rounded-full text-xs font-bold">
                        <i class="bi {{ $icon }}"></i> {{ ucfirst($role) }}
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 bg-emerald-100 text-emerald-800 px-3.5 py-1.5 rounded-full text-xs font-bold">
                        <i class="bi {{ $icon }}"></i> {{ ucfirst($role) }}
                    </span>
                @endif
            </div>

            <h2 class="font-['Sora'] text-3xl font-extrabold text-[#1E3A8A] mb-1.5">Selamat Datang!</h2>
            <p class="text-[#64748B] text-sm mb-8">Masuk ke akun <span class="text-[#1D4ED8] font-bold">{{ ucfirst($role) }}</span> Anda</p>

            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-900 rounded-xl p-3.5 mb-6 text-sm flex items-center gap-2">
                    <i class="bi bi-exclamation-triangle-fill text-red-500"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                {{-- Hidden role --}}
                <input type="hidden" name="role" value="{{ $role }}">

                {{-- Email Field --}}
                <div class="mb-5">
                    <label class="block font-semibold text-sm text-gray-700 mb-1.5">Email</label>
                    <div class="relative">
                        <i class="bi bi-envelope absolute left-4 top-1/2 -translate-y-1/2 text-[#94A3B8] text-lg pointer-events-none"></i>
                        <input
                            type="email"
                            name="email"
                            class="w-full bg-white border-2 {{ $errors->has('email') ? 'border-red-500' : 'border-[#E2E8F0]' }} rounded-xl py-3 pl-11 pr-4 text-sm font-medium transition-all focus:border-[#3B82F6] focus:shadow-[0_0_0_3px_rgba(59,130,246,0.15)] outline-none"
                            placeholder="contoh@email.com"
                            value="{{ old('email') }}"
                            required
                            autofocus
                        >
                    </div>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><i class="bi bi-x-circle"></i> {{ $message }}</p>
                    @enderror
                </div>

                {{-- Password Field --}}
                <div class="mb-5">
                    <label class="block font-semibold text-sm text-gray-700 mb-1.5">Password</label>
                    <div class="relative">
                        <i class="bi bi-lock absolute left-4 top-1/2 -translate-y-1/2 text-[#94A3B8] text-lg pointer-events-none"></i>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="w-full bg-white border-2 {{ $errors->has('password') ? 'border-red-500' : 'border-[#E2E8F0]' }} rounded-xl py-3 pl-11 pr-4 text-sm font-medium transition-all focus:border-[#3B82F6] focus:shadow-[0_0_0_3px_rgba(59,130,246,0.15)] outline-none"
                            placeholder="Masukkan password"
                            required
                        >
                    </div>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1"><i class="bi bi-x-circle"></i> {{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center gap-2 mb-6">
                    <input type="checkbox" name="remember" id="remember" class="w-4 h-4 rounded border-gray-300 text-[#1D4ED8] focus:ring-[#1D4ED8]" style="accent-color:#1D4ED8;">
                    <label for="remember" class="text-sm text-[#64748B] cursor-pointer select-none">Ingat saya</label>
                </div>

                {{-- Submit Button --}}
                <button type="submit" class="w-full bg-gradient-to-r from-[#1E3A8A] to-[#1D4ED8] text-white rounded-xl py-3.5 text-sm font-bold shadow-[0_4px_15px_rgba(29,78,216,0.35)] hover:translate-y-[-2px] hover:shadow-[0_8px_25px_rgba(29,78,216,0.45)] transition-all flex items-center justify-center gap-2">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Masuk sebagai {{ ucfirst($role) }}
                </button>
            </form>

            {{-- Divider --}}
            <div class="text-center my-6 text-[#94A3B8] text-xs font-medium relative before:content-[''] before:absolute before:top-1/2 before:left-0 before:w-[40%] before:h-[1px] before:bg-[#E2E8F0] after:content-[''] after:absolute after:top-1/2 after:right-0 after:w-[40%] after:h-[1px] after:bg-[#E2E8F0]">
                atau
            </div>

            {{-- Back to Role Link --}}
            <a href="{{ route('login.role') }}" class="block text-center text-[#1D4ED8] text-sm font-semibold py-2.5 rounded-xl hover:bg-[#EFF6FF] hover:text-[#1E3A8A] transition-all">
                <i class="bi bi-arrow-left me-1"></i>
                Pilih role lain
            </a>

            {{-- Register Link --}}
            @if($role !== 'admin')
            <p class="text-center mt-6 text-sm text-[#94A3B8]">
                Belum punya akun?
                <a href="{{ route('register.form', $role) }}" class="text-[#1D4ED8] font-semibold hover:underline">Daftar di sini</a>
            </p>
            @endif
        </div>
    </div>

</body>
</html>
