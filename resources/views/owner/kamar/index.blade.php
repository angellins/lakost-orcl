{{-- resources/views/owner/kamar/index.blade.php --}}
@extends('layouts.app')
@section('title','Kamar — '.$kos->nama_kos)
@section('content')

<div style="background:linear-gradient(135deg,#1E3A8A,#1D4ED8 60%,#0EA5E9);color:#fff;padding:2rem 0;margin-bottom:2rem;">
    <div class="container d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('owner.dashboard') }}" class="text-white opacity-75 text-decoration-none"><i class="bi bi-arrow-left fs-5"></i></a>
            <div>
                <h2><i class="bi bi-door-open me-2"></i>Daftar Kamar</h2>
                <p class="mb-0 opacity-75">{{ $kos->nama_kos }}</p>
            </div>
        </div>
        <a href="{{ route('owner.kos.kamar.create', $kos->id) }}" class="btn btn-light fw-bold px-4 rounded-3">
            <i class="bi bi-plus-circle-fill me-1 text-primary"></i>Tambah Kamar
        </a>
    </div>
</div>

<div class="container pb-5">
    @if($kamarList->isEmpty())
        <div class="card-lakost p-5 text-center">
            <i class="bi bi-door-closed" style="font-size:4rem;color:#CBD5E1;"></i>
            <h5 class="mt-3" style="color:#64748B;">Belum ada kamar</h5>
            <p class="text-muted small mb-3">Tambahkan tipe kamar beserta fasilitas dan harganya.</p>
            <a href="{{ route('owner.kos.kamar.create', $kos->id) }}" class="btn-primary-lakost btn">Tambah Kamar</a>
        </div>
    @else
        <div class="row g-3">
            @foreach($kamarList as $kamar)
            <div class="col-md-6">
                <div class="card-lakost p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h6 class="fw-bold mb-0" style="color:var(--primary-dark);">{{ $kamar->nama_kamar }}</h6>
                            <div class="fw-bold mt-1" style="color:var(--primary);font-size:1.1rem;">
                                {{ $kamar->harga_format }}<span class="fw-normal text-muted" style="font-size:.78rem;">/bulan</span>
                            </div>
                        </div>
                        <div class="d-flex flex-column align-items-end gap-1">
                            <span class="{{ $kamar->status === 'tersedia' ? 'badge-tersedia' : 'badge-penuh' }}">
                                {{ ucfirst($kamar->status) }}
                            </span>
                            <span class="text-muted" style="font-size:.78rem;">Stok: {{ $kamar->stok }} unit</span>
                        </div>
                    </div>

                    @if($kamar->deskripsi)
                        <p class="text-muted small mb-3">{{ $kamar->deskripsi }}</p>
                    @endif

                    {{-- Fasilitas chips --}}
                    @if($kamar->fasilitas->isNotEmpty())
                    <div class="d-flex flex-wrap gap-1 mb-3">
                        @foreach($kamar->fasilitas as $f)
                        <span style="background:var(--surface-2);color:var(--primary);border-radius:20px;padding:.25rem .7rem;font-size:.75rem;font-weight:600;">
                            <i class="bi {{ $f->icon }} me-1"></i>{{ $f->nama }}
                        </span>
                        @endforeach
                    </div>
                    @endif

                    <div class="d-flex gap-2">
                        <a href="{{ route('owner.kos.kamar.edit', [$kos->id, $kamar->id]) }}" class="btn-outline-lakost btn btn-sm flex-fill text-center">
                            <i class="bi bi-pencil me-1"></i>Edit
                        </a>
                        <form method="POST" action="{{ route('owner.kos.kamar.destroy', [$kos->id, $kamar->id]) }}"
                              onsubmit="return confirm('Hapus kamar {{ addslashes($kamar->nama_kamar) }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger rounded-3"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
