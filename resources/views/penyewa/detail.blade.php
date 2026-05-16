@extends('layouts.app')

@section('title', $kos->nama_kos . ' — Lakost')

@section('content')

<div style="background:linear-gradient(135deg,#1E3A8A 0%,#1D4ED8 100%);color:#fff;padding:2rem 0;margin-bottom:2rem;">
    <div class="container">
        <a href="{{ route('penyewa.dashboard') }}" class="text-white opacity-75 text-decoration-none me-3">
            <i class="bi bi-arrow-left"></i> Kembali ke Katalog
        </a>
    </div>
</div>

<div class="container pb-5">
    <div class="row g-4">
        {{-- Main Info --}}
        <div class="col-lg-8">
            <div class="card-lakost p-0 mb-4" style="overflow:hidden;">
                <div style="height:220px;background:linear-gradient(135deg,#1E3A8A,#3B82F6,#0EA5E9);display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-house-fill" style="font-size:6rem;color:rgba(255,255,255,.2);"></i>
                </div>
                <div class="p-4 p-lg-5">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                        <h3 style="font-family:'Sora',sans-serif;color:var(--primary-dark);">{{ $kos->nama_kos }}</h3>
                        {!! $kos->status_badge !!}
                    </div>
                    <p class="text-muted mb-1">
                        <i class="bi bi-geo-alt-fill me-2 text-primary"></i>{{ $kos->alamat }}
                    </p>
                    <p class="text-muted mb-4 small">
                        <i class="bi bi-person-fill me-2 text-primary"></i>Pemilik: {{ $kos->owner->name ?? '-' }}
                    </p>

                    @if($kos->deskripsi)
                        <h6 class="fw-bold mb-2" style="color:var(--primary-dark);">Deskripsi</h6>
                        <p class="text-muted" style="line-height:1.8;">{{ $kos->deskripsi }}</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">
            <div class="card-lakost p-4 mb-3" style="position:sticky;top:1rem;">
                <div class="fw-bold mb-1 text-muted small text-uppercase">Harga Sewa</div>
                <div style="font-size:2rem;font-weight:800;color:var(--primary);font-family:'Sora',sans-serif;">
                    {{ $kos->harga_format }}
                </div>
                <div class="text-muted small mb-4">per bulan</div>

                <button class="btn-primary-lakost btn w-100 mb-2">
                    <i class="bi bi-telephone-fill me-1"></i> Hubungi Owner
                </button>
                <a href="{{ route('penyewa.dashboard') }}" class="btn-outline-lakost btn w-100 text-center">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>

                <hr class="my-3">
                <div class="small text-muted">
                    <i class="bi bi-calendar3 me-1"></i>
                    Ditambahkan {{ $kos->created_at->format('d M Y') }}
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
