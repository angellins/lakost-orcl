@extends('layouts.app')
@section('title','Edit Kategori')
@section('content')

<div style="background:linear-gradient(135deg,#1E3A8A,#1D4ED8);color:#fff;padding:2rem 0;margin-bottom:2rem;">
    <div class="container d-flex align-items-center gap-3">
        <a href="{{ route('admin.kategori.index') }}" class="text-white opacity-75 text-decoration-none"><i class="bi bi-arrow-left fs-5"></i></a>
        <div><h2><i class="bi bi-pencil-square me-2"></i>Edit Kategori</h2></div>
    </div>
</div>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card-lakost p-4">
                @if($errors->any())
                    <div class="alert-lakost-error mb-4">{{ $errors->first() }}</div>
                @endif
                <form method="POST" action="{{ route('admin.kategori.update', $kategori->id) }}">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control form-control-lakost" value="{{ old('nama', $kategori->nama) }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Deskripsi</label>
                        <textarea name="deskripsi" rows="3" class="form-control form-control-lakost">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                    </div>
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline-secondary rounded-3">Batal</a>
                        <button type="submit" class="btn-primary-lakost btn px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
