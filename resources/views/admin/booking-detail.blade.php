@extends('layouts.app')
@section('title', 'Detail Booking #' . $booking->id)
@section('page-title', 'Detail Booking #' . $booking->id)
@section('content')

<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('admin.booking.index') }}"
       class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200
              text-slate-500 hover:text-primary-700 hover:border-primary-300 transition-all">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1 class="text-2xl font-sora font-bold text-primary-900">Booking #{{ $booking->id }}</h1>
        <p class="text-slate-500 text-sm mt-0.5">{{ $booking->kos->nama_kos ?? '-' }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- Info Booking --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- Status Banner --}}
        @php
            $bannerColor = [
                'ACTIVE'    => 'bg-emerald-50 border-emerald-200 text-emerald-800',
                'PAID'      => 'bg-violet-50 border-violet-200 text-violet-800',
                'CANCELLED' => 'bg-red-50 border-red-200 text-red-800',
                'REJECTED'  => 'bg-red-50 border-red-200 text-red-800',
                'COMPLETED' => 'bg-slate-50 border-slate-200 text-slate-700',
            ][$booking->status] ?? 'bg-amber-50 border-amber-200 text-amber-800';
        @endphp
        <div class="p-4 rounded-xl border {{ $bannerColor }} flex items-center gap-3">
            <i class="bi bi-info-circle-fill text-lg flex-shrink-0"></i>
            <div>
                <span class="font-bold">Status: {{ $booking->status_label }}</span>
                @if($booking->catatan_admin)
                    <div class="text-sm mt-0.5">{{ $booking->catatan_admin }}</div>
                @endif
            </div>
        </div>

        {{-- Detail Booking --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <h2 class="font-sora font-bold text-primary-900 mb-4">Detail Pemesanan</h2>
            <div class="grid grid-cols-2 gap-y-3 text-sm">
                @foreach([
                    ['Penyewa',        $booking->penyewa->name ?? '-'],
                    ['Email Penyewa',  $booking->penyewa->email ?? '-'],
                    ['Kos',            $booking->kos->nama_kos ?? '-'],
                    ['Kamar',          $booking->kamar->nama_kamar ?? '-'],
                    ['Owner',          $booking->owner->name ?? '-'],
                    ['Tanggal Mulai',  \Carbon\Carbon::parse($booking->tanggal_mulai)->format('d F Y')],
                    ['Tanggal Selesai',\Carbon\Carbon::parse($booking->tanggal_selesai)->format('d F Y')],
                    ['Durasi',         $booking->durasi_bulan . ' Bulan'],
                    ['Harga/Bulan',    $booking->harga_per_bulan_format],
                ] as [$k, $v])
                <div class="text-slate-500">{{ $k }}</div>
                <div class="font-medium text-slate-800">{{ $v }}</div>
                @endforeach

                <div class="text-slate-500">Total Bayar</div>
                <div class="font-bold text-primary-700 text-base">{{ $booking->total_harga_format }}</div>

                @if($booking->pesan_penyewa)
                <div class="text-slate-500">Pesan Penyewa</div>
                <div class="text-slate-700 italic">"{{ $booking->pesan_penyewa }}"</div>
                @endif
            </div>
        </div>

        {{-- Info Payment --}}
        @if($booking->payment)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <h2 class="font-sora font-bold text-primary-900 mb-4">Data Pembayaran</h2>
            <div class="grid grid-cols-2 gap-y-3 text-sm">
                <div class="text-slate-500">Status</div>
                <div class="font-semibold">{{ $booking->payment->status_label }}</div>
                @if($booking->payment->bank_pengirim)
                <div class="text-slate-500">Bank Pengirim</div>
                <div>{{ $booking->payment->bank_pengirim }}</div>
                @endif
                @if($booking->payment->nama_pengirim)
                <div class="text-slate-500">Nama Pengirim</div>
                <div>{{ $booking->payment->nama_pengirim }}</div>
                @endif
                @if($booking->payment->tanggal_bayar)
                <div class="text-slate-500">Tgl. Transfer</div>
                <div>{{ \Carbon\Carbon::parse($booking->payment->tanggal_bayar)->format('d M Y') }}</div>
                @endif
                @if($booking->payment->bukti_transfer)
                <div class="text-slate-500">Bukti</div>
                <div>
                    <a href="{{ $booking->payment->bukti_transfer_url }}" target="_blank"
                       class="inline-flex items-center gap-1 text-primary-600 hover:underline text-xs font-medium">
                        <i class="bi bi-image"></i> Lihat Bukti
                    </a>
                </div>
                @endif
            </div>
            @if($booking->payment->status === 'UPLOADED')
            <div class="mt-4 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.payment.detail', $booking->payment->id) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold
                          bg-primary-700 text-white hover:bg-primary-800 transition-colors">
                    <i class="bi bi-shield-check"></i> Verifikasi Pembayaran Ini
                </a>
            </div>
            @endif
        </div>
        @endif
    </div>

    {{-- Sidebar Info --}}
    <div class="space-y-4">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
            <h3 class="font-sora font-bold text-primary-900 mb-3 text-sm">Info Owner</h3>
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-primary-600 to-sky-500
                            flex items-center justify-center text-white font-bold text-sm">
                    {{ strtoupper(substr($booking->owner->name ?? 'O', 0, 2)) }}
                </div>
                <div>
                    <div class="font-semibold text-sm text-slate-800">{{ $booking->owner->name ?? '-' }}</div>
                    <div class="text-xs text-slate-400">{{ $booking->owner->email ?? '-' }}</div>
                </div>
            </div>
            @if($booking->owner->wallet)
            <div class="p-3 rounded-xl bg-primary-50 border border-primary-100">
                <div class="text-xs text-slate-500 mb-0.5">Saldo Wallet</div>
                <div class="font-bold text-primary-700">{{ $booking->owner->wallet->saldo_format }}</div>
            </div>
            @endif
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
            <h3 class="font-sora font-bold text-primary-900 mb-3 text-sm">Timeline</h3>
            <div class="space-y-2 text-xs text-slate-500">
                <div class="flex gap-2">
                    <i class="bi bi-plus-circle text-primary-400 mt-0.5 flex-shrink-0"></i>
                    <div>
                        <div class="font-medium text-slate-700">Booking Dibuat</div>
                        <div>{{ $booking->created_at->format('d M Y, H:i') }}</div>
                    </div>
                </div>
                @if($booking->verified_at)
                <div class="flex gap-2">
                    <i class="bi bi-check-circle text-emerald-500 mt-0.5 flex-shrink-0"></i>
                    <div>
                        <div class="font-medium text-slate-700">Diverifikasi</div>
                        <div>{{ \Carbon\Carbon::parse($booking->verified_at)->format('d M Y, H:i') }}</div>
                        @if($booking->verifiedBy)
                        <div>oleh {{ $booking->verifiedBy->name }}</div>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection
