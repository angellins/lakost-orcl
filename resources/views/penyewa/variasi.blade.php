@extends('layouts.app')
@section('title', 'Pilih Kamar — ' . $kos->nama_kos)
@section('content')

<div style="background:linear-gradient(135deg,#1E3A8A,#1D4ED8);color:#fff;padding:2rem 0;margin-bottom:2rem;">
    <div class="container d-flex align-items-center gap-3">
        <a href="{{ route('penyewa.kos.show', $kos->id) }}" class="text-white opacity-75 text-decoration-none">
            <i class="bi bi-arrow-left fs-5"></i>
        </a>
        <div>
            <h2><i class="bi bi-door-open me-2"></i>Pilih Tipe Kamar</h2>
            <p class="mb-0 opacity-75">{{ $kos->nama_kos }}</p>
        </div>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4 justify-content-center">
        @foreach($kamarList as $kamar)
        <div class="col-md-6 col-lg-5">
            <div class="card-lakost p-4 h-100" style="border:2px solid #DBEAFE;">

                {{-- Nama & Status --}}
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h5 class="fw-bold mb-0" style="color:#1E3A8A;">{{ $kamar->nama_kamar }}</h5>
                    <span class="badge-tersedia">Tersedia</span>
                </div>

                {{-- Harga --}}
                <div style="font-size:1.5rem;font-weight:800;color:#1D4ED8;font-family:'Sora',sans-serif;margin-bottom:.5rem;">
                    {{ $kamar->harga_format }}
                    <span class="fw-normal text-muted" style="font-size:.8rem;">/bulan</span>
                </div>

                {{-- Stok --}}
                <p class="text-muted small mb-3">
                    <i class="bi bi-layers me-1"></i>{{ $kamar->stok }} unit tersedia
                </p>

                {{-- Deskripsi --}}
                @if($kamar->deskripsi)
                    <p class="text-muted small mb-3" style="line-height:1.65;">{{ $kamar->deskripsi }}</p>
                @endif

                {{-- Fasilitas dari pivot kamar_fasilitas --}}
                @if($kamar->fasilitas->isNotEmpty())
                <div class="mb-4">
                    <div class="text-muted small fw-semibold mb-2">Fasilitas:</div>
                    <div class="d-flex flex-wrap gap-1">
                        @foreach($kamar->fasilitas as $f)
                        <span style="background:#EFF6FF;color:#1D4ED8;border-radius:20px;padding:.25rem .7rem;font-size:.78rem;font-weight:600;">
                            <i class="bi {{ $f->icon }} me-1"></i>{{ $f->nama }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Tombol Booking --}}
                <a href="{{ route('penyewa.booking.form', $kamar->id) }}"
                   class="btn-primary-lakost btn w-100 text-center mt-auto">
                    <i class="bi bi-calendar-check-fill me-1"></i> Booking Kamar Ini
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
