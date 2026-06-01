@extends('layouts.app')
@section('title', 'Kamar — ' . $kos->nama_kos)
@section('page-title', 'Daftar Kamar')
@section('content')

<div class="mb-6 flex items-center justify-between flex-wrap gap-3">
    <div class="flex items-center gap-3">
        <a href="{{ route('owner.dashboard') }}"
           class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200
                  text-slate-500 hover:text-primary-700 hover:border-primary-300 transition-all">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <h1 class="text-2xl font-sora font-bold text-primary-900">Daftar Kamar</h1>
            <p class="text-slate-500 text-sm mt-0.5">{{ $kos->nama_kos }}</p>
        </div>
    </div>
    <a href="{{ route('owner.kos.kamar.create', $kos->id) }}"
       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary-700
              hover:bg-primary-800 text-white font-semibold text-sm transition-all shadow-sm">
        <i class="bi bi-plus-circle-fill"></i> Tambah Kamar
    </a>
</div>

@if($kamarList->isEmpty())
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-16 text-center">
        <i class="bi bi-door-closed text-6xl text-slate-300 block mb-3"></i>
        <h3 class="font-sora font-bold text-slate-500">Belum ada kamar</h3>
        <p class="text-slate-400 text-sm mt-1">Tambahkan minimal 1 kamar agar kos bisa ditemukan penyewa.</p>
        <a href="{{ route('owner.kos.kamar.create', $kos->id) }}"
           class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary-700
                  text-white font-semibold text-sm hover:bg-primary-800 transition-all">
            <i class="bi bi-plus-circle-fill"></i> Tambah Kamar Pertama
        </a>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($kamarList as $kamar)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden
                    hover:shadow-md hover:-translate-y-0.5 transition-all">
            {{-- Status bar --}}
            <div class="h-1.5 {{ $kamar->status === 'tersedia' ? 'bg-emerald-400' : 'bg-red-400' }}"></div>
            <div class="p-5">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <h3 class="font-sora font-bold text-primary-900">{{ $kamar->nama_kamar }}</h3>
                        <div class="text-primary-700 font-bold text-lg mt-0.5">
                            {{ $kamar->harga_format }}
                            <span class="text-slate-400 font-normal text-sm">/bulan</span>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                 {{ $kamar->status === 'tersedia'
                                    ? 'bg-emerald-100 text-emerald-700'
                                    : 'bg-red-100 text-red-700' }}">
                        {{ ucfirst($kamar->status) }}
                    </span>
                </div>

                <div class="flex items-center gap-4 text-xs text-slate-500 mb-3">
                    <span><i class="bi bi-layers me-1"></i>{{ $kamar->stok }} unit</span>
                    @if($kamar->deskripsi)
                        <span class="truncate">{{ Str::limit($kamar->deskripsi, 40) }}</span>
                    @endif
                </div>

                {{-- Fasilitas --}}
                @if($kamar->fasilitas->isNotEmpty())
                <div class="flex flex-wrap gap-1.5 mb-4">
                    @foreach($kamar->fasilitas->take(5) as $f)
                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg
                                 bg-primary-50 text-primary-700 text-xs font-medium">
                        <i class="bi {{ $f->icon }} text-xs"></i>{{ $f->nama }}
                    </span>
                    @endforeach
                    @if($kamar->fasilitas->count() > 5)
                    <span class="px-2 py-1 rounded-lg bg-slate-100 text-slate-500 text-xs">
                        +{{ $kamar->fasilitas->count() - 5 }} lainnya
                    </span>
                    @endif
                </div>
                @endif

                {{-- Actions --}}
                <div class="flex gap-2 pt-3 border-t border-slate-100">
                    <a href="{{ route('owner.kos.kamar.edit', [$kos->id, $kamar->id]) }}"
                       class="flex-1 text-center px-3 py-2 rounded-xl border-2 border-primary-200
                              text-primary-700 hover:bg-primary-50 font-semibold text-xs transition-all">
                        <i class="bi bi-pencil me-1"></i> Edit
                    </a>
                    <form method="POST"
                          action="{{ route('owner.kos.kamar.destroy', [$kos->id, $kamar->id]) }}"
                          onsubmit="return confirm('Hapus kamar {{ addslashes($kamar->nama_kamar) }}?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                                class="px-3 py-2 rounded-xl bg-red-50 border-2 border-red-200
                                       text-red-600 hover:bg-red-100 font-semibold text-xs transition-all">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection
