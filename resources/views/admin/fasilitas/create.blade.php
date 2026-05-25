{{-- resources/views/admin/fasilitas/create.blade.php --}}
@extends('layouts.app')
@section('title','Tambah Fasilitas')
@section('content')

<div style="background:linear-gradient(135deg,#1E3A8A,#1D4ED8);color:#fff;padding:2rem 0;margin-bottom:2rem;">
    <div class="container d-flex align-items-center gap-3">
        <a href="{{ route('admin.fasilitas.index') }}" class="text-white opacity-75 text-decoration-none"><i class="bi bi-arrow-left fs-5"></i></a>
        <h2><i class="bi bi-plus-circle me-2"></i>Tambah Fasilitas</h2>
    </div>
</div>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card-lakost p-4">
                @if($errors->any())
                    <div class="alert-lakost-error mb-4">{{ $errors->first() }}</div>
                @endif
                <form method="POST" action="{{ route('admin.fasilitas.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Fasilitas <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control form-control-lakost" placeholder="Contoh: Kolam Renang" value="{{ old('nama') }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Bootstrap Icon Class</label>
                        <div class="input-group">
                            <span class="input-group-text" style="border:2px solid #E2E8F0;border-right:0;border-radius:10px 0 0 10px;">
                                <i class="bi bi-star" id="iconPreview"></i>
                            </span>
                            <input type="text" name="icon" id="iconInput" class="form-control form-control-lakost"
                                   style="border-radius:0 10px 10px 0;" placeholder="bi-wifi" value="{{ old('icon','bi-check-circle') }}">
                        </div>
                        <div class="form-text">Contoh: <code>bi-wifi</code>, <code>bi-car-front</code>, <code>bi-droplet</code></div>
                    </div>
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-outline-secondary rounded-3">Batal</a>
                        <button type="submit" class="btn-primary-lakost btn px-4">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('iconInput').addEventListener('input', function() {
        const preview = document.getElementById('iconPreview');
        preview.className = 'bi ' + this.value.trim();
    });
</script>
@endpush
@endsection
