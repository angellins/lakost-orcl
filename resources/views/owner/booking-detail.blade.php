@extends('layouts.app')
@section('title', 'Detail Booking #' . $booking->id)
@section('page-title', 'Detail Booking')
@section('content')

<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('owner.booking.index') }}"
       class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200
              text-slate-500 hover:text-primary-700 hover:border-primary-300 transition-all">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1 class="text-2xl font-sora font-bold text-primary-900">Booking #{{ $booking->id }}</h1>
        <p class="text-slate-500 text-sm mt-0.5">
            {{ $booking->penyewa->name ?? '-' }} · {{ $booking->kos->nama_kos ?? '-' }}
        </p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    <div class="lg:col-span-2 space-y-5">

        {{-- Status --}}
        @php
            $bannerMap = [
                'ACTIVE'          => 'bg-emerald-50 border-emerald-200 text-emerald-800',
                'PAID'            => 'bg-violet-50 border-violet-200 text-violet-800',
                'WAITING_PAYMENT' => 'bg-blue-50 border-blue-200 text-blue-800',
                'CANCELLED'       => 'bg-red-50 border-red-200 text-red-800',
                'COMPLETED'       => 'bg-slate-50 border-slate-200 text-slate-700',
            ];
            $banner = $bannerMap[$booking->status] ?? 'bg-amber-50 border-amber-200 text-amber-800';
        @endphp
        <div class="p-4 rounded-xl border {{ $banner }} flex items-center gap-3">
            <i class="bi bi-info-circle-fill text-lg flex-shrink-0"></i>
            <span class="font-semibold">{{ $booking->status_label }}</span>
        </div>

        {{-- Info --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <h2 class="font-sora font-bold text-primary-900 mb-4">Detail Pemesanan</h2>
            <div class="grid grid-cols-2 gap-y-3 text-sm">
                @foreach([
                    ['Penyewa',        $booking->penyewa->name ?? '-'],
                    ['Email',          $booking->penyewa->email ?? '-'],
                    ['Kamar',          $booking->kamar->nama_kamar ?? '-'],
                    ['Tgl. Mulai',     \Carbon\Carbon::parse($booking->tanggal_mulai)->format('d F Y')],
                    ['Tgl. Selesai',   \Carbon\Carbon::parse($booking->tanggal_selesai)->format('d F Y')],
                    ['Durasi',         $booking->durasi_bulan . ' Bulan'],
                    ['Harga/Bulan',    $booking->harga_per_bulan_format],
                ] as [$k, $v])
                <div class="text-slate-500">{{ $k }}</div>
                <div class="font-medium text-slate-800">{{ $v }}</div>
                @endforeach
                <div class="text-slate-500">Total Bayar</div>
                <div class="font-bold text-primary-700 text-base">{{ $booking->total_harga_format }}</div>
                @if($booking->pesan_penyewa)
                <div class="text-slate-500">Pesan</div>
                <div class="text-slate-700 italic">"{{ $booking->pesan_penyewa }}"</div>
                @endif
            </div>
        </div>

        {{-- Fasilitas Kamar --}}
        @if($booking->kamar && $booking->kamar->fasilitas->isNotEmpty())
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <h2 class="font-sora font-bold text-primary-900 mb-3">Fasilitas Kamar</h2>
            <div class="flex flex-wrap gap-2">
                @foreach($booking->kamar->fasilitas as $f)
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl
                             bg-primary-50 text-primary-700 text-xs font-medium">
                    <i class="bi {{ $f->icon }}"></i> {{ $f->nama }}
                </span>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    {{-- Sidebar --}}
    <div class="space-y-4">

        {{-- Info Pembayaran --}}
        @if($booking->payment)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
            <h3 class="font-sora font-bold text-primary-900 mb-3 text-sm">Pembayaran</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-slate-500">Status</span>
                    <span class="font-semibold">{{ $booking->payment->status_label }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Jumlah</span>
                    <span class="font-bold text-primary-700">{{ $booking->payment->jumlah_format }}</span>
                </div>
                @if($booking->payment->bukti_transfer)
                <div class="pt-2 border-t border-slate-100">
                    <a href="{{ $booking->payment->bukti_transfer_url }}" target="_blank"
                       class="inline-flex items-center gap-1.5 text-xs text-primary-600 hover:underline font-medium">
                        <i class="bi bi-image"></i> Lihat Bukti Transfer
                    </a>
                </div>
                @endif
            </div>
        </div>
        @endif

        {{-- Timeline --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
            <h3 class="font-sora font-bold text-primary-900 mb-3 text-sm">Info</h3>
            <div class="space-y-2 text-xs text-slate-500">
                <div>
                    <i class="bi bi-clock me-1.5"></i>
                    Dibuat {{ $booking->created_at->format('d M Y, H:i') }}
                </div>
                @if($booking->verified_at)
                <div class="text-emerald-600">
                    <i class="bi bi-check-circle me-1.5"></i>
                    Diverifikasi {{ \Carbon\Carbon::parse($booking->verified_at)->format('d M Y, H:i') }}
                </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection
