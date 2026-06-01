@extends('layouts.app')
@section('title', 'Verifikasi Pembayaran')
@section('page-title', 'Verifikasi Pembayaran')
@section('content')

<div class="mb-6 flex items-center justify-between flex-wrap gap-3">
    <div>
        <h1 class="text-2xl font-sora font-bold text-primary-900">Verifikasi Pembayaran</h1>
        <p class="text-slate-500 text-sm mt-1">
            <span class="font-semibold text-blue-600">
                {{ $payments->where('status','UPLOADED')->count() }}
            </span> pembayaran menunggu verifikasi
        </p>
    </div>
</div>

@if($payments->isEmpty())
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-16 text-center">
    <i class="bi bi-inbox text-6xl text-slate-300 block mb-3"></i>
    <p class="text-slate-500 font-semibold">Belum ada data pembayaran</p>
</div>
@else
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-primary-50 border-b border-primary-100">
                    @foreach(['#','Penyewa','Kos / Kamar','Jumlah','Tgl. Upload','Status','Aksi'] as $h)
                    <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide
                               {{ $h === 'Aksi' ? 'text-right' : '' }}">
                        {{ $h }}
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($payments as $payment)
                @php
                    $pColors = [
                        'PENDING'  => ['bg-slate-100',  'text-slate-500'],
                        'UPLOADED' => ['bg-blue-100',   'text-blue-700'],
                        'VERIFIED' => ['bg-emerald-100','text-emerald-700'],
                        'REJECTED' => ['bg-red-100',    'text-red-700'],
                    ][$payment->status] ?? ['bg-slate-100','text-slate-500'];
                @endphp
                <tr class="{{ $payment->status === 'UPLOADED' ? 'bg-blue-50/50' : '' }} hover:bg-slate-50 transition-colors">
                    <td class="px-5 py-4 text-slate-400 font-mono text-xs">#{{ $payment->id }}</td>
                    <td class="px-5 py-4">
                        <div class="font-semibold text-slate-800">{{ $payment->penyewa->name ?? '-' }}</div>
                        <div class="text-xs text-slate-400">{{ $payment->penyewa->email ?? '-' }}</div>
                    </td>
                    <td class="px-5 py-4">
                        <div class="font-medium text-slate-700">{{ $payment->booking->kos->nama_kos ?? '-' }}</div>
                        <div class="text-xs text-slate-400">{{ $payment->booking->kamar->nama_kamar ?? '-' }}</div>
                    </td>
                    <td class="px-5 py-4 font-bold text-primary-700">{{ $payment->jumlah_format }}</td>
                    <td class="px-5 py-4 text-slate-500 text-xs">{{ $payment->updated_at->format('d M Y') }}</td>
                    <td class="px-5 py-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                     {{ $pColors[0] }} {{ $pColors[1] }}">
                            {{ $payment->status_label }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-right">
                        <a href="{{ route('admin.payment.detail', $payment->id) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs
                                  font-semibold border transition-colors
                                  {{ $payment->status === 'UPLOADED'
                                     ? 'bg-blue-600 text-white border-blue-600 hover:bg-blue-700'
                                     : 'bg-primary-50 text-primary-700 border-primary-200 hover:bg-primary-100' }}">
                            <i class="bi {{ $payment->status === 'UPLOADED' ? 'bi-shield-check' : 'bi-eye' }}"></i>
                            {{ $payment->status === 'UPLOADED' ? 'Verifikasi' : 'Detail' }}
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
