@extends('layouts.app')
@section('title', 'Semua Booking — Admin')
@section('page-title', 'Manajemen Booking')
@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-sora font-bold text-primary-900">Semua Booking</h1>
    <p class="text-slate-500 text-sm mt-1">Daftar seluruh transaksi booking di platform Lakost</p>
</div>

{{-- Filter Status --}}
<div class="flex flex-wrap gap-2 mb-5">
    @foreach([
        ''                => 'Semua',
        'PENDING'         => 'Pending',
        'WAITING_PAYMENT' => 'Menunggu Bayar',
        'PAID'            => 'Bukti Dikirim',
        'ACTIVE'          => 'Aktif',
        'COMPLETED'       => 'Selesai',
        'CANCELLED'       => 'Dibatalkan',
        'REJECTED'        => 'Ditolak',
    ] as $val => $label)
    <a href="{{ route('admin.booking.index', $val ? ['status' => $val] : []) }}"
       class="px-3 py-1.5 rounded-full text-xs font-semibold transition-all
              {{ request('status') === $val || (!request('status') && $val === '')
                 ? 'bg-primary-700 text-white shadow'
                 : 'bg-white text-slate-600 border border-slate-200 hover:border-primary-300 hover:text-primary-700' }}">
        {{ $label }}
    </a>
    @endforeach
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    @if($bookings->isEmpty())
        <div class="flex flex-col items-center justify-center py-16 text-slate-400">
            <i class="bi bi-calendar-x text-6xl mb-3"></i>
            <p class="font-semibold">Belum ada data booking</p>
        </div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-primary-50 border-b border-primary-100">
                        <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">#</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Penyewa</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Kos / Kamar</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Owner</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Total</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Tgl. Mulai</th>
                        <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Status</th>
                        <th class="text-right px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($bookings as $booking)
                    @php
                        $colors = [
                            'PENDING'         => ['bg-amber-100',  'text-amber-700'],
                            'WAITING_PAYMENT' => ['bg-blue-100',   'text-blue-700'],
                            'PAID'            => ['bg-violet-100', 'text-violet-700'],
                            'VERIFIED'        => ['bg-emerald-100','text-emerald-700'],
                            'ACTIVE'          => ['bg-emerald-100','text-emerald-700'],
                            'COMPLETED'       => ['bg-slate-100',  'text-slate-600'],
                            'CANCELLED'       => ['bg-red-100',    'text-red-700'],
                            'REJECTED'        => ['bg-red-100',    'text-red-700'],
                        ][$booking->status] ?? ['bg-slate-100', 'text-slate-600'];
                    @endphp
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-5 py-4 text-slate-400 font-mono text-xs">
                            #{{ $booking->id }}
                        </td>
                        <td class="px-5 py-4">
                            <div class="font-semibold text-slate-800">{{ $booking->penyewa->name ?? '-' }}</div>
                            <div class="text-xs text-slate-400">{{ $booking->penyewa->email ?? '-' }}</div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="font-medium text-slate-700">{{ $booking->kos->nama_kos ?? '-' }}</div>
                            <div class="text-xs text-slate-400">{{ $booking->kamar->nama_kamar ?? '-' }}</div>
                        </td>
                        <td class="px-5 py-4 text-slate-600">{{ $booking->owner->name ?? '-' }}</td>
                        <td class="px-5 py-4 font-bold text-primary-700">{{ $booking->total_harga_format }}</td>
                        <td class="px-5 py-4 text-slate-500 text-xs">
                            {{ \Carbon\Carbon::parse($booking->tanggal_mulai)->format('d M Y') }}
                        </td>
                        <td class="px-5 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                         {{ $colors[0] }} {{ $colors[1] }}">
                                {{ $booking->status_label }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <a href="{{ route('admin.booking.detail', $booking->id) }}"
                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold
                                      bg-primary-50 text-primary-700 hover:bg-primary-100 transition-colors border border-primary-200">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
