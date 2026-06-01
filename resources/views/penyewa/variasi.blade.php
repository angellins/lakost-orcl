@extends('layouts.app')
@section('title', 'Pilih Tipe Kamar — ' . $kos->nama_kos)
@section('page-title', 'Pilih Tipe Kamar')
@section('content')

<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('penyewa.kos.show', $kos->id) }}"
       class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200
              text-slate-500 hover:text-primary-700 hover:border-primary-300 transition-all">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1 class="text-2xl font-sora font-bold text-primary-900">Pilih Tipe Kamar</h1>
        <p class="text-slate-500 text-sm mt-0.5">{{ $kos->nama_kos }}</p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    @foreach($kamarList as $kamar)
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden
                hover:shadow-lg hover:-translate-y-1 transition-all flex flex-col">

        {{-- Color Bar --}}
        <div class="h-1.5 bg-gradient-to-r from-primary-600 to-sky-400"></div>

        <div class="p-5 flex flex-col flex-1">
            <div class="flex items-start justify-between mb-3">
                <h3 class="font-sora font-bold text-primary-900 text-lg">{{ $kamar->nama_kamar }}</h3>
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700 flex-shrink-0 ml-2">
                    Tersedia
                </span>
            </div>

            <div class="mb-1">
                <span class="text-2xl font-sora font-bold text-primary-700">{{ $kamar->harga_format }}</span>
                <span class="text-slate-400 text-sm font-normal">/bulan</span>
            </div>

            <p class="text-xs text-slate-500 mb-3">
                <i class="bi bi-layers mr-1"></i>{{ $kamar->stok }} unit tersedia
            </p>

            @if($kamar->deskripsi)
            <p class="text-sm text-slate-600 mb-3 leading-relaxed">{{ $kamar->deskripsi }}</p>
            @endif

            @if($kamar->fasilitas->isNotEmpty())
            <div class="mb-4 flex-1">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Fasilitas</p>
                <div class="flex flex-wrap gap-1.5">
                    @foreach($kamar->fasilitas as $f)
                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg
                                 bg-primary-50 text-primary-700 text-xs font-medium">
                        <i class="bi {{ $f->icon }} text-xs"></i>{{ $f->nama }}
                    </span>
                    @endforeach
                </div>
            </div>
            @else
            <div class="flex-1"></div>
            @endif

            <a href="{{ route('penyewa.booking.form', $kamar->id) }}"
               class="mt-auto w-full text-center px-4 py-3 rounded-xl bg-primary-700
                      hover:bg-primary-800 text-white font-semibold text-sm
                      transition-all shadow-sm shadow-primary-200 block">
                <i class="bi bi-calendar-check-fill mr-1.5"></i>Booking Kamar Ini
            </a>
        </div>
    </div>
    @endforeach
</div>
@endsection
