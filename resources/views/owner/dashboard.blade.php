@extends('layouts.app')
@section('title','Dashboard Owner — Lakost')
@section('content')

<div style="background:linear-gradient(135deg,#1E3A8A,#1D4ED8 60%,#0EA5E9);color:#fff;padding:2rem 0;margin-bottom:2rem;">
    <div class="container d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <h2><i class="bi bi-grid-3x3-gap me-2"></i>Dashboard Owner</h2>
            <p class="mb-0 opacity-75">Halo, <strong>{{ $owner->name }}</strong>!</p>
        </div>
        <a href="{{ route('owner.kos.create') }}" class="btn btn-light fw-bold px-4 py-2 rounded-3">
            <i class="bi bi-plus-circle-fill me-1 text-primary"></i>Tambah Kos Baru
        </a>
    </div>
</div>

<div class="container pb-5">

    {{-- Stats --}}
    <div class="row g-3 mb-4">
        @foreach([
            ['label'=>'Total Kos','value'=>$stats['total_kos'],'icon'=>'bi-building','c'=>''],
            ['label'=>'Total Kamar','value'=>$stats['total_kamar'],'icon'=>'bi-door-open','c'=>''],
            ['label'=>'Kamar Tersedia','value'=>$stats['kamar_tersedia'],'icon'=>'bi-check-circle','c'=>'green'],
            ['label'=>'Kamar Penuh','value'=>$stats['kamar_penuh'],'icon'=>'bi-x-circle','c'=>'yellow'],
        ] as $s)
        <div class="col-6 col-lg-3">
            <div class="stat-card {{ $s['c'] }} d-flex justify-content-between align-items-center">
                <div><div class="stat-number">{{ $s['value'] }}</div><div class="stat-label">{{ $s['label'] }}</div></div>
                <i class="bi {{ $s['icon'] }} stat-icon"></i>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Daftar Kos --}}
    @if($kosList->isEmpty())
        <div class="card-lakost p-5 text-center">
            <i class="bi bi-house-slash" style="font-size:4rem;color:#CBD5E1;"></i>
            <h5 class="mt-3" style="color:#64748B;">Belum ada kos</h5>
            <p class="text-muted small mb-3">Tambahkan properti kos pertama Anda.</p>
            <a href="{{ route('owner.kos.create') }}" class="btn-primary-lakost btn">Tambah Kos</a>
        </div>
    @else
        <div class="row g-3">
            @foreach($kosList as $kos)
            <div class="col-md-6 col-lg-4">
                <div class="card-lakost p-0 h-100" style="overflow:hidden;">

                    {{-- Foto --}}
                    @if($kos->fotos->isNotEmpty())
                        <img src="{{ asset('storage/'.$kos->fotos->first()->path) }}"
                             style="width:100%;height:160px;object-fit:cover;" alt="Foto {{ $kos->nama_kos }}">
                    @else
                        <div style="height:160px;background:linear-gradient(135deg,#1E3A8A,#3B82F6);display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-house-fill" style="font-size:4rem;color:rgba(255,255,255,.2);"></i>
                        </div>
                    @endif

                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <h6 class="fw-bold mb-0" style="color:var(--primary-dark);">{{ $kos->nama_kos }}</h6>
                            @if($kos->kategori)
                                <span style="background:var(--surface-2);color:var(--primary);font-size:.7rem;padding:.2rem .6rem;border-radius:20px;font-weight:600;">
                                    {{ $kos->kategori->nama }}
                                </span>
                            @endif
                        </div>

                        <p class="text-muted small mb-2"><i class="bi bi-geo-alt me-1"></i>{{ Str::limit($kos->alamat, 45) }}</p>

                        <p class="fw-bold mb-1" style="color:var(--primary);">
                            Mulai {{ $kos->harga_mulai }}<span class="fw-normal text-muted" style="font-size:.78rem;">/bulan</span>
                        </p>

                        {{-- Kamar summary --}}
                        <div class="d-flex gap-2 mb-3 flex-wrap">
                            <span class="badge-tersedia"><i class="bi bi-door-open me-1"></i>{{ $kos->kamar->count() }} kamar</span>
                            @if($kos->kamar->where('status','tersedia')->count() > 0)
                                <span class="badge-tersedia">{{ $kos->kamar->where('status','tersedia')->count() }} tersedia</span>
                            @else
                                <span class="badge-penuh">Semua penuh</span>
                            @endif
                        </div>

                        {{-- Actions --}}
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="{{ route('owner.kos.kamar.index', $kos->id) }}" class="btn-primary-lakost btn btn-sm flex-fill text-center">
                                <i class="bi bi-door-open me-1"></i>Kamar
                            </a>
                            <a href="{{ route('owner.kos.edit', $kos->id) }}" class="btn-outline-lakost btn btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('owner.kos.destroy', $kos->id) }}"
                                  onsubmit="return confirm('Hapus kos {{ addslashes($kos->nama_kos) }} beserta semua kamarnya?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger rounded-3"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif

</div>
@endsection
