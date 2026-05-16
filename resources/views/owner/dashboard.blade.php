@extends('layouts.app')

@section('title', 'Dashboard Owner — Lakost')

@section('content')

{{-- Page Header --}}
<div class="page-header">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h2><i class="bi bi-grid-3x3-gap me-2"></i>Dashboard Owner</h2>
                <p>Halo, <strong>{{ $owner->name }}</strong>! Kelola semua properti kos Anda di sini.</p>
            </div>
            <a href="{{ route('owner.kos.create') }}" class="btn btn-light fw-bold px-4 py-2 rounded-3">
                <i class="bi bi-plus-circle-fill me-1 text-primary"></i> Tambah Kos Baru
            </a>
        </div>
    </div>
</div>

<div class="container pb-5">

    {{-- Statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4 fade-up fade-up-1">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number">{{ $stats['total'] }}</div>
                    <div class="stat-label">Total Kos Saya</div>
                </div>
                <i class="bi bi-building stat-icon"></i>
            </div>
        </div>
        <div class="col-md-4 fade-up fade-up-2">
            <div class="stat-card green d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number">{{ $stats['tersedia'] }}</div>
                    <div class="stat-label">Kos Tersedia</div>
                </div>
                <i class="bi bi-check-circle stat-icon"></i>
            </div>
        </div>
        <div class="col-md-4 fade-up fade-up-3">
            <div class="stat-card yellow d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number">{{ $stats['penuh'] }}</div>
                    <div class="stat-label">Kos Penuh</div>
                </div>
                <i class="bi bi-x-circle stat-icon"></i>
            </div>
        </div>
    </div>

    {{-- Daftar Kos --}}
    <div class="fade-up">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="fw-bold mb-0" style="color:var(--primary-dark);">
                <i class="bi bi-house-heart me-1"></i> Daftar Kos Saya
            </h5>
            <span class="text-muted small">{{ $kosList->count() }} properti</span>
        </div>

        @if($kosList->isEmpty())
            {{-- Empty State --}}
            <div class="card-lakost p-5 text-center">
                <div style="font-size:4rem;color:#CBD5E1;margin-bottom:1rem;">
                    <i class="bi bi-house-slash"></i>
                </div>
                <h5 style="color:#64748B;">Belum ada kos yang ditambahkan</h5>
                <p class="text-muted small mb-3">Mulai tambahkan properti kos Anda dan dapatkan penyewa!</p>
                <a href="{{ route('owner.kos.create') }}" class="btn-primary-lakost btn">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Kos Pertama
                </a>
            </div>
        @else
            <div class="row g-3">
                @foreach($kosList as $kos)
                <div class="col-md-6 col-lg-4">
                    <div class="card-lakost p-0 h-100" style="overflow:hidden;">
                        {{-- Card Top Color Bar --}}
                        <div style="height:6px;background:{{ $kos->status === 'tersedia' ? 'linear-gradient(90deg,#10B981,#34D399)' : 'linear-gradient(90deg,#EF4444,#F87171)' }};"></div>

                        <div class="p-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="fw-bold mb-0" style="color:var(--primary-dark);font-size:1rem;">
                                    {{ $kos->nama_kos }}
                                </h6>
                                {!! $kos->status_badge !!}
                            </div>

                            <p class="text-muted small mb-1">
                                <i class="bi bi-geo-alt me-1"></i>{{ Str::limit($kos->alamat, 50) }}
                            </p>

                            <p class="fw-bold mb-3" style="color:var(--primary);font-size:1.1rem;">
                                {{ $kos->harga_format }}<span class="fw-normal text-muted" style="font-size:.8rem;">/bulan</span>
                            </p>

                            @if($kos->deskripsi)
                                <p class="text-muted small mb-3" style="line-height:1.6;">
                                    {{ Str::limit($kos->deskripsi, 80) }}
                                </p>
                            @endif

                            <div class="text-muted" style="font-size:.75rem;margin-bottom:.8rem;">
                                <i class="bi bi-calendar3 me-1"></i>
                                Ditambahkan {{ $kos->created_at->format('d M Y') }}
                            </div>

                            {{-- Action Buttons --}}
                            <div class="d-flex gap-2">
                                <a href="{{ route('owner.kos.edit', $kos->id) }}"
                                   class="btn btn-sm btn-outline-lakost flex-fill text-center">
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </a>
                                <form method="POST" action="{{ route('owner.kos.destroy', $kos->id) }}"
                                      onsubmit="return confirm('Hapus kos {{ addslashes($kos->nama_kos) }}? Tindakan ini tidak bisa dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger rounded-3">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

@push('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 60%, var(--accent) 100%);
        color: #fff; padding: 2rem 0; margin-bottom: 2rem;
    }
</style>
@endpush

@endsection
