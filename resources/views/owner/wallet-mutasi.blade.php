@extends('layouts.app')
@section('title', 'Riwayat Mutasi')
@section('page-title', 'Riwayat Mutasi Wallet')
@section('content')

<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('owner.wallet.index') }}"
       class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200
              text-slate-500 hover:text-primary-700 hover:border-primary-300 transition-all">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1 class="text-2xl font-sora font-bold text-primary-900">Riwayat Mutasi</h1>
        <p class="text-slate-500 text-sm mt-0.5">Saldo saat ini: <strong>{{ $wallet->saldo_format }}</strong></p>
    </div>
</div>

{{-- Filter --}}
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 mb-5">
    <form method="GET" action="{{ route('owner.wallet.mutasi') }}" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Tipe</label>
            <select name="tipe"
                    class="px-3 py-2 rounded-xl border-2 border-slate-200 focus:border-primary-400
                           outline-none text-sm bg-white min-w-[130px]">
                <option value="">Semua</option>
                <option value="CREDIT" {{ request('tipe')==='CREDIT'?'selected':'' }}>Masuk</option>
                <option value="DEBIT"  {{ request('tipe')==='DEBIT' ?'selected':'' }}>Keluar</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Bulan</label>
            <input type="month" name="bulan"
                   class="px-3 py-2 rounded-xl border-2 border-slate-200 focus:border-primary-400
                          outline-none text-sm"
                   value="{{ request('bulan') }}">
        </div>
        <button type="submit"
                class="px-5 py-2 rounded-xl bg-primary-700 text-white font-semibold text-sm
                       hover:bg-primary-800 transition-all">
            Filter
        </button>
        <a href="{{ route('owner.wallet.mutasi') }}"
           class="px-5 py-2 rounded-xl border-2 border-slate-200 text-slate-600 font-semibold text-sm
                  hover:border-slate-300 transition-all">
            Reset
        </a>
    </form>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    @if($mutasi->isEmpty())
    <div class="p-12 text-center text-slate-400">
        <i class="bi bi-inbox text-5xl block mb-2"></i>
        <p>Tidak ada mutasi ditemukan.</p>
    </div>
    @else
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-primary-50 border-b border-primary-100">
                    <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Tanggal</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Keterangan</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Tipe</th>
                    <th class="text-right px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Jumlah</th>
                    <th class="text-right px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Saldo Akhir</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($mutasi as $tx)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-5 py-4">
                        <div class="font-medium text-slate-700">{{ $tx->created_at->format('d M Y') }}</div>
                        <div class="text-xs text-slate-400">{{ $tx->created_at->format('H:i') }}</div>
                    </td>
                    <td class="px-5 py-4 text-slate-600 max-w-xs">
                        <p class="truncate">{{ $tx->keterangan }}</p>
                    </td>
                    <td class="px-5 py-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                     {{ $tx->tipe==='CREDIT' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                            {{ $tx->tipe_label }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-right font-bold
                               {{ $tx->tipe==='CREDIT' ? 'text-emerald-600' : 'text-red-500' }}">
                        {{ $tx->tipe==='CREDIT' ? '+' : '-' }}{{ $tx->jumlah_format }}
                    </td>
                    <td class="px-5 py-4 text-right font-semibold text-slate-700">
                        {{ $tx->saldo_sesudah_format }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
