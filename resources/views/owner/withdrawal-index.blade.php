@extends('layouts.app')
@section('title', 'Riwayat Penarikan Dana')
@section('page-title', 'Riwayat Penarikan Dana')
@section('content')

<div class="mb-6 flex items-center justify-between flex-wrap gap-3">
    <div>
        <h1 class="text-2xl font-sora font-bold text-primary-900">Riwayat Penarikan</h1>
        <p class="text-slate-500 text-sm mt-1">
            Saldo: <strong class="text-primary-700">{{ $wallet ? $wallet->saldo_format : 'Rp 0' }}</strong>
        </p>
    </div>
    <a href="{{ route('owner.withdrawal.form') }}"
       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary-700
              hover:bg-primary-800 text-white font-semibold text-sm transition-all shadow-sm">
        <i class="bi bi-plus-circle-fill"></i>Ajukan Penarikan
    </a>
</div>

@if($withdrawals->isEmpty())
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-16 text-center">
    <i class="bi bi-cash-coin text-6xl text-slate-300 block mb-3"></i>
    <h3 class="font-sora font-bold text-slate-500">Belum ada pengajuan penarikan</h3>
</div>
@else
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-primary-50 border-b border-primary-100">
                    <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">#</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Tanggal</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Jumlah</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Bank</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">No. Rekening</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Status</th>
                    <th class="text-right px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($withdrawals as $wd)
                @php
                    $wdColors = [
                        'PENDING'  => ['bg-amber-100',  'text-amber-700'],
                        'APPROVED' => ['bg-emerald-100','text-emerald-700'],
                        'REJECTED' => ['bg-red-100',    'text-red-700'],
                    ][$wd->status] ?? ['bg-slate-100','text-slate-600'];
                @endphp
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-5 py-4 text-slate-400 font-mono text-xs">#{{ $wd->id }}</td>
                    <td class="px-5 py-4 text-slate-500">{{ $wd->created_at->format('d M Y') }}</td>
                    <td class="px-5 py-4 font-bold text-primary-700">{{ $wd->jumlah_format }}</td>
                    <td class="px-5 py-4 text-slate-700">{{ $wd->nama_bank }}</td>
                    <td class="px-5 py-4 text-slate-600 font-mono text-xs">{{ $wd->nomor_rekening }}</td>
                    <td class="px-5 py-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                     {{ $wdColors[0] }} {{ $wdColors[1] }}">
                            {{ $wd->status_label }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-right">
                        <a href="{{ route('owner.withdrawal.detail', $wd->id) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs
                                  font-semibold bg-primary-50 text-primary-700
                                  hover:bg-primary-100 border border-primary-200 transition-colors">
                            Detail
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
