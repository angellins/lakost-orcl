@extends('layouts.app')
@section('title', 'Riwayat Booking')
@section('page-title', 'Riwayat Booking')
@section('content')

<div class="mb-6 animate-fade-up">
    <h1 class="text-2xl font-sora font-bold text-[#1E3A8A]">Riwayat Booking Saya</h1>
    <p class="text-slate-500 text-sm mt-1">Semua riwayat pemesanan kamar kos</p>
</div>

@if($bookings->isEmpty())
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-16 text-center animate-fade-up">
        <i class="bi bi-calendar-x text-6xl text-slate-300 block mb-3"></i>
        <h3 class="font-sora font-bold text-slate-500">Belum ada booking</h3>
        <p class="text-slate-400 text-sm mt-1 mb-4">Temukan kos impian dan mulai booking sekarang.</p>
        <a href="{{ route('penyewa.dashboard') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#1D4ED8] hover:bg-[#1e40af] text-white font-bold text-sm transition-all shadow-sm shadow-[#1D4ED8]/10">
            <i class="bi bi-search"></i> Cari Kos
        </a>
    </div>
@else
    <div class="space-y-3 animate-fade-up">
        @foreach($bookings as $booking)
        @php
            $colorMap = [
                'PENDING'         => ['bg-amber-50 border-amber-200/60',  'text-amber-700'],
                'WAITING_PAYMENT' => ['bg-blue-50 border-blue-200/60',   'text-[#1D4ED8]'],
                'PAID'            => ['bg-indigo-50 border-indigo-200/60', 'text-indigo-700'],
                'VERIFIED'        => ['bg-emerald-50 border-emerald-200/60','text-emerald-700'],
                'ACTIVE'          => ['bg-emerald-50 border-emerald-200/60','text-emerald-700'],
                'COMPLETED'       => ['bg-slate-50 border-slate-200',  'text-slate-600'],
                'CANCELLED'       => ['bg-rose-50 border-rose-200/60',    'text-rose-700'],
                'REJECTED'        => ['bg-rose-50 border-rose-200/60',    'text-rose-700'],
            ][$booking->status] ?? ['bg-slate-50 border-slate-200', 'text-slate-600'];
        @endphp
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-5 hover:shadow-md transition-all">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                {{-- Sisi Kiri: Info Kos --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-50/60 border border-blue-100 text-[#1D4ED8] flex items-center justify-center flex-shrink-0 text-lg shadow-sm">
                            <i class="bi bi-house-door-fill"></i>
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-bold text-slate-800 text-base truncate">{{ $booking->kos->nama_kos ?? '-' }}</h3>
                            <p class="text-slate-400 text-xs mt-1 flex items-center flex-wrap gap-x-2 gap-y-0.5 font-medium">
                                <span class="flex items-center text-slate-500"><i class="bi bi-door-open mr-1 text-slate-400"></i>{{ $booking->kamar->nama_kamar ?? '-' }}</span>
                                <span class="text-slate-300">·</span>
                                <span class="flex items-center"><i class="bi bi-calendar3 mr-1 text-slate-400"></i>{{ \Carbon\Carbon::parse($booking->tanggal_mulai)->format('d M Y') }} ({{ $booking->durasi_bulan }} bln)</span>
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Sisi Kanan: Harga, Status & Tombol Aksi --}}
                <div class="flex items-center gap-4 flex-wrap sm:flex-nowrap justify-between sm:justify-end">
                    <div class="text-left sm:text-right">
                        <div class="font-bold text-[#1D4ED8] text-base font-sora">{{ $booking->total_harga_format }}</div>
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold mt-1 border
                                     {{ $colorMap[0] }} {{ $colorMap[1] }}">
                            {{ $booking->status_label }}
                        </span>
                    </div>

                    <div class="flex gap-2 w-full sm:w-auto">
                        {{-- FIX: Tombol Bayar HANYA muncul jika status WAITING_PAYMENT --}}
                        @if($booking->status === 'WAITING_PAYMENT')
                        <a href="{{ route('penyewa.payment.form', $booking->id) }}"
                           class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#1D4ED8] hover:bg-[#1e40af] text-white text-xs font-bold transition-all shadow-sm shadow-[#1D4ED8]/10">
                            <i class="bi bi-credit-card-2-front"></i> Bayar
                        </a>
                        @endif

                        <a href="{{ route('penyewa.booking.detail', $booking->id) }}"
                           class="flex-1 sm:flex-initial text-center px-4 py-2.5 rounded-xl border-2 border-slate-200 text-slate-600 text-xs font-bold hover:border-[#1D4ED8]/30 hover:text-[#1D4ED8] transition-all bg-white shadow-sm">
                            Detail
                        </a>
                    </div>
                </div>

            </div>
        </div>
        @endforeach
    </div>
@endif
@endsection
