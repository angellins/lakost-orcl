@extends('layouts.app')

@section('title', 'Edit Kos — Lakost')

@section('content')

<div class="page-header">
    <div class="container">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('owner.dashboard') }}" class="text-white opacity-75 text-decoration-none">
                <i class="bi bi-arrow-left fs-5"></i>
            </a>
            <div>
                <h2><i class="bi bi-pencil-square me-2"></i>Edit Kos</h2>
                <p>Perbarui informasi: <strong>{{ $kos->nama_kos }}</strong></p>
            </div>
        </div>
    </div>
</div>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card-lakost p-4 p-lg-5 fade-up">

                {{-- Validation Errors --}}
                @if($errors->any())
                    <div class="alert-lakost-error mb-4">
                        <strong><i class="bi bi-exclamation-triangle-fill me-1"></i> Terdapat kesalahan:</strong>
                        <ul class="mb-0 mt-1 ps-3">
                            @foreach($errors->all() as $error)
                                <li class="small">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('owner.kos.update', $kos->id) }}">
                    @csrf
                    @method('PUT')

                    {{-- Nama Kos --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size:.875rem;color:#374151;">
                            <i class="bi bi-house me-1 text-primary"></i> Nama Kos <span class="text-danger">*</span>
                        </label>
                        <input
                            type="text"
                            name="nama_kos"
                            class="form-control form-control-lakost @error('nama_kos') is-invalid @enderror"
                            value="{{ old('nama_kos', $kos->nama_kos) }}"
                            required
                        >
                        @error('nama_kos')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Alamat --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size:.875rem;color:#374151;">
                            <i class="bi bi-geo-alt me-1 text-primary"></i> Alamat Lengkap <span class="text-danger">*</span>
                        </label>
                        <textarea
                            name="alamat"
                            rows="3"
                            class="form-control form-control-lakost @error('alamat') is-invalid @enderror"
                            required
                        >{{ old('alamat', $kos->alamat) }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Harga & Status --}}
                    <div class="row g-3 mb-4">
                        <div class="col-md-7">
                            <label class="form-label fw-semibold" style="font-size:.875rem;color:#374151;">
                                <i class="bi bi-currency-dollar me-1 text-primary"></i> Harga per Bulan (Rp) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text" style="border:2px solid #E2E8F0;border-right:0;border-radius:10px 0 0 10px;background:#EFF6FF;color:#1D4ED8;font-weight:600;">Rp</span>
                                <input
                                    type="number"
                                    name="harga_per_bulan"
                                    class="form-control form-control-lakost @error('harga_per_bulan') is-invalid @enderror"
                                    style="border-radius:0 10px 10px 0;"
                                    value="{{ old('harga_per_bulan', $kos->harga_per_bulan) }}"
                                    min="0"
                                    required
                                >
                                @error('harga_per_bulan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold" style="font-size:.875rem;color:#374151;">
                                <i class="bi bi-toggle-on me-1 text-primary"></i> Status <span class="text-danger">*</span>
                            </label>
                            <select name="status" class="form-select form-control-lakost @error('status') is-invalid @enderror" required>
                                <option value="tersedia" {{ old('status', $kos->status) == 'tersedia' ? 'selected' : '' }}>✅ Tersedia</option>
                                <option value="penuh"    {{ old('status', $kos->status) == 'penuh'    ? 'selected' : '' }}>🔴 Penuh</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold" style="font-size:.875rem;color:#374151;">
                            <i class="bi bi-card-text me-1 text-primary"></i> Deskripsi
                        </label>
                        <textarea
                            name="deskripsi"
                            rows="4"
                            class="form-control form-control-lakost"
                        >{{ old('deskripsi', $kos->deskripsi) }}</textarea>
                    </div>

                    {{-- Info created_at --}}
                    <div class="mb-4 p-3 rounded-3" style="background:#EFF6FF;font-size:.8rem;color:#64748B;">
                        <i class="bi bi-info-circle text-primary me-1"></i>
                        Kos ditambahkan pada {{ $kos->created_at->format('d F Y, H:i') }}
                    </div>

                    {{-- Action Buttons --}}
                    <div class="d-flex gap-3 justify-content-end">
                        <a href="{{ route('owner.dashboard') }}" class="btn btn-outline-secondary rounded-3 px-4">
                            Batal
                        </a>
                        <button type="submit" class="btn-primary-lakost btn px-5">
                            <i class="bi bi-floppy me-1"></i> Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 60%, var(--accent) 100%);
        color: #fff; padding: 2rem 0; margin-bottom: 2rem;
    }
    .form-control-lakost {
        border: 2px solid #E2E8F0; border-radius: 10px;
        padding: .7rem 1rem; font-family: 'Plus Jakarta Sans', sans-serif;
        transition: border-color .2s, box-shadow .2s;
    }
    .form-control-lakost:focus {
        border-color: #3B82F6;
        box-shadow: 0 0 0 3px rgba(59,130,246,.15);
    }
    .form-select.form-control-lakost { padding: .7rem 1rem; }
</style>
@endpush

@endsection
