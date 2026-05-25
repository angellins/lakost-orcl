@extends('layouts.app')
@section('title','Admin Dashboard — Lakost')
@section('content')

<div style="background:linear-gradient(135deg,#1E3A8A,#1D4ED8 60%,#0EA5E9);color:#fff;padding:2rem 0;margin-bottom:2rem;">
    <div class="container">
        <h2><i class="bi bi-shield-check me-2"></i>Admin Dashboard</h2>
        <p class="mb-0 opacity-75">Selamat datang, <strong>{{ Auth::user()->name }}</strong></p>
    </div>
</div>

<div class="container pb-5">

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['label'=>'Total Kos','value'=>$stats['total_kos'],'icon'=>'bi-building','color'=>''],
            ['label'=>'Total Owner','value'=>$stats['total_owner'],'icon'=>'bi-house-fill','color'=>'green'],
            ['label'=>'Total Penyewa','value'=>$stats['total_penyewa'],'icon'=>'bi-people-fill','color'=>'yellow'],
            ['label'=>'Kategori','value'=>$stats['total_kategori'],'icon'=>'bi-tags-fill','color'=>''],
            ['label'=>'Fasilitas Default','value'=>$stats['total_fasilitas'],'icon'=>'bi-star-fill','color'=>'green'],
        ] as $s)
        <div class="col-6 col-md-4 col-lg">
            <div class="stat-card {{ $s['color'] }} d-flex justify-content-between align-items-center">
                <div><div class="stat-number">{{ $s['value'] }}</div><div class="stat-label">{{ $s['label'] }}</div></div>
                <i class="bi {{ $s['icon'] }} stat-icon"></i>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Quick Links --}}
    <div class="row g-3">
        <div class="col-md-6">
            <div class="card-lakost p-4">
                <h6 class="fw-bold mb-3" style="color:var(--primary-dark);">
                    <i class="bi bi-tags me-1"></i>Manajemen Kategori
                </h6>
                <p class="text-muted small mb-3">Kelola jenis kos: Putra, Putri, Campur.</p>
                <a href="{{ route('admin.kategori.index') }}" class="btn-primary-lakost btn btn-sm">
                    <i class="bi bi-arrow-right me-1"></i>Kelola Kategori
                </a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-lakost p-4">
                <h6 class="fw-bold mb-3" style="color:var(--primary-dark);">
                    <i class="bi bi-star me-1"></i>Manajemen Fasilitas
                </h6>
                <p class="text-muted small mb-3">Tambah fasilitas default yang bisa dipilih owner.</p>
                <a href="{{ route('admin.fasilitas.index') }}" class="btn-primary-lakost btn btn-sm">
                    <i class="bi bi-arrow-right me-1"></i>Kelola Fasilitas
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
