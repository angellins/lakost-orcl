@extends('layouts.app')
@section('title', 'Konfirmasi Booking — Lakost')
@section('content')

<div style="background:linear-gradient(135deg,#1E3A8A,#1D4ED8);color:#fff;padding:2rem 0;margin-bottom:2rem;">
    <div class="container d-flex align-items-center gap-3">
        <a href="javascript:history.back()" class="text-white opacity-75 text-decoration-none">
            <i class="bi bi-arrow-left fs-5"></i>
        </a>
        <div>
            <h2><i class="bi bi-calendar-check me-2"></i>Konfirmasi Booking</h2>
            <p class="mb-0 opacity-75">Periksa detail sebelum konfirmasi</p>
        </div>
    </div>
</div>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card-lakost p-4 p-lg-5">

                {{-- Info Kos --}}
                <div class="mb-4 p-3 rounded-3" style="background:#EFF6FF;">
                    <div class="fw-bold" style="color:#1E3A8A;font-size:1.1rem;">{{ $kamar->kos->nama_kos }}</div>
                    <div class="text-muted small mt-1">
                        <i class="bi bi-geo-alt me-1"></i>{{ $kamar->kos->alamat }}
                    </div>
                    <div class="text-muted small mt-1">
                        <i class="bi bi-person me-1"></i>Pemilik: {{ $kamar->kos->owner->name ?? '-' }}
                    </div>
                </div>

                {{-- Info Kamar --}}
                <div class="mb-4">
                    <h6 class="fw-bold mb-3" style="color:#1E3A8A;">Detail Kamar Yang Dipilih</h6>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Tipe Kamar</span>
                        <span class="fw-semibold">{{ $kamar->nama_kamar }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Harga per Bulan</span>
                        <span class="fw-bold" style="color:#1D4ED8;font-size:1.1rem;">{{ $kamar->harga_format }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Status</span>
                        <span class="badge-tersedia">Tersedia</span>
                    </div>
                    @if($kamar->deskripsi)
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Keterangan</span>
                        <span class="text-end" style="max-width:60%;font-size:.875rem;">{{ $kamar->deskripsi }}</span>
                    </div>
                    @endif
                </div>

                {{-- Fasilitas --}}
                @if($kamar->fasilitas->isNotEmpty())
                <div class="mb-4">
                    <h6 class="fw-bold mb-2" style="color:#1E3A8A;">Fasilitas Kamar</h6>
                    <div class="d-flex flex-wrap gap-1">
                        @foreach($kamar->fasilitas as $f)
                        <span style="background:#EFF6FF;color:#1D4ED8;border-radius:20px;padding:.25rem .7rem;font-size:.78rem;font-weight:600;">
                            <i class="bi {{ $f->icon }} me-1"></i>{{ $f->nama }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif

                <hr>

                {{-- Form Konfirmasi --}}
                <form method="POST" action="{{ route('penyewa.booking.store', $kamar->id) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Pesan untuk Pemilik (opsional)</label>
                        <textarea name="pesan" rows="3" class="form-control form-control-lakost"
                                  placeholder="Contoh: Saya ingin pindah tanggal 1 bulan depan...">{{ old('pesan') }}</textarea>
                    </div>

                    <div class="d-flex gap-3">
                        <a href="javascript:history.back()" class="btn btn-outline-secondary rounded-3 flex-fill text-center">
                            Batal
                        </a>
                        <button type="submit" class="btn-primary-lakost btn flex-fill">
                            <i class="bi bi-calendar-check-fill me-1"></i> Konfirmasi Booking
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
