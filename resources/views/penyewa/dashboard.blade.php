@extends('layouts.app')
@section('title', 'Katalog Kos — Lakost')
@section('content')

{{-- Header --}}
<div style="background:linear-gradient(135deg,#1E3A8A,#1D4ED8 60%,#0EA5E9);color:#fff;padding:2.5rem 0;margin-bottom:2rem;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5">
                <h2 class="mb-1"><i class="bi bi-search me-2"></i>Temukan Kos Impian</h2>
                <p class="mb-0 opacity-75">Halo, <strong>{{ $penyewa->name }}</strong>! Ada {{ $kosList->count() }} kos tersedia.</p>
            </div>
            <div class="col-lg-7 mt-3 mt-lg-0">
                <form method="GET" action="{{ route('penyewa.dashboard') }}">
                    <div class="d-flex gap-2 flex-wrap">
                        <div class="flex-fill position-relative">
                            <i class="bi bi-search position-absolute" style="left:.8rem;top:50%;transform:translateY(-50%);color:#94A3B8;"></i>
                            <input type="text" name="search" class="form-control rounded-3"
                                   style="padding-left:2.3rem;border:none;"
                                   placeholder="Cari nama atau lokasi kos..."
                                   value="{{ request('search') }}">
                        </div>
                        <button type="submit" class="btn btn-light fw-bold rounded-3 px-3">
                            <i class="bi bi-funnel"></i>
                        </button>
                        @if(request()->hasAny(['search','harga_max','kategori_id']))
                            <a href="{{ route('penyewa.dashboard') }}" class="btn btn-outline-light rounded-3">
                                <i class="bi bi-x"></i> Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="container pb-5">

    {{-- Filter bar --}}
    <div class="d-flex align-items-center gap-2 mb-4 flex-wrap">
        <span class="text-muted small fw-semibold">Kategori:</span>
        <a href="{{ route('penyewa.dashboard', array_merge(request()->query(), ['kategori_id' => ''])) }}"
           class="btn btn-sm rounded-pill {{ !request('kategori_id') ? 'btn-primary' : 'btn-outline-primary' }}">
            Semua
        </a>
        @foreach($kategoriList as $kat)
            <a href="{{ route('penyewa.dashboard', array_merge(request()->query(), ['kategori_id' => $kat->id])) }}"
               class="btn btn-sm rounded-pill {{ request('kategori_id') == $kat->id ? 'btn-primary' : 'btn-outline-primary' }}">
                {{ $kat->nama }}
            </a>
        @endforeach

        <span class="text-muted small fw-semibold ms-2">Harga max:</span>
        @foreach([500000 => '500K', 750000 => '750K', 1000000 => '1 Juta', 1500000 => '1,5 Juta'] as $val => $label)
            <a href="{{ route('penyewa.dashboard', array_merge(request()->query(), ['harga_max' => $val])) }}"
               class="btn btn-sm rounded-pill {{ request('harga_max') == $val ? 'btn-primary' : 'btn-outline-primary' }}">
                ≤ Rp {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Grid Kos --}}
    @if($kosList->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-house-exclamation" style="font-size:4rem;color:#CBD5E1;"></i>
            <h5 class="mt-3" style="color:#64748B;">Tidak ada kos ditemukan</h5>
            <p class="text-muted small">Coba ubah filter pencarian.</p>
            <a href="{{ route('penyewa.dashboard') }}" class="btn-primary-lakost btn mt-2">Lihat Semua</a>
        </div>
    @else
        <div class="row g-4">
            @foreach($kosList as $index => $kos)
            @php
                $harga = $rentangHarga[$kos->id] ?? 'Cek kamar';
                $warna = ['linear-gradient(135deg,#1E3A8A,#3B82F6)','linear-gradient(135deg,#065F46,#10B981)','linear-gradient(135deg,#7C3AED,#A78BFA)','linear-gradient(135deg,#1D4ED8,#0EA5E9)'];
            @endphp
            <div class="col-md-6 col-lg-4">
                <div class="card-lakost h-100 p-0" style="overflow:hidden;">

                    {{-- Foto --}}
                    @if($kos->fotos->isNotEmpty())
                        <img src="{{ asset('storage/' . $kos->fotos->first()->path) }}"
                             style="width:100%;height:180px;object-fit:cover;"
                             alt="{{ $kos->nama_kos }}">
                    @else
                        <div style="height:180px;background:{{ $warna[$index % 4] }};display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-house-fill" style="font-size:4rem;color:rgba(255,255,255,.2);"></i>
                        </div>
                    @endif

                    <div class="p-4">
                        {{-- Nama & Kategori --}}
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <h6 class="fw-bold mb-0" style="color:#1E3A8A;font-size:1rem;">{{ $kos->nama_kos }}</h6>
                            @if($kos->kategori)
                                <span style="background:#EFF6FF;color:#1D4ED8;font-size:.7rem;padding:.2rem .6rem;border-radius:20px;font-weight:600;white-space:nowrap;margin-left:.5rem;">
                                    {{ $kos->kategori->nama }}
                                </span>
                            @endif
                        </div>

                        {{-- Alamat --}}
                        <p class="text-muted small mb-2">
                            <i class="bi bi-geo-alt-fill me-1 text-primary"></i>
                            {{ Str::limit($kos->alamat, 50) }}
                        </p>

                        {{-- Rentang Harga — DINAMIS dari kamar tersedia --}}
                        <div class="fw-bold mb-3" style="color:#1D4ED8;font-size:1.05rem;">
                            {{ $harga }}
                            <span class="fw-normal text-muted" style="font-size:.78rem;">/bulan</span>
                        </div>

                        {{-- Tombol --}}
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
