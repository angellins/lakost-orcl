@extends('layouts.app')
@section('title', 'Status Pembayaran')
@section('page-title', 'Status Pembayaran')
@section('content')

<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-8 text-center">

        @if($booking->payment->status === 'UPLOADED')
        <div class="w-20 h-20 rounded-full bg-blue-100 flex items-center justify-center mx-auto mb-4">
            <i class="bi bi-hourglass-split text-4xl text-blue-500"></i>
        </div>
        <h2 class="font-sora font-bold text-slate-800 text-xl mb-2">Menunggu Verifikasi</h2>
        <p class="text-slate-500 text-sm">Bukti transfer Anda sudah diterima. Admin akan memverifikasi dalam 1×24 jam.</p>

        @elseif($booking->payment->status === 'VERIFIED')
        <div class="w-20 h-20 rounded-full bg-emerald-100 flex items-center justify-center mx-auto mb-4">
            <i class="bi bi-check-circle-fill text-4xl text-emerald-500"></i>
        </div>
        <h2 class="font-sora font-bold text-slate-800 text-xl mb-2">Pembayaran Terverifikasi!</h2>
        <p class="text-slate-500 text-sm">Booking Anda sudah aktif. Selamat menikmati kamar kos!</p>

        @elseif($booking->payment->status === 'REJECTED')
        <div class="w-20 h-20 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
            <i class="bi bi-x-circle-fill text-4xl text-red-500"></i>
        </div>
        <h2 class="font-sora font-bold text-slate-800 text-xl mb-2">Bukti Transfer Ditolak</h2>
        @if($booking->payment->catatan_verifikasi)
        <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm mb-3 text-left">
            <strong>Alasan:</strong> {{ $booking->payment->catatan_verifikasi }}
        </div>
        @endif
        <p class="text-slate-500 text-sm">Silakan upload ulang bukti transfer yang valid.</p>

        @else
        <div class="w-20 h-20 rounded-full bg-amber-100 flex items-center justify-center mx-auto mb-4">
            <i class="bi bi-clock text-4xl text-amber-500"></i>
        </div>
        <h2 class="font-sora font-bold text-slate-800 text-xl mb-2">Menunggu Pembayaran</h2>
        <p class="text-slate-500 text-sm">Silakan lakukan transfer dan upload buktinya.</p>
        @endif

        {{-- Summary --}}
        <div class="mt-5 p-4 rounded-xl bg-primary-50 border border-primary-100 text-left">
            <div class="flex justify-between text-sm mb-1">
                <span class="text-slate-500">Total</span>
                <span class="font-bold text-primary-700">{{ $booking->total_harga_format }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-slate-500">Kamar</span>
                <span class="font-medium">{{ $booking->kamar->nama_kamar ?? '-' }}</span>
            </div>
        </div>

        <div class="flex gap-3 mt-5 justify-center">
            @if(in_array($booking->payment->status, ['PENDING', 'REJECTED']))
            <a href="{{ route('penyewa.payment.form', $booking->id) }}"
               class="px-5 py-2.5 rounded-xl bg-primary-700 hover:bg-primary-800
                      text-white font-semibold text-sm transition-all">
                <i class="bi bi-upload mr-1.5"></i>Upload Bukti
            </a>
            @endif
            <a href="{{ route('penyewa.booking.detail', $booking->id) }}"
               class="px-5 py-2.5 rounded-xl border-2 border-slate-200 text-slate-600
                      hover:border-primary-300 font-semibold text-sm transition-all">
                Lihat Detail
            </a>
        </div>
    </div>
</div>
@endsection
