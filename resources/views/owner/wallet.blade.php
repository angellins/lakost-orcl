@extends('layouts.app')
@section('title', 'Wallet Saya')
@section('page-title', 'Wallet Saya')
@section('content')

<div class="mb-6 animate-fade-up">
    <h1 class="text-2xl font-sora font-bold text-[#111844]">Wallet Saya</h1>
    <p class="text-slate-500 text-sm mt-1">Saldo dan riwayat pendapatan dari kos Anda</p>
</div>

@if(!$wallet)
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-16 text-center animate-fade-up">
    <i class="bi bi-wallet2 text-6xl text-slate-300 block mb-3"></i>
    <h3 class="font-sora font-bold text-slate-500">Wallet Belum Aktif</h3>
    <p class="text-slate-400 text-sm mt-1">Wallet akan aktif setelah ada booking yang berhasil diverifikasi admin.</p>
</div>
@else

{{-- Saldo Cards (Diselaraskan dengan Deep Navy & Royal Slate) --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6 animate-fade-up">

    {{-- Card Utama: Saldo Tersedia --}}
    <div class="bg-gradient-to-br from-[#111844] to-[#4B5694] rounded-2xl p-5 text-white shadow-sm">
        <p class="text-white/60 text-xs font-semibold uppercase tracking-widest mb-2">Saldo Tersedia</p>
        <p class="font-sora font-bold text-3xl text-white">{{ $wallet->saldo_format }}</p>
        <div class="flex gap-2 mt-4">
            <a href="{{ route('owner.withdrawal.form') }}"
               class="flex-1 text-center py-2 rounded-xl bg-white/10 hover:bg-white/20
                      text-white text-xs font-semibold transition-all border border-white/20">
                <i class="bi bi-arrow-down-circle mr-1"></i>Tarik Dana
            </a>
            <a href="{{ route('owner.wallet.mutasi') }}"
               class="flex-1 text-center py-2 rounded-xl bg-white/10 hover:bg-white/20
                      text-white text-xs font-semibold transition-all border border-white/20">
                <i class="bi bi-clock-history mr-1"></i>Riwayat
            </a>
        </div>
    </div>

    {{-- Card 2: Total Uang Masuk --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-5 flex flex-col justify-center">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center border border-emerald-100">
                <i class="bi bi-arrow-down-circle text-emerald-600"></i>
            </div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Total Uang Masuk</p>
        </div>
        <p class="font-sora font-bold text-xl text-emerald-600">{{ $wallet->total_masuk_format }}</p>
    </div>

    {{-- Card 3: Total Berhasil Ditarik --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-5 flex flex-col justify-center">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-9 h-9 rounded-xl bg-rose-50 flex items-center justify-center border border-rose-100">
                <i class="bi bi-arrow-up-circle text-rose-500"></i>
            </div>
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Total Ditarik</p>
        </div>
        <p class="font-sora font-bold text-xl text-rose-600">{{ $wallet->total_ditarik_format }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-5 gap-5 animate-fade-up">

    {{-- Mutasi Terbaru --}}
    <div class="lg:col-span-3 bg-white rounded-2xl shadow-sm border border-slate-200/60 p-5">
        <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-50">
            <h2 class="font-sora font-bold text-[#111844] flex items-center">
                <i class="bi bi-arrow-left-right mr-2 text-[#4B5694]"></i> Riwayat Terbaru
            </h2>
            <a href="{{ route('owner.wallet.mutasi') }}"
               class="text-xs font-semibold text-[#4B5694] hover:text-[#111844] transition-colors">Lihat Semua</a>
        </div>

        @if($transaksiTerbaru->isEmpty())
        <p class="text-slate-400 text-sm text-center py-6">Belum ada mutasi.</p>
        @else
        <div class="space-y-2 max-h-[350px] overflow-y-auto pr-1">
            @foreach($transaksiTerbaru as $tx)
            <div class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors border border-transparent hover:border-slate-100">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0
                            {{ $tx->tipe === 'CREDIT' ? 'bg-emerald-50 border border-emerald-100' : 'bg-rose-50 border border-rose-100' }}">
                    <i class="bi {{ $tx->tipe === 'CREDIT' ? 'bi-arrow-down-short' : 'bi-arrow-up-short' }}
                              text-lg {{ $tx->tipe === 'CREDIT' ? 'text-emerald-600' : 'text-rose-500' }}"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-slate-800 truncate">{{ $tx->keterangan }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $tx->created_at->format('d M Y, H:i') }}</p>
                </div>
                <div class="text-right flex-shrink-0 pl-2">
                    <p class="font-bold text-sm {{ $tx->tipe === 'CREDIT' ? 'text-emerald-600' : 'text-rose-500' }}">
                        {{ $tx->tipe === 'CREDIT' ? '+' : '-' }}{{ $tx->jumlah_format }}
                    </p>
                    <p class="text-[11px] text-slate-400 font-mono mt-0.5">{{ $tx->saldo_sesudah_format }}</p>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Penarikan Terbaru --}}
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-slate-200/60 p-5 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-50">
                <h2 class="font-sora font-bold text-[#111844] flex items-center">
                    <i class="bi bi-cash-stack mr-2 text-[#4B5694]"></i> Penarikan Dana
                </h2>
                <a href="{{ route('owner.withdrawal.index') }}"
                   class="text-xs font-semibold text-[#4B5694] hover:text-[#111844] transition-colors">Semua</a>
            </div>

            @if($withdrawalTerbaru->isEmpty())
            <p class="text-slate-400 text-sm text-center py-6">Belum ada penarikan.</p>
            @else
            <div class="space-y-2 mb-4 max-h-[260px] overflow-y-auto pr-1">
                @foreach($withdrawalTerbaru as $wd)
                @php
                    $wdColor = ['PENDING'=>'text-amber-600 bg-amber-50 border-amber-100','APPROVED'=>'text-emerald-600 bg-emerald-50 border-emerald-100','REJECTED'=>'text-rose-600 bg-rose-50 border-rose-100'][$wd->status]??'text-slate-500 bg-slate-50';
                @endphp
                <div class="p-3 rounded-xl border {{ $wdColor }}">
                    <div class="flex justify-between items-start">
                        <p class="font-bold text-sm text-slate-800">{{ $wd->jumlah_format }}</p>
                        <span class="text-[11px] font-bold uppercase tracking-wide">{{ $wd->status_label }}</span>
                    </div>
                    <p class="text-xs text-slate-400 mt-1 font-medium">
                        {{ $wd->nama_bank }} · {{ $wd->created_at->format('d M Y') }}
                    </p>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <a href="{{ route('owner.withdrawal.form') }}"
           class="flex items-center justify-center gap-2 w-full py-3 rounded-xl border-2
                  border-[#4B5694]/20 text-[#4B5694] hover:bg-[#4B5694]/5 hover:border-[#4B5694] font-bold text-sm
                  transition-all mt-4 shadow-sm">
            <i class="bi bi-plus-circle-fill"></i> Ajukan Penarikan
        </a>
    </div>

</div>
@endif
@endsection
