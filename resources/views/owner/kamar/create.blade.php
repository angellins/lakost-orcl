@extends('layouts.app')
@section('title','Tambah Kamar')
@section('content')

<div style="background:linear-gradient(135deg,#1E3A8A,#1D4ED8 60%,#0EA5E9);color:#fff;padding:2rem 0;margin-bottom:2rem;">
    <div class="container d-flex align-items-center gap-3">
        <a href="{{ route('owner.kos.kamar.index', $kos->id) }}" class="text-white opacity-75 text-decoration-none"><i class="bi bi-arrow-left fs-5"></i></a>
        <div>
            <h2><i class="bi bi-plus-circle me-2"></i>Tambah Kamar</h2>
            <p class="mb-0 opacity-75">{{ $kos->nama_kos }}</p>
        </div>
    </div>
</div>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card-lakost p-4 p-lg-5">
                @if($errors->any())
                    <div class="alert-lakost-error mb-4">
                        <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li class="small">{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('owner.kos.kamar.store', $kos->id) }}">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Nama / Tipe Kamar <span class="text-danger">*</span></label>
                            <input type="text" name="nama_kamar" class="form-control form-control-lakost"
                                   placeholder="Contoh: Kamar Standar / Tipe A" value="{{ old('nama_kamar') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Harga per Bulan (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text" style="border:2px solid #E2E8F0;border-right:0;border-radius:10px 0 0 10px;background:#EFF6FF;color:#1D4ED8;font-weight:700;">Rp</span>
                                <input type="number" name="harga_per_bulan" class="form-control form-control-lakost"
                                       style="border-radius:0 10px 10px 0;" placeholder="750000"
                                       value="{{ old('harga_per_bulan') }}" min="0" required>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Jumlah Unit (Stok) <span class="text-danger">*</span></label>
                            <input type="number" name="stok" class="form-control form-control-lakost"
                                   placeholder="1" value="{{ old('stok', 1) }}" min="1" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select form-control-lakost" required>
                                <option value="tersedia" {{ old('status') != 'penuh' ? 'selected' : '' }}>✅ Tersedia</option>
                                <option value="penuh"    {{ old('status') == 'penuh'  ? 'selected' : '' }}>🔴 Penuh</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Deskripsi Singkat</label>
                            <input type="text" name="deskripsi" class="form-control form-control-lakost"
                                   placeholder="Ukuran 3x4m, lantai 2..." value="{{ old('deskripsi') }}">
                        </div>
                    </div>

                    {{-- ── FASILITAS ─────────────────────────── --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">
                            <i class="bi bi-star me-1 text-primary"></i>Fasilitas Kamar
                        </label>
                        <div class="p-3 rounded-3" style="border:2px solid #E2E8F0;background:#FAFCFF;">
                            @if($fasilitasList->isEmpty())
                                <p class="text-muted small mb-0">Belum ada fasilitas. Admin belum menambahkan atau tambahkan manual di bawah.</p>
                            @else
                                <div class="row g-2">
                                    @foreach($fasilitasList as $f)
                                    <div class="col-6 col-md-4 col-lg-3">
                                        <label class="d-flex align-items-center gap-2 p-2 rounded-2 cursor-pointer"
                                               style="border:1.5px solid #E2E8F0;cursor:pointer;transition:all .15s;"
                                               onmouseover="this.style.borderColor='#3B82F6'"
                                               onmouseout="this.style.borderColor='#E2E8F0'">
                                            <input type="checkbox" name="fasilitas_ids[]" value="{{ $f->id }}"
                                                   style="accent-color:var(--primary);"
                                                   {{ in_array($f->id, old('fasilitas_ids', [])) ? 'checked' : '' }}>
                                            <i class="bi {{ $f->icon }}" style="color:var(--primary);"></i>
                                            <span style="font-size:.82rem;font-weight:500;">{{ $f->nama }}</span>
                                            @if($f->is_custom)
                                                <span style="font-size:.65rem;background:#FEF3C7;color:#92400E;padding:.1rem .4rem;border-radius:10px;">custom</span>
                                            @endif
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Fasilitas custom baru --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">
                            <i class="bi bi-pencil me-1 text-warning"></i>Fasilitas Custom Tambahan
                            <span class="text-muted fw-normal">(ketik sendiri jika belum ada di daftar)</span>
                        </label>
                        <input type="text" name="fasilitas_custom" class="form-control form-control-lakost"
                               placeholder="Pisahkan dengan koma. Contoh: Meja Belajar, Lemari Pakaian, Springbed"
                               value="{{ old('fasilitas_custom') }}">
                        <div class="form-text">Fasilitas yang Anda ketik akan disimpan dan bisa dipakai kembali untuk kamar lain.</div>
                    </div>

                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('owner.kos.kamar.index', $kos->id) }}" class="btn btn-outline-secondary rounded-3">Batal</a>
                        <button type="submit" class="btn-primary-lakost btn px-4">
                            <i class="bi bi-floppy me-1"></i>Simpan Kamar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
