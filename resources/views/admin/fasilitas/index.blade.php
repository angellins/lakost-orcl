@extends('layouts.app')
@section('title','Fasilitas — Admin Lakost')
@section('content')

<div style="background:linear-gradient(135deg,#1E3A8A,#1D4ED8);color:#fff;padding:2rem 0;margin-bottom:2rem;">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2><i class="bi bi-star me-2"></i>Manajemen Fasilitas</h2>
            <p class="mb-0 opacity-75">Fasilitas default yang bisa dipilih owner saat menambah kamar</p>
        </div>
        <a href="{{ route('admin.fasilitas.create') }}" class="btn btn-light fw-bold px-4 rounded-3">
            <i class="bi bi-plus-circle-fill me-1 text-primary"></i>Tambah Fasilitas
        </a>
    </div>
</div>

<div class="container pb-5">
    <div class="card-lakost">
        <div class="p-4">
            @if($fasilitasList->isEmpty())
                <p class="text-muted text-center py-4">Belum ada fasilitas default.</p>
            @else
            <div class="table-responsive">
                <table class="table align-middle" style="font-size:.9rem;">
                    <thead style="background:var(--surface-2);">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Icon Preview</th>
                            <th>Nama Fasilitas</th>
                            <th>Bootstrap Icon Class</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($fasilitasList as $i => $f)
                        <tr>
                            <td class="ps-3 text-muted">{{ $i + 1 }}</td>
                            <td>
                                <div style="width:36px;height:36px;background:var(--surface-2);border-radius:10px;display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:1.1rem;">
                                    <i class="bi {{ $f->icon }}"></i>
                                </div>
                            </td>
                            <td><span class="fw-semibold" style="color:var(--primary-dark);">{{ $f->nama }}</span></td>
                            <td><code class="small">{{ $f->icon }}</code></td>
                            <td class="text-end pe-3">
                                <div class="d-flex gap-2 justify-content-end">
                                    <a href="{{ route('admin.fasilitas.edit', $f->id) }}" class="btn btn-sm btn-outline-lakost">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.fasilitas.destroy', $f->id) }}"
                                          onsubmit="return confirm('Hapus fasilitas {{ addslashes($f->nama) }}?')">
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

    <div class="mt-3 p-3 rounded-3" style="background:#EFF6FF;font-size:.82rem;color:#475569;">
        <i class="bi bi-info-circle text-primary me-1"></i>
        Cari Bootstrap Icon di <a href="https://icons.getbootstrap.com" target="_blank">icons.getbootstrap.com</a>.
        Contoh: <code>bi-wifi</code>, <code>bi-thermometer-snow</code>, <code>bi-car-front</code>
    </div>
</div>
@endsection
