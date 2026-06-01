@extends('layouts.app')
@section('title', 'Penarikan Dana Owner')
@section('page-title', 'Penarikan Dana Owner')
@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-sora font-bold text-primary-900">Manajemen Penarikan Dana</h1>
    <p class="text-slate-500 text-sm mt-1">
        <span class="font-semibold text-amber-600">
            {{ $withdrawals->where('status','PENDING')->count() }}
        </span> pengajuan menunggu persetujuan
    </p>
</div>

@if($withdrawals->isEmpty())
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-16 text-center">
    <i class="bi bi-inbox text-6xl text-slate-300 block mb-3"></i>
    <p class="text-slate-500 font-semibold">Belum ada pengajuan penarikan</p>
</div>
@else
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-primary-50 border-b border-primary-100">
                    @foreach(['#','Owner','Jumlah','Bank / Rekening','Diajukan','Status','Aksi'] as $h)
                    <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide
                               {{ $h === 'Aksi' ? 'text-right' : '' }}">
                        {{ $h }}
                    </th>
                    @endforeach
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
                <tr class="{{ $wd->status === 'PENDING' ? 'bg-amber-50/40' : '' }} hover:bg-slate-50 transition-colors">
                    <td class="px-5 py-4 text-slate-400 font-mono text-xs">#{{ $wd->id }}</td>
                    <td class="px-5 py-4">
                        <div class="font-semibold text-slate-800">{{ $wd->owner->name ?? '-' }}</div>
                        <div class="text-xs text-slate-400">{{ $wd->owner->email ?? '-' }}</div>
                    </td>
                    <td class="px-5 py-4 font-bold text-primary-700">{{ $wd->jumlah_format }}</td>
                    <td class="px-5 py-4">
                        <div class="font-medium text-slate-700">{{ $wd->nama_bank }}</div>
                        <div class="text-xs text-slate-400 font-mono">{{ $wd->nomor_rekening }}</div>
                    </td>
                    <td class="px-5 py-4 text-slate-500 text-xs">{{ $wd->created_at->format('d M Y') }}</td>
                    <td class="px-5 py-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                     {{ $wdColors[0] }} {{ $wdColors[1] }}">
                            {{ $wd->status_label }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-right">
                        <a href="{{ route('admin.withdrawal.detail', $wd->id) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold
                                  border transition-colors
                                  {{ $wd->status === 'PENDING'
                                     ? 'bg-amber-500 text-white border-amber-500 hover:bg-amber-600'
                                     : 'bg-primary-50 text-primary-700 border-primary-200 hover:bg-primary-100' }}">
                            {{ $wd->status === 'PENDING' ? 'Proses' : 'Detail' }}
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
