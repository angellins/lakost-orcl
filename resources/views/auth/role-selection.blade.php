<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Role — Lakost</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Sora:wght@400;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Bootstrap Icons (Untuk kebutuhan Icon) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Kustomisasi Animasi & Suntikan Warna Kustom Lakost -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        lakost: {
                            dark: '#4B5694',    // Deep Navy
                            primary: '#4B5694', // Royal Slate
                            muted: '#7288AE',   // Muted Blue
                            warm: '#EAE0CF'     // Warm Beige
                        }
                    },
                    animation: {
                        fadeUp: 'fadeUp 0.5s ease both',
                    },
                    keyframes: {
                        fadeUp: {
                            '0%': { opacity: '0', transform: 'translateY(24px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        }
                    }
                }
            }
        }
    </script>
</head>
<!-- Mengubah background utama dari biru template AI menjadi Deep Navy kustom (#111844) -->
<body class="bg-lakost-dark bg-gradient-to-br from-[#0B0F2B] via-lakost-dark to-[#1A2254] bg-fixed font-['Plus_Jakarta_Sans'] min-h-screen py-12 flex items-center justify-center overflow-y-auto relative before:content-[''] before:absolute before:inset-0 before:bg-[radial-gradient(circle,rgba(234,224,207,0.04)_1px,transparent_1px)] before:bg-[size:32px_32px] before:pointer-events-none select-none">

    {{-- Decorative Background Blobs (Menggunakan Warm Beige & Muted Blue agar harmoni) --}}
    <div class="absolute w-[500px] h-[500px] rounded-full bg-lakost-warm blur-[100px] opacity-[0.06] -top-[100px] -right-[100px] pointer-events-none"></div>
    <div class="absolute w-[350px] h-[350px] rounded-full bg-lakost-primary blur-[90px] opacity-20 -bottom-[80px] -left-[80px] pointer-events-none"></div>
    <div class="absolute w-[200px] h-[200px] rounded-full bg-lakost-muted blur-[80px] opacity-15 bottom-[40%] left-[40%] pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-[900px] px-6 sm:px-8">

        {{-- Brand Header --}}
        <div class="text-center mb-12">
            <div class="font-['Sora'] text-4xl sm:text-5xl font-extrabold text-white tracking-tight">
                <i class="bi bi-building"></i> Lakost<span class="text-lakost-warm">.</span>
            </div>
            <p class="text-white/60 text-sm sm:text-base mt-2">Sistem Manajemen Penyewaan Kamar Kos</p>
            <p class="font-['Sora'] text-xl sm:text-2xl font-bold text-white mt-6">Masuk sebagai siapa?</p>
        </div>

        {{-- Flash Error --}}
        @if(session('error'))
            <div class="bg-red-500/20 border border-red-500/50 text-red-200 text-center rounded-xl p-3 mb-6 text-sm backdrop-blur-sm">
                {{ session('error') }}
            </div>
        @endif

        {{-- Role Cards Grid (Otomatis 1 kolom di HP, 3 kolom di Desktop) --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            {{-- Admin Card --}}
            <a href="{{ route('login.form', 'admin') }}" class="group bg-white/[0.03] border border-white/15 rounded-[20px] p-8 text-center backdrop-blur-[10px] hover:bg-white/[0.07] hover:border-white/30 hover:-translate-y-2 hover:shadow-[0_20px_50px_rgba(0,0,0,0.3)] transition-all duration-300 block no-underline animate-fadeUp [animation-delay:0.1s]">
                <div class="w-20 h-20 rounded-[20px] bg-red-500/15 text-[#FCA5A5] flex items-center justify-center text-4xl mx-auto mb-6">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
                <div class="font-['Sora'] text-xl font-bold text-white mb-2">Admin</div>
                <p class="text-white/60 text-sm leading-relaxed mb-6">Kelola seluruh sistem, pengguna, dan data platform Lakost.</p>
                <div class="inline-flex items-center gap-1.5 text-white/80 text-sm font-semibold group-hover:gap-3 group-hover:text-lakost-warm transition-all">
                    Login sebagai Admin <i class="bi bi-arrow-right"></i>
                </div>
            </a>

            {{-- Owner Card (Dioptimalkan Menampilkan Sentuhan Warm Beige khas Lakost) --}}
            <a href="{{ route('login.form', 'owner') }}" class="group bg-white/[0.03] border border-white/15 rounded-[20px] p-8 text-center backdrop-blur-[10px] hover:bg-white/[0.07] hover:border-white/30 hover:-translate-y-2 hover:shadow-[0_20px_50px_rgba(0,0,0,0.3)] transition-all duration-300 block no-underline animate-fadeUp [animation-delay:0.2s]">
                <div class="w-20 h-20 rounded-[20px] bg-lakost-primary/30 text-lakost-warm flex items-center justify-center text-4xl mx-auto mb-6">
                    <i class="bi bi-house-fill"></i>
                </div>
                <div class="font-['Sora'] text-xl font-bold text-white mb-2">Owner</div>
                <p class="text-white/60 text-sm leading-relaxed mb-6">Kelola properti kos Anda — tambah, edit, dan pantau hunian.</p>
                <div class="inline-flex items-center gap-1.5 text-white/80 text-sm font-semibold group-hover:gap-3 group-hover:text-lakost-warm transition-all">
                    Login sebagai Owner <i class="bi bi-arrow-right"></i>
                </div>
            </a>

            {{-- Penyewa Card --}}
            <a href="{{ route('login.form', 'penyewa') }}" class="group bg-white/[0.03] border border-white/15 rounded-[20px] p-8 text-center backdrop-blur-[10px] hover:bg-white/[0.07] hover:border-white/30 hover:-translate-y-2 hover:shadow-[0_20px_50px_rgba(0,0,0,0.3)] transition-all duration-300 block no-underline animate-fadeUp [animation-delay:0.3s]">
                <div class="w-20 h-20 rounded-[20px] bg-emerald-500/15 text-[#6EE7B7] flex items-center justify-center text-4xl mx-auto mb-6">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div class="font-['Sora'] text-xl font-bold text-white mb-2">Penyewa</div>
                <p class="text-white/60 text-sm leading-relaxed mb-6">Temukan dan sewa kamar kos impian Anda dengan mudah.</p>
                <div class="inline-flex items-center gap-1.5 text-white/80 text-sm font-semibold group-hover:gap-3 group-hover:text-lakost-warm transition-all">
                    Login sebagai Penyewa <i class="bi bi-arrow-right"></i>
                </div>
            </a>

        </div>

        {{-- Back Button (Tombol Kembali Glassmorphism Bersih) --}}
        <div class="flex justify-center mt-12 animate-fadeUp [animation-delay:0.4s]">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 bg-white/5 border border-white/10 hover:bg-white/15 hover:border-white/30 text-white/70 hover:text-white px-6 py-3 rounded-xl text-sm font-medium tracking-wide shadow-lg backdrop-blur-sm transition-all duration-200 group no-underline">
                <i class="bi bi-arrow-left transition-transform duration-200 group-hover:-translate-x-1"></i>
                Kembali ke halaman utama
            </a>
        </div>
    </div>

</body>
</html>
