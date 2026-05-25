@extends('layouts.app')
@section('title','Edit Kos — '.$kos->nama_kos)
@section('content')

<div style="background:linear-gradient(135deg,#1E3A8A,#1D4ED8 60%,#0EA5E9);color:#fff;padding:2rem 0;margin-bottom:2rem;">
    <div class="container d-flex align-items-center gap-3">
        <a href="{{ route('owner.dashboard') }}" class="text-white opacity-75 text-decoration-none"><i class="bi bi-arrow-left fs-5"></i></a>
        <div><h2><i class="bi bi-pencil-square me-2"></i>Edit Kos</h2><p class="mb-0 opacity-75">{{ $kos->nama_kos }}</p></div>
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

                <form method="POST" action="{{ route('owner.kos.update', $kos->id) }}" enctype="multipart/form-data">
                    @csrf @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Kos <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kos" class="form-control form-control-lakost" value="{{ old('nama_kos', $kos->nama_kos) }}" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold small">Alamat <span class="text-danger">*</span></label>
                            <textarea name="alamat" rows="2" class="form-control form-control-lakost" required>{{ old('alamat', $kos->alamat) }}</textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Kategori Kos</label>
                            <select name="kategori_id" class="form-select form-control-lakost">
                                <option value="">-- Pilih --</option>
                                @foreach($kategoriList as $k)
                                    <option value="{{ $k->id }}" {{ old('kategori_id', $kos->kategori_id) == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Deskripsi</label>
                        <textarea name="deskripsi" rows="3" class="form-control form-control-lakost">{{ old('deskripsi', $kos->deskripsi) }}</textarea>
                    </div>

                    {{-- Foto yang sudah ada --}}
                    @if($kos->fotos->isNotEmpty())
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Foto Saat Ini <span class="text-muted fw-normal">(centang untuk hapus)</span></label>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($kos->fotos as $foto)
                            <div class="position-relative">
                                <img src="{{ asset('storage/'.$foto->path) }}"
                                     style="width:80px;height:80px;object-fit:cover;border-radius:10px;border:2px solid #DBEAFE;">
                                <div style="position:absolute;top:4px;right:4px;">
                                    <input type="checkbox" name="hapus_foto[]" value="{{ $foto->id }}"
                                           style="accent-color:#EF4444;width:16px;height:16px;"
                                           title="Hapus foto ini">
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="form-text text-danger">Centang foto yang ingin dihapus</div>
                    </div>
                    @endif

                    {{-- Tambah foto baru --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">
                            <i class="bi bi-plus-circle me-1 text-primary"></i>Tambah Foto Baru
                        </label>
                        <input type="file" name="fotos[]" class="form-control form-control-lakost" multiple accept="image/*" id="fotoInput">
                        <div id="fotoPreview" class="d-flex flex-wrap gap-2 mt-2"></div>
                    </div>

                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('owner.dashboard') }}" class="btn btn-outline-secondary rounded-3">Batal</a>
                        <button type="submit" class="btn-primary-lakost btn px-4">
                            <i class="bi bi-floppy me-1"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('fotoInput').addEventListener('change', function() {
        const preview = document.getElementById('fotoPreview');
        preview.innerHTML = '';
        Array.from(this.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = e => {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.cssText = 'width:80px;height:80px;object-fit:cover;border-radius:10px;border:2px solid #DBEAFE;';
                preview.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    });
</script>
@endpush
@endsection
