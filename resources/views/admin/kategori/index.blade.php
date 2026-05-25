@extends('layouts.app')
@section('title','Kategori — Admin Lakost')
@section('content')

<div style="background:linear-gradient(135deg,#1E3A8A,#1D4ED8);color:#fff;padding:2rem 0;margin-bottom:2rem;">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2><i class="bi bi-tags me-2"></i>Manajemen Kategori</h2>
            <p class="mb-0 opacity-75">Kelola jenis kos yang tersedia</p>
        </div>
        <a href="{{ route('admin.kategori.create') }}" class="btn btn-light fw-bold px-4 rounded-3">
            <i class="bi bi-plus-circle-fill me-1 text-primary"></i>Tambah Kategori
        </a>
    </div>
</div>

<div class="container pb-5">
    <div class="card-lakost">
        <div class="p-4">
            @if($kategoriList->isEmpty())
                <p class="text-muted text-center py-4">Belum ada kategori. Tambahkan sekarang.</p>
            @else
            <div class="table-responsive">
                <table class="table align-middle" style="font-size:.9rem;">
                    <thead style="background:var(--surface-2);">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Jumlah Kos</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kategoriList as $i => $k)
                        <tr>
                            <td class="ps-3 text-muted">{{ $i + 1 }}</td>
                            <td>
                                <span class="fw-semibold" style="color:var(--primary-dark);">{{ $k->nama }}</span>
                            </td>
                            <td class="text-muted">{{ $k->deskripsi ?: '-' }}</td>
                            <td>
                                <span class="badge rounded-pill" style="background:var(--surface-2);color:var(--primary);">
                                    {{ $k->kos_count }} kos
                                </span>
                            </td>
                            <td class="text-end pe-3">
                                <div class="d-flex gap-2 justify-content-end">
                                    <a href="{{ route('admin.kategori.edit', $k->id) }}" class="btn btn-sm btn-outline-lakost">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.kategori.destroy', $k->id) }}"
                                          onsubmit="return confirm('Hapus kategori {{ addslashes($k->nama) }}?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger rounded-3"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
