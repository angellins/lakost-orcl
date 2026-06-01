@extends('layouts.app')
@section('title', $kos->nama_kos . ' — Lakost')
@section('content')

<div class="space-y-6 animate-fade-up">

    {{-- ── 1. Top Bar / Navigasi Kembali ── --}}
    <div class="bg-gradient-to-r from-[#1E3A8A] to-[#1D4ED8] text-white rounded-2xl p-5 shadow-md flex items-center justify-between">
        <a href="{{ route('penyewa.dashboard') }}" class="inline-flex items-center gap-2 text-white/80 hover:text-white font-semibold text-sm transition-colors no-underline">
            <i class="bi bi-arrow-left text-base"></i> Kembali ke Katalog
        </a>
        <span class="text-xs bg-white/10 border border-white/20 px-3 py-1.5 rounded-full font-medium text-white">
            Detail Unit Kos
        </span>
    </div>

    {{-- ── 2. Grid Utama (2 Kolom: Kiri Detail, Kanan Sticky Action) ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

        {{-- SISI KIRI: Foto Carousel, Info Umum, Deskripsi, dan Peta Lokasi --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Slider Foto Properti (Bisa Banyak Foto & Auto-Slide) --}}
            @if($kos->fotos->isNotEmpty())
            <div id="lakostCarousel" class="relative rounded-2xl overflow-hidden shadow-sm bg-slate-100 border border-slate-200/60" style="height: 340px;">
                <div class="w-full h-full relative">
                    @foreach($kos->fotos as $i => $foto)
                    <div class="lakost-slide absolute inset-0 w-full h-full transition-opacity duration-700 ease-in-out {{ $i === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0' }}">
                        <img src="{{ asset('storage/' . $foto->path) }}" class="w-full h-full object-cover" alt="Foto {{ $i+1 }}">
                    </div>
                    @endforeach
                </div>

                {{-- Overlay Gradasi Lembut --}}
                <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-black/50 to-transparent pointer-events-none z-10"></div>

                {{-- Indikator Angka Foto Aktif --}}
                @if($kos->fotos->count() > 1)
                <div id="carouselIndicator" class="absolute bottom-4 right-4 z-20 bg-black/60 backdrop-blur-md px-3 py-1 rounded-full text-white text-[11px] font-bold font-mono">
                    1 / {{ $kos->fotos->count() }}
                </div>
                @endif
            </div>
            @else
            <div class="rounded-2xl flex flex-col items-center justify-center border border-blue-100/70 shadow-sm" style="height: 280px; background: linear-gradient(135deg, #1E3A8A, #1D4ED8);">
                <i class="bi bi-house-fill text-white/20 text-7xl mb-2"></i>
                <span class="text-white/50 text-xs font-medium">Belum ada foto properti</span>
            </div>
            @endif

            {{-- Informasi Utama Kos & Deskripsi --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-6">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 mb-4">
                    <div>
                        <h2 class="font-sora font-bold text-2xl text-[#1E3A8A] tracking-tight">{{ $kos->nama_kos }}</h2>
                        <p class="text-slate-400 text-sm mt-1.5 flex items-center gap-1 font-medium">
                            <i class="bi bi-geo-alt-fill text-rose-500 text-base"></i> {{ $kos->alamat }}
                        </p>
                    </div>
                    @if($kos->kategori)
                    <span class="w-fit inline-flex items-center bg-blue-50 border border-blue-100 text-[#1D4ED8] px-4 py-1.5 rounded-full font-bold text-xs shadow-sm self-start">
                        {{ $kos->kategori->nama }}
                    </span>
                    @endif
                </div>

                <div class="flex items-center gap-2 bg-slate-50 border border-slate-100 p-3 rounded-xl mb-6">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-[#1D4ED8] flex items-center justify-center flex-shrink-0 text-sm">
                        <i class="bi bi-person-badge-fill"></i>
                    </div>
                    <div class="text-xs">
                        <span class="text-slate-400 block font-medium">Pemilik Kos:</span>
                        <span class="font-bold text-slate-700 mt-0.5 block">{{ $kos->owner->name ?? '-' }}</span>
                    </div>
                </div>

                @if($kos->deskripsi)
                <div class="pt-5 border-t border-slate-100">
                    <h5 class="font-sora font-bold text-slate-800 text-sm uppercase tracking-wider mb-2 flex items-center gap-2">
                        <i class="bi bi-text-left text-[#1D4ED8]"></i> Aturan & Deskripsi Umum
                    </h5>
                    <p class="text-slate-500 text-sm leading-relaxed whitespace-pre-line">{{ $kos->deskripsi }}</p>
                </div>
                @endif
            </div>

            {{-- Peta Lokasi Google Maps Embed --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 overflow-hidden">
                <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-50">
                    <div>
                        <h4 class="font-sora font-bold text-slate-800 text-base flex items-center gap-2">
                            <i class="bi bi-map text-[#1D4ED8]"></i> Lokasi Properti Kos
                        </h4>
                        <p class="text-slate-400 text-xs mt-1 truncate max-w-md font-medium">
                            {{ $kos->alamat }}
                        </p>
                    </div>
                    <a href="https://maps.google.com/?q={{ urlencode($kos->alamat) }}"
                       target="_blank"
                       class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:border-[#1D4ED8]/40 hover:text-[#1D4ED8] text-xs font-bold transition-all bg-white shadow-sm flex-shrink-0 no-underline">
                        <i class="bi bi-box-arrow-up-right"></i> Buka di Google Maps
                    </a>
                </div>

{{-- BOKS PETA GOOGLE MAPS INDUK (SINKRONISASI KOORDINAT MUTLAK) --}}
<div class="w-full bg-slate-50 border-b border-slate-100 overflow-hidden" style="height: 320px;">
    @if(!empty($kos->latitude) && !empty($kos->longitude))
        {{-- FORMAT RESMI: Menggunakan embed resmi google dengan query coordinates murni --}}
        <iframe
            width="100%"
            height="100%"
            frameborder="0"
            style="border:0; display:block;"
            src="https://maps.google.com/maps?q={{ trim($kos->latitude) }},{{ trim($kos->longitude) }}&z=17&output=embed"
            allowfullscreen>
        </iframe>
    @else
        {{-- Jika koordinat kosong di Oracle, baru cari berdasarkan teks alamat --}}
        <iframe
            width="100%"
            height="100%"
            frameborder="0"
            style="border:0; display:block;"
            src="https://maps.google.com/maps?q={{ urlencode($kos->alamat) }}&z=15&output=embed"
            allowfullscreen>
        </iframe>
    @endif
</div>

                <div class="px-6 py-3 bg-slate-50/70 flex items-center gap-2">
                    <i class="bi bi-info-circle text-[#1D4ED8] text-sm flex-shrink-0"></i>
                    <p class="text-[11px] text-slate-400 leading-normal font-medium">
                        Titik peta digenerate otomatis secara real-time berdasarkan teks alamat sistem. Silakan hubungi pemilik kos untuk koordinat penjemputan presisi.
                    </p>
                </div>
            </div>

        </div>

        {{-- SISI KANAN: Sticky Booking Action Card --}}
        <div class="lg:col-span-1 lg:sticky lg:top-24">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-5 flex flex-col justify-between">

                <div>
                    <div class="text-slate-400 text-xs font-bold text-uppercase tracking-wider mb-1">HARGA MULAI</div>
                    <div class="font-sora font-bold text-2xl text-[#1D4ED8] mb-5 flex items-baseline gap-1">
                        {{ $kos->rentang_harga }}
                        <span class="text-xs font-normal text-slate-400">/bulan</span>
                    </div>

                    {{-- Tombol Utama Aksi Booking --}}
                    @if(($jumlahKamarTersedia ?? 0) === 1)
                        @php $kamarSatu = $kos->kamar()->where('status','tersedia')->first(); @endphp
                        @if($kamarSatu)
                            <a href="{{ route('penyewa.booking.form', $kamarSatu->id) }}"
                               class="w-full inline-flex items-center justify-center gap-2 py-3 rounded-xl bg-[#1D4ED8] hover:bg-[#1e40af] text-white font-bold text-sm transition-all shadow-sm shadow-[#1D4ED8]/20 text-center mb-2.5 no-underline">
                                <i class="bi bi-calendar-check-fill"></i> Booking Sekarang
                            </a>
                        @endif
                    @else
                        <a href="{{ route('penyewa.kos.variasi', $kos->id) }}"
                           class="w-full inline-flex items-center justify-center gap-2 py-3 rounded-xl bg-[#1D4ED8] hover:bg-[#1e40af] text-white font-bold text-sm transition-all shadow-sm shadow-[#1D4ED8]/20 text-center mb-2.5 no-underline">
                            <i class="bi bi-calendar-check-fill"></i> Pilih Kamar & Booking
                        </a>
                    @endif

                    {{-- Tombol Chat Pemilik Terintegrasi WhatsApp --}}
                    <a href="https://wa.me/?text=Halo, saya tertarik dengan unit properti kos {{ urlencode($kos->nama_kos) }} di Lakost."
                       target="_blank"
                       class="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-xl border-2 border-emerald-200 hover:border-emerald-500 text-emerald-600 hover:bg-emerald-50/30 font-bold text-sm transition-all text-center no-underline mb-4">
                        <i class="bi bi-whatsapp"></i> Chat Pemilik Kos
                    </a>
                </div>

                {{-- Status Ketersediaan Kamar --}}
                <div class="pt-3 border-t border-slate-100 space-y-2 text-xs font-medium text-slate-400">
                    <div class="flex items-center gap-2 text-slate-600">
                        <i class="bi bi-door-open-fill text-[#1D4ED8] text-sm"></i>
                        <span>{{ $jumlahKamarTersedia ?? 0 }} Kamar Kosong Tersedia</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="bi bi-calendar3 text-slate-400 text-sm"></i>
                        <span>Terdaftar sejak {{ $kos->created_at->format('d M Y') }}</span>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

{{-- Script JavaScript Ringan untuk Mekanisme Auto-Slide Carousel Tailwind --}}
<script>
document.addEventListener("DOMContentLoaded", function () {
    const slides = document.querySelectorAll('.lakost-slide');
    const indicator = document.getElementById('carouselIndicator');
    if (slides.length <= 1) return;

    let currentSlide = 0;

    setInterval(() => {
        // Hide slide saat ini
        slides[currentSlide].classList.remove('opacity-100', 'z-10');
        slides[currentSlide].classList.add('opacity-0', 'z-0');

        // Pindah ke slide berikutnya
        currentSlide = (currentSlide + 1) % slides.length;

        // Show slide baru
        slides[currentSlide].classList.remove('opacity-0', 'z-0');
        slides[currentSlide].classList.add('opacity-100', 'z-10');

        // Update teks indikator angka (misal: 2 / 5)
        if (indicator) {
            indicator.textContent = `${currentSlide + 1} / ${slides.length}`;
        }
    }, 3500); // Berganti otomatis setiap 3.5 detik
});
</script>

@endsection
