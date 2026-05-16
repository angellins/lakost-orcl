@extends('layouts.app')

@section('title', 'Katalog Kos — Lakost')

@section('content')

{{-- Page Header --}}
<div style="background:linear-gradient(135deg,#1E3A8A 0%,#1D4ED8 60%,#0EA5E9 100%);color:#fff;padding:2.5rem 0;margin-bottom:2.5rem;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="mb-1">
                    <i class="bi bi-search me-2"></i>Temukan Kos Impian Anda
                </h2>
                <p class="mb-0 opacity-75">
                    Halo, <strong>{{ $penyewa->name }}</strong>! Tersedia {{ $kosList->count() }} kos untuk Anda.
                </p>
            </div>
            <div class="col-lg-6 mt-3 mt-lg-0">
                {{-- Search & Filter --}}
                <form method="GET" action="{{ route('penyewa.dashboard') }}" class="d-flex gap-2">
                    <div class="flex-fill position-relative">
                        <i class="bi bi-search position-absolute" style="left:.8rem;top:50%;transform:translateY(-50%);color:#94A3B8;"></i>
                        <input
                            type="text"
                            name="search"
                            class="form-control rounded-3"
                            style="padding-left:2.3rem;border:none;"
                            placeholder="Cari nama atau lokasi kos..."
                            value="{{ request('search') }}"
                        >
                    </div>
                    <button type="submit" class="btn btn-light fw-bold px-3 rounded-3">
                        <i class="bi bi-funnel"></i>
                    </button>
                    @if(request('search') || request('harga_max'))
                        <a href="{{ route('penyewa.dashboard') }}" class="btn btn-outline-light rounded-3">
                            <i class="bi bi-x"></i>
                        </a>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>

<div class="container pb-5">

    {{-- Filter Harga --}}
    <div class="d-flex align-items-center gap-3 mb-4 flex-wrap">
        <span class="fw-semibold text-muted small">Filter Harga:</span>
        @php
            $hargaFilters = [
                500000  => '≤ Rp 500K',
                750000  => '≤ Rp 750K',
                1000000 => '≤ Rp 1 Juta',
                1500000 => '≤ Rp 1.5 Juta',
            ];
        @endphp
        @foreach($hargaFilters as $val => $label)
            <a href="{{ route('penyewa.dashboard', array_merge(request()->query(), ['harga_max' => $val])) }}"
               class="btn btn-sm rounded-pill {{ request('harga_max') == $val ? 'btn-primary' : 'btn-outline-primary' }}">
               {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Kos Cards Grid --}}
    @if($kosList->isEmpty())
        <div class="text-center py-5">
            <div style="font-size:4rem;color:#CBD5E1;margin-bottom:1.5rem;">
                <i class="bi bi-house-exclamation"></i>
            </div>
            <h5 style="color:#64748B;">Tidak ada kos yang tersedia</h5>
            <p class="text-muted">
                @if(request('search'))
                    Tidak ada hasil untuk "<strong>{{ request('search') }}</strong>". Coba kata kunci lain.
                @else
                    Saat ini belum ada kos yang tersedia. Coba lagi nanti.
                @endif
            </p>
            <a href="{{ route('penyewa.dashboard') }}" class="btn-primary-lakost btn mt-2">
                Lihat Semua Kos
            </a>
        </div>
    @else
        <div class="row g-4">
            @foreach($kosList as $index => $kos)
            <div class="col-md-6 col-lg-4 fade-up" style="animation-delay:{{ $index * 0.06 }}s;">
                <div class="card-lakost h-100 p-0" style="overflow:hidden;">

                    {{-- Placeholder Image / Color Block --}}
                    @php
                        $colors = [
                            'linear-gradient(135deg,#1E3A8A,#3B82F6)',
                            'linear-gradient(135deg,#065F46,#10B981)',
                            'linear-gradient(135deg,#7C3AED,#A78BFA)',
                            'linear-gradient(135deg,#92400E,#F59E0B)',
                            'linear-gradient(135deg,#1D4ED8,#0EA5E9)',
                        ];
                        $color = $colors[$index % count($colors)];
                    @endphp
                    <div style="height:160px;background:{{ $color }};position:relative;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-house-fill" style="font-size:4rem;color:rgba(255,255,255,.25);"></i>
                        {{-- Status Badge --}}
                        <span class="badge-tersedia position-absolute" style="top:1rem;right:1rem;">
                            <i class="bi bi-check-circle-fill me-1"></i>Tersedia
                        </span>
                        {{-- Owner Badge --}}
                        <span class="position-absolute" style="bottom:1rem;left:1rem;background:rgba(0,0,0,.3);color:#fff;border-radius:20px;padding:.25rem .7rem;font-size:.75rem;">
                            <i class="bi bi-person-fill me-1"></i>{{ $kos->owner->name ?? 'Owner' }}
                        </span>
                    </div>

                    <div class="p-4">
                        <h6 class="fw-bold mb-1" style="color:var(--primary-dark);font-size:1.05rem;">
                            {{ $kos->nama_kos }}
                        </h6>

                        <p class="text-muted small mb-2">
                            <i class="bi bi-geo-alt-fill me-1 text-primary"></i>
                            {{ Str::limit($kos->alamat, 55) }}
                        </p>

                        <div class="fw-bold mb-3" style="color:var(--primary);font-size:1.25rem;">
                            {{ $kos->harga_format }}
                            <span class="fw-normal text-muted" style="font-size:.8rem;">/bulan</span>
                        </div>

                        @if($kos->deskripsi)
                            <p class="text-muted small mb-3" style="line-height:1.65;">
                                {{ Str::limit($kos->deskripsi, 90) }}
                            </p>
                        @endif

                        {{-- Features pills --}}
                        <div class="d-flex flex-wrap gap-1 mb-3">
                            <span class="badge rounded-pill" style="background:#EFF6FF;color:#1D4ED8;font-size:.72rem;padding:.3rem .7rem;">
                                <i class="bi bi-wifi me-1"></i>WiFi
                            </span>
                            <span class="badge rounded-pill" style="background:#EFF6FF;color:#1D4ED8;font-size:.72rem;padding:.3rem .7rem;">
                                <i class="bi bi-fan me-1"></i>AC
                            </span>
                            <span class="badge rounded-pill" style="background:#EFF6FF;color:#1D4ED8;font-size:.72rem;padding:.3rem .7rem;">
                                <i class="bi bi-shield-check me-1"></i>Aman
                            </span>
                        </div>

                        <a href="{{ route('penyewa.kos.show', $kos->id) }}"
                           class="btn-primary-lakost btn w-100 text-center">
                            <i class="bi bi-eye me-1"></i> Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif

</div>

@endsection
