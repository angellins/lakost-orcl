@extends('layouts.app')
@section('title', $kos->nama_kos . ' — Lakost')
@section('content')

<div style="background:linear-gradient(135deg,#1E3A8A,#1D4ED8);color:#fff;padding:2rem 0;margin-bottom:2rem;">
    <div class="container">
        <a href="{{ route('penyewa.dashboard') }}" class="text-white opacity-75 text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
        </a>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">

        {{-- Kiri: Info Kos --}}
        <div class="col-lg-8">

            {{-- Foto Carousel --}}
            @if($kos->fotos->isNotEmpty())
            <div id="fotoCarousel" class="carousel slide mb-4 rounded-4 overflow-hidden shadow-sm" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @foreach($kos->fotos as $i => $foto)
                    <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                        <img src="{{ asset('storage/' . $foto->path) }}"
                             class="d-block w-100"
                             style="height:320px;object-fit:cover;"
                             alt="Foto {{ $i+1 }}">
                    </div>
                    @endforeach
                </div>
                @if($kos->fotos->count() > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#fotoCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#fotoCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
                @endif
            </div>
            @else
            <div class="rounded-4 mb-4 d-flex align-items-center justify-content-center"
                 style="height:280px;background:linear-gradient(135deg,#1E3A8A,#3B82F6);">
                <i class="bi bi-house-fill" style="font-size:6rem;color:rgba(255,255,255,.2);"></i>
            </div>
            @endif

            {{-- Info Umum --}}
            <div class="card-lakost p-4 mb-4">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                    <h3 style="font-family:'Sora',sans-serif;color:#1E3A8A;">{{ $kos->nama_kos }}</h3>
                    @if($kos->kategori)
                        <span style="background:#EFF6FF;color:#1D4ED8;padding:.3rem .9rem;border-radius:20px;font-weight:700;font-size:.85rem;">
                            {{ $kos->kategori->nama }}
                        </span>
                    @endif
                </div>
                <p class="text-muted mb-1">
                    <i class="bi bi-geo-alt-fill me-2 text-primary"></i>{{ $kos->alamat }}
                </p>
                <p class="text-muted small mb-0">
                    <i class="bi bi-person-fill me-2 text-primary"></i>Pemilik: {{ $kos->owner->name ?? '-' }}
                </p>

                @if($kos->deskripsi)
                <hr>
                <h6 class="fw-bold" style="color:#1E3A8A;">Aturan & Deskripsi Umum</h6>
                <p class="text-muted" style="line-height:1.8;">{{ $kos->deskripsi }}</p>
                @endif
            </div>

        </div>

        {{-- Kanan: Sticky Action --}}
        <div class="col-lg-4">
            <div class="card-lakost p-4" style="position:sticky;top:1.5rem;">

                <div class="text-muted small text-uppercase fw-semibold mb-1">Harga Mulai</div>
                <div style="font-size:1.6rem;font-weight:800;color:#1D4ED8;font-family:'Sora',sans-serif;margin-bottom:1.5rem;">
                    {{ $kos->rentang_harga }}
                    <span class="fw-normal text-muted" style="font-size:.8rem;">/bulan</span>
                </div>

                {{-- Tombol Booking --}}
                @if($jumlahKamarTersedia === 1)
                    @php $kamarSatu = $kos->kamar()->where('status','tersedia')->first(); @endphp
                    <a href="{{ route('penyewa.booking.form', $kamarSatu->id) }}"
                       class="btn-primary-lakost btn w-100 mb-2 text-center">
                        <i class="bi bi-calendar-check-fill me-1"></i> Booking Sekarang
                    </a>
                @else
                    <a href="{{ route('penyewa.kos.variasi', $kos->id) }}"
                       class="btn-primary-lakost btn w-100 mb-2 text-center">
                        <i class="bi bi-calendar-check-fill me-1"></i> Booking Sekarang
                    </a>
                @endif

                {{-- Tombol Chat Pemilik --}}
                <a href="https://wa.me/?text=Halo, saya tertarik dengan kos {{ urlencode($kos->nama_kos) }}"
                   target="_blank"
                   class="btn-outline-lakost btn w-100 text-center">
                    <i class="bi bi-whatsapp me-1"></i> Chat Pemilik
                </a>

                <hr class="my-3">
                <div class="text-muted small">
                    <i class="bi bi-door-open me-1 text-primary"></i>
                    {{ $jumlahKamarTersedia }} kamar tersedia
                </div>
                <div class="text-muted small mt-1">
                    <i class="bi bi-calendar3 me-1 text-primary"></i>
                    Dipost {{ $kos->created_at->format('d M Y') }}
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
