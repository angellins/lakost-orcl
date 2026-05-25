@extends('layouts.app')
@section('title','Edit Fasilitas')
@section('content')

<div style="background:linear-gradient(135deg,#1E3A8A,#1D4ED8);color:#fff;padding:2rem 0;margin-bottom:2rem;">
    <div class="container d-flex align-items-center gap-3">
        <a href="{{ route('admin.fasilitas.index') }}" class="text-white opacity-75 text-decoration-none"><i class="bi bi-arrow-left fs-5"></i></a>
        <h2><i class="bi bi-pencil-square me-2"></i>Edit Fasilitas</h2>
    </div>
</div>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card-lakost p-4">
                @if($errors->any())
                    <div class="alert-lakost-error mb-4">{{ $errors->first() }}</div>
                @endif
                <form method="POST" action="{{ route('admin.fasilitas.update', $fasilitas->id) }}">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Fasilitas <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control form-control-lakost" value="{{ old('nama', $fasilitas->nama) }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Bootstrap Icon Class</label>
                        <div class="input-group">
                            <span class="input-group-text" style="border:2px solid #E2E8F0;border-right:0;border-radius:10px 0 0 10px;">
                                <i class="{{ $fasilitas->icon }}" id="iconPreview"></i>
                            </span>
                            <input type="text" name="icon" id="iconInput" class="form-control form-control-lakost"
                                   style="border-radius:0 10px 10px 0;" value="{{ old('icon', $fasilitas->icon) }}">
                        </div>
                    </div>
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-outline-secondary rounded-3">Batal</a>
                        <button type="submit" class="btn-primary-lakost btn px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('iconInput').addEventListener('input', function() {
        document.getElementById('iconPreview').className = 'bi ' + this.value.trim();
    });
</script>
@endpush
@endsection
