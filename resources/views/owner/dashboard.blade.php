@extends('layouts.app')
@section('title', 'Dashboard Owner — Lakost')
@section('content')

<div class="space-y-6 animate-fade-up">

    {{-- ── 1. Banner Header Dashboard Owner ── --}}
    <div class="bg-lakost-dark text-white rounded-2xl p-6 shadow-md flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h3 class="font-display font-bold text-2xl mb-1">
                <i class="bi bi-grid-3x3-gap mr-2"></i>Dashboard Owner
            </h3>
            <p class="text-white/60 text-sm">
                Selamat datang kembali, <strong class="text-white">{{ $owner->name }}</strong>
            </p>
        </div>
        <a href="{{ route('owner.kos.create') }}" class="inline-flex items-center justify-center bg-white hover:bg-lakost-warm text-lakost-dark font-bold text-sm px-5 py-3 rounded-xl transition-all shadow-sm flex-shrink-0">
            <i class="bi bi-plus-circle-fill mr-2 text-lakost-primary"></i> Tambah Properti Kos
        </a>
    </div>

    {{-- ── 2. Wallet Widget ── --}}
    @if($wallet)
    <div class="bg-lakost-primary text-white rounded-2xl p-6 shadow-md relative overflow-hidden">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6 position-relative z-10">
            <div>
                <p class="text-white/70 text-xs font-semibold uppercase tracking-wider mb-1">
                    <i class="bi bi-wallet2 mr-1.5"></i>Saldo Wallet Saya
                </p>
                <h2 class="font-display font-bold text-3xl mb-3">
                    Rp {{ number_format($saldoWalletSaya, 0, ',', '.') }}
                </h2>
                <div class="flex flex-wrap gap-x-4 gap-y-2 text-xs text-white/70">
                    <span class="flex items-center"><i class="bi bi-arrow-down-circle-fill text-emerald-400 mr-1.5"></i>Total Masuk: Rp {{ number_format($totalMasuk, 0, ',', '.') }}</span>
                    <span class="flex items-center"><i class="bi bi-check-circle-fill text-sky-300 mr-1.5"></i>Berhasil Ditarik: Rp {{ number_format($totalDitarikApproved, 0, ',', '.') }}</span>

                    @if($totalDitarikPending > 0)
                        <span class="bg-amber-500/30 border border-amber-500/50 text-amber-200 px-2.5 py-0.5 rounded-full font-bold flex items-center animate-pulse-soft">
                            <i class="bi bi-hourglass-split mr-1"></i>Antrean Proses: Rp {{ number_format($totalDitarikPending, 0, ',', '.') }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="flex gap-2 w-full md:w-auto">
                <a href="{{ route('owner.wallet.index') }}" class="flex-1 md:flex-initial text-center bg-white/10 hover:bg-white/15 border border-white/20 text-white font-semibold text-sm px-4 py-2.5 rounded-xl transition-all">
                    <i class="bi bi-clock-history mr-1.5"></i>Detail
                </a>
                <a href="{{ route('owner.withdrawal.form') }}" class="flex-1 md:flex-initial text-center bg-white hover:bg-lakost-warm text-lakost-dark font-bold text-sm px-4 py-2.5 rounded-xl transition-all shadow-sm">
                    <i class="bi bi-arrow-up-right-circle-fill mr-1.5 text-lakost-primary"></i>Tarik Dana
                </a>
            </div>
        </div>
    </div>
    @endif

    {{-- ── 3. Statistik Utama (3 Kolom Grid Sejajar) ── --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        {{-- Total Properti --}}
        <div class="bg-white border border-slate-200/60 rounded-2xl p-5 flex items-center justify-between shadow-sm">
            <div>
                <div class="font-display font-bold text-3xl text-slate-800 mb-0.5">{{ $stats['total_kos'] }}</div>
                <div class="text-slate-400 text-xs font-medium">Total Properti Kos</div>
            </div>
            <div class="w-12 h-12 rounded-xl bg-slate-50 text-lakost-dark flex items-center justify-center text-xl border border-slate-100">
                <i class="bi bi-building"></i>
            </div>
        </div>

        {{-- Kamar Kosong --}}
        <div class="bg-white border border-slate-200/60 rounded-2xl p-5 flex items-center justify-between shadow-sm">
            <div>
                <div class="font-display font-bold text-3xl text-emerald-600 mb-0.5">{{ $stats['kamar_tersedia'] }}</div>
                <div class="text-slate-400 text-xs font-medium">Kamar Tersedia</div>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl border border-emerald-100">
                <i class="bi bi-door-open"></i>
            </div>
        </div>

        {{-- Kamar Terisi --}}
        <div class="bg-white border border-slate-200/60 rounded-2xl p-5 flex items-center justify-between shadow-sm">
            <div>
                <div class="font-display font-bold text-3xl text-rose-600 mb-0.5">{{ $stats['kamar_terisi'] }}</div>
                <div class="text-slate-400 text-xs font-medium">Kamar Terisi</div>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl border border-rose-100">
                <i class="bi bi-door-closed"></i>
            </div>
        </div>
    </div>

    {{-- ── 4. Bagian Katalog Properti Kos Saya (Grid Card Modern) ── --}}
    <div class="flex items-center justify-between pt-4 border-t border-slate-200/60">
        <h5 class="font-display font-bold text-lg text-lakost-dark flex items-center">
            <i class="bi bi-houses mr-2 text-lakost-primary"></i>Manajemen Properti Kos Saya
        </h5>
        <span class="bg-white border border-slate-200 text-slate-700 text-xs font-semibold px-3 py-1.5 rounded-full shadow-sm">
            {{ $kosList->count() }} Unit Kos
        </span>
    </div>

    @if($kosList->isEmpty())
        <div class="bg-white border-2 border-dashed border-lakost-warm rounded-2xl p-12 text-center shadow-sm">
            <i class="bi bi-house-add text-slate-300 text-5xl mb-3 block"></i>
            <h5 class="font-display font-bold text-slate-700 text-lg mb-1">Belum ada properti kos terdaftar</h5>
            <p class="text-slate-400 text-xs mb-4 max-w-sm mx-auto">Mulai unggah foto dan data kos pertamamu untuk dipasarkan ke penyewa area kampus.</p>
            <a href="{{ route('owner.kos.create') }}" class="inline-flex items-center bg-lakost-primary hover:bg-lakost-dark text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-sm transition-all">
                <i class="bi bi-plus-lg mr-1.5"></i>Tambah Sekarang
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($kosList as $kos)
            <div class="bg-white border border-slate-200/60 rounded-2xl overflow-hidden shadow-sm hover:-translate-y-1 hover:shadow-md transition-all duration-300 flex flex-col justify-between">

                {{-- Thumbnail Gambar Properti --}}
                <div class="relative h-44 w-full bg-slate-100 flex-shrink-0">
                    @if($kos->fotos->isNotEmpty())
                        <img src="{{ asset('storage/' . $kos->fotos->first()->path) }}" class="w-full h-full object-cover" alt="{{ $kos->nama_kos }}">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-slate-400" style="background-color: var(--lakost-warm);">
                            <i class="bi bi-building text-3xl opacity-30 mb-1"></i>
                            <span class="text-[11px] opacity-60">Belum ada foto</span>
                        </div>
                    @endif

                    {{-- Badge Gender Kategori --}}
                    <span class="absolute top-3 right-3 text-[11px] font-bold px-3 py-1.5 rounded-full shadow-sm text-white
                        {{ $kos->kategori && str_contains(strtolower($kos->kategori->nama), 'putri') ? 'bg-rose-500' : ($kos->kategori && str_contains(strtolower($kos->kategori->nama), 'putra') ? 'bg-lakost-primary' : 'bg-slate-500') }}">
                        {{ $kos->kategori->nama ?? 'Campur' }}
                    </span>
                </div>

                {{-- Informasi Konten Kos --}}
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div class="mb-4">
                        <h5 class="font-display font-bold text-slate-800 text-base truncate mb-1">{{ $kos->nama_kos }}</h5>
                        <p class="text-slate-400 text-xs truncate flex items-center mb-3">
                            <i class="bi bi-geo-alt-fill text-rose-500 mr-1 flex-shrink-0"></i>{{ $kos->alamat }}
                        </p>

                        <div class="flex flex-wrap gap-1.5">
                            <span class="inline-flex items-center bg-emerald-50 text-emerald-700 text-[11px] font-semibold px-2.5 py-1 rounded-lg border border-emerald-100">
                                <i class="bi bi-door-open-fill mr-1"></i>{{ $kos->kamar->where('status','tersedia')->count() }} Kosong
                            </span>

                            @php $bookingKos = $bookingPerKos[$kos->id] ?? 0; @endphp
                            @if($bookingKos > 0)
                            <span class="inline-flex items-center bg-amber-50 text-amber-800 text-[11px] font-semibold px-2.5 py-1 rounded-lg border border-amber-100">
                                <i class="bi bi-people-fill mr-1"></i>{{ $bookingKos }} Penghuni
                            </span>
                            @endif
                        </div>
                    </div>

                    {{-- Tombol Aksi Kelola Cepat --}}
                    <div class="pt-3 border-t border-slate-100 flex gap-2">
                        <a href="{{ route('owner.kos.kamar.index', $kos->id) }}" class="flex-1 text-center bg-slate-50 hover:bg-lakost-primary/10 border border-slate-200 text-lakost-primary font-bold text-xs py-2 rounded-xl transition-colors">
                            <i class="bi bi-door-open mr-1"></i>Kelola Kamar
                        </a>
                        <a href="{{ route('owner.kos.edit', $kos->id) }}" class="bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-500 hover:text-slate-700 text-xs font-semibold px-3 py-2 rounded-xl transition-colors flex items-center justify-center">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <form method="POST" action="{{ route('owner.kos.destroy', $kos->id) }}" onsubmit="return confirm('Peringatan! Menghapus kos ini akan menghapus seluruh data kamar dan foto di dalamnya secara permanen. Yakin ingin melanjutkan?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-9 h-9 border border-rose-200 hover:bg-rose-50 text-rose-500 text-sm rounded-xl flex items-center justify-center transition-colors">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </form>
                    </div>
                </div>

            </div>
            @endforeach
        </div>
    @endif

</div>

@endsection
