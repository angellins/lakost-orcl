@extends('layouts.app')
@section('title', 'Cari Kos — Penyewa')
@section('page-title', 'Cari Kos')
@section('content')

{{-- ── Header + Search ── --}}
<div class="mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center gap-4 mb-5">
        <div class="flex-1">
            <h1 class="text-2xl font-display font-bold text-slate-900 tracking-tight">
                Temukan Kos Impianmu
            </h1>
            <p class="text-slate-500 text-sm mt-1">
                Halo, <strong>{{ $penyewa->name }}</strong>!
                {{ $kosList->count() }} kos tersedia untukmu.
            </p>
        </div>
    </div>

    {{-- Search Bar --}}
    <form method="GET" action="{{ route('penyewa.dashboard') }}">
        <div class="flex gap-2">
            <div class="flex-1 relative">
                <i class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                <input type="text" name="search"
                       class="w-full pl-10 pr-4 py-3 rounded-2xl text-sm outline-none transition-all
                              border border-slate-200/80 hover:border-slate-300
                              focus:border-[#1D4ED8] focus:ring-4 focus:ring-[#1D4ED8]/10"
                       style="background: rgba(255,255,255,0.85); backdrop-filter: blur(8px);"
                       placeholder="Cari nama kos atau lokasi..."
                       value="{{ request('search') }}">
            </div>
            <button type="submit"
                    class="px-5 py-3 rounded-2xl text-sm font-semibold text-white transition-all
                           hover:opacity-90 active:scale-95"
                    style="background:linear-gradient(135deg,#1E3A8A,#1D4ED8);
                           box-shadow: 0 4px 12px rgba(29,78,216,0.25);">
                <i class="bi bi-search sm:mr-1.5"></i>
                <span class="hidden sm:inline">Cari</span>
            </button>
            @if(request()->hasAny(['search','harga_max','kategori_id']))
            <a href="{{ route('penyewa.dashboard') }}"
               class="px-4 py-3 rounded-2xl text-sm font-semibold text-slate-500
                      bg-white border border-slate-200 hover:border-slate-300 transition-all">
                <i class="bi bi-x-lg"></i>
            </a>
            @endif
        </div>
    </form>
</div>

{{-- ── Filter Pills ── --}}
<div class="flex items-center gap-2 mb-5 overflow-x-auto pb-1 -mx-1 px-1">
    <span class="text-xs text-slate-400 font-semibold flex-shrink-0">Kategori:</span>
    <a href="{{ route('penyewa.dashboard', array_diff_key(request()->query(),['kategori_id'=>''])) }}"
       class="px-3 py-1.5 rounded-full text-xs font-semibold flex-shrink-0 transition-all
              {{ !request('kategori_id')
                 ? 'text-white shadow-sm' : 'bg-white text-slate-500 border border-slate-200 hover:border-slate-300' }}"
       @if(!request('kategori_id')) style="background:linear-gradient(135deg,#1E3A8A,#1D4ED8)" @endif>
        Semua
    </a>
    @foreach($kategoriList as $kat)
    <a href="{{ route('penyewa.dashboard', array_merge(request()->query(),['kategori_id'=>$kat->id])) }}"
       class="px-3 py-1.5 rounded-full text-xs font-semibold flex-shrink-0 whitespace-nowrap transition-all
              {{ request('kategori_id')==$kat->id
                 ? 'text-white shadow-sm' : 'bg-white text-slate-500 border border-slate-200 hover:border-slate-300' }}"
       @if(request('kategori_id')==$kat->id) style="background:linear-gradient(135deg,#1E3A8A,#1D4ED8)" @endif>
        {{ $kat->nama }}
    </a>
    @endforeach

    <span class="text-xs text-slate-300 flex-shrink-0">|</span>
    <span class="text-xs text-slate-400 font-semibold flex-shrink-0">Harga:</span>
    @foreach([500000=>'≤ 500K', 750000=>'≤ 750K', 1000000=>'≤ 1 Jt', 1500000=>'≤ 1,5 Jt'] as $val=>$label)
    <a href="{{ route('penyewa.dashboard', array_merge(request()->query(),['harga_max'=>$val])) }}"
       class="px-3 py-1.5 rounded-full text-xs font-semibold flex-shrink-0 whitespace-nowrap transition-all
              {{ request('harga_max')==$val
                 ? 'text-white shadow-sm' : 'bg-white text-slate-500 border border-slate-200 hover:border-slate-300' }}"
       @if(request('harga_max')==$val) style="background:linear-gradient(135deg,#1E3A8A,#1D4ED8)" @endif>
        {{ $label }}
    </a>
    @endforeach
</div>

{{-- ── Booking Aktif Banner ── --}}
@if($bookingAktif)
<div class="mb-5 p-4 rounded-2xl flex items-center gap-4"
     style="background: linear-gradient(135deg, rgba(29,78,216,0.08), rgba(30,58,138,0.05));
            border: 1px solid rgba(29,78,216,0.15);">
    <div class="w-10 h-10 rounded-xl bg-blue-50 text-[#1D4ED8] flex items-center justify-center flex-shrink-0 border border-blue-100">
        <i class="bi bi-house-check-fill"></i>
    </div>
    <div class="flex-1 min-w-0">
        <p class="text-sm font-semibold text-[#1E3A8A]">
            Kos Aktif: {{ $bookingAktif->kos->nama_kos ?? '-' }}
        </p>
        <p class="text-xs text-[#1D4ED8] mt-0.5">
            {{ $bookingAktif->kamar->nama_kamar ?? '-' }} ·
            s/d {{ \Carbon\Carbon::parse($bookingAktif->tanggal_selesai)->format('d M Y') }}
        </p>
    </div>
    <a href="{{ route('penyewa.booking.detail', $bookingAktif->id) }}"
       class="text-xs font-semibold text-[#1D4ED8] hover:text-[#1E3A8A] flex-shrink-0
              px-3 py-1.5 rounded-lg bg-blue-50 border border-blue-100 hover:bg-blue-100 transition-all">
        Detail
    </a>
</div>
@endif

{{-- ── Grid Kos (DIUBAH MENJADI 3 KOLOM SEJAJAR) ── --}}
@if($kosList->isEmpty())
<div class="glass-card p-16 text-center">
    <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto mb-4">
        <i class="bi bi-house-exclamation text-slate-400 text-2xl"></i>
    </div>
    <p class="font-display font-bold text-slate-600">Tidak ada kos ditemukan</p>
    <p class="text-slate-400 text-sm mt-1 mb-4">Coba ubah filter pencarian.</p>
    <a href="{{ route('penyewa.dashboard') }}"
       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold text-white"
       style="background:linear-gradient(135deg,#1E3A8A,#1D4ED8);">
        Reset Filter
    </a>
</div>
@else
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
    @foreach($kosList as $index => $kos)
    @php
        $harga   = $rentangHarga[$kos->id] ?? '-';
        $jmlKamar = $jumlahKamarTersedia[$kos->id] ?? 0;
        $gradients = [
            'linear-gradient(135deg,#1E3A8A,#1D4ED8)',
            'linear-gradient(135deg,#0F172A,#1E3A5F)',
            'linear-gradient(135deg,#1C1917,#292524)',
            'linear-gradient(135deg,#2E1065,#4C1D95)',
        ];
        $grad = $gradients[$index % count($gradients)];
    @endphp
    <a href="{{ route('penyewa.kos.show', $kos->id) }}"
       class="glass-card overflow-hidden group hover:shadow-xl hover:-translate-y-1
              transition-all block no-underline">

        {{-- Foto --}}
        <div class="relative overflow-hidden" style="height: 180px;">
            @if($kos->fotos->isNotEmpty())
            <img src="{{ asset('storage/'.$kos->fotos->first()->path) }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                 alt="{{ $kos->nama_kos }}">
            <div class="absolute inset-0"
                 style="background: linear-gradient(to top, rgba(0,0,0,0.5) 0%, transparent 60%);">
            </div>
            @else
            <div class="w-full h-full flex items-center justify-center" style="background:{{ $grad }};">
                <i class="bi bi-house-fill text-white/20 text-5xl
                          group-hover:scale-110 transition-transform duration-500"></i>
            </div>
            @endif

            {{-- Badges overlay --}}
            <div class="absolute top-3 left-3 flex gap-1.5">
                @if($kos->kategori)
                <span class="text-[10px] font-bold px-2 py-1 rounded-full text-white backdrop-blur-md"
                      style="background: rgba(0,0,0,0.4); border: 1px solid rgba(255,255,255,0.2);">
                    {{ $kos->kategori->nama }}
                </span>
                @endif
                @if($jmlKamar > 0)
                <span class="text-[10px] font-bold px-2 py-1 rounded-full text-white"
                      style="background: rgba(29,78,216,0.85); backdrop-filter: blur(8px);">
                    {{ $jmlKamar }} kamar
                </span>
                @endif
            </div>
        </div>

        {{-- Content --}}
        <div class="p-4">
            <h3 class="font-display font-bold text-slate-800 text-base leading-tight mb-1
                       group-hover:text-[#1D4ED8] transition-colors">
                {{ $kos->nama_kos }}
            </h3>
            <p class="text-slate-400 text-xs mb-3 flex items-center gap-1 truncate">
                <i class="bi bi-geo-alt flex-shrink-0"></i>
                {{ Str::limit($kos->alamat, 45) }}
            </p>
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[#1D4ED8] font-bold text-base leading-none">{{ $harga }}</p>
                    <p class="text-slate-400 text-[11px] mt-0.5">/bulan</p>
                </div>
                <span class="flex items-center gap-1.5 text-xs font-semibold text-white px-3 py-2
                             rounded-xl group-hover:opacity-90 transition-all"
                      style="background:linear-gradient(135deg,#1E3A8A,#1D4ED8);">
                    Lihat <i class="bi bi-arrow-right text-xs"></i>
                </span>
            </div>
        </div>
    </a>
    @endforeach
</div>
@endif

@endsection
