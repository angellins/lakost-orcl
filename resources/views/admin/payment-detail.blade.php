@extends('layouts.app')
@section('title', 'Verifikasi Pembayaran #' . $payment->id)
@section('page-title', 'Verifikasi Pembayaran')
@section('content')

<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('admin.payment.index') }}"
       class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200
              text-slate-500 hover:text-primary-700 hover:border-primary-300 transition-all">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1 class="text-2xl font-sora font-bold text-primary-900">Pembayaran #{{ $payment->id }}</h1>
        <p class="text-slate-500 text-sm mt-0.5">{{ $payment->penyewa->name ?? '-' }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-5 gap-5">

    {{-- Kiri: Bukti + Detail --}}
    <div class="lg:col-span-3 space-y-5">

        {{-- Bukti Transfer --}}
        @if($payment->bukti_transfer)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
            <h2 class="font-sora font-bold text-primary-900 mb-3">Bukti Transfer</h2>
            <img src="{{ $payment->bukti_transfer_url }}"
                 class="w-full rounded-xl border border-slate-200 object-contain max-h-96 bg-slate-50"
                 alt="Bukti Transfer">
            <a href="{{ $payment->bukti_transfer_url }}" target="_blank"
               class="mt-2 inline-flex items-center gap-1.5 text-xs text-primary-600 hover:underline font-medium">
                <i class="bi bi-box-arrow-up-right"></i>Buka di tab baru
            </a>
        </div>
        @endif

        {{-- Detail Pembayaran --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
            <h2 class="font-sora font-bold text-primary-900 mb-4">Detail Pembayaran</h2>
            <div class="grid grid-cols-2 gap-y-3 text-sm">
                @foreach([
                    ['Penyewa',      $payment->penyewa->name ?? '-'],
                    ['Email',        $payment->penyewa->email ?? '-'],
                    ['Kos',          $payment->booking->kos->nama_kos ?? '-'],
                    ['Kamar',        $payment->booking->kamar->nama_kamar ?? '-'],
                    ['Owner',        $payment->booking->owner->name ?? '-'],
                    ['Durasi',       ($payment->booking->durasi_bulan ?? '-') . ' Bulan'],
                    ['Total',        $payment->jumlah_format],
                    ['Metode',       $payment->metode_pembayaran ?? '-'],
                    ['Bank',         $payment->bank_pengirim ?? '-'],
                    ['Nama Pengirim',$payment->nama_pengirim ?? '-'],
                    ['No. Rek.',     $payment->nomor_rekening_pengirim ?? '-'],
                    ['Tgl. Transfer',
                     $payment->tanggal_bayar
                        ? \Carbon\Carbon::parse($payment->tanggal_bayar)->format('d M Y')
                        : '-'
                    ],
                ] as [$k, $v])
                <div class="text-slate-500">{{ $k }}</div>
                <div class="font-medium text-slate-800 {{ $k === 'Total' ? 'text-primary-700 font-bold text-base' : '' }}">
                    {{ $v }}
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Kanan: Aksi --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 sticky top-20">

            @if($payment->status === 'UPLOADED')

            <h3 class="font-sora font-bold text-primary-900 mb-1">Tindakan Admin</h3>
            <p class="text-slate-500 text-xs mb-4">
                Pastikan nominal transfer sesuai
                <strong class="text-primary-700">{{ $payment->jumlah_format }}</strong>
                sebelum verifikasi.
            </p>

            {{-- Verifikasi --}}
            <form method="POST" action="{{ route('admin.payment.verify', $payment->id) }}" class="mb-3">
                @csrf
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-slate-600 mb-1">
                        Catatan (opsional)
                    </label>
                    <textarea name="catatan_verifikasi" rows="2"
                              class="w-full px-3 py-2 rounded-xl border-2 border-slate-200
                                     focus:border-emerald-400 outline-none text-sm resize-none"
                              placeholder="Catatan untuk penyewa..."></textarea>
                </div>
                <button type="submit"
                        class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700
                               text-white font-semibold text-sm transition-all"
                        onclick="return confirm('Verifikasi pembayaran ini? Saldo owner akan bertambah otomatis.')">
                    <i class="bi bi-check-circle-fill mr-1.5"></i>Verifikasi — Pembayaran Valid
                </button>
            </form>

            <div class="border-t border-slate-100 pt-3">
                <form method="POST" action="{{ route('admin.payment.reject', $payment->id) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="block text-xs font-semibold text-slate-600 mb-1">
                            Alasan Penolakan <span class="text-red-500">*</span>
                        </label>
                        <textarea name="catatan_verifikasi" rows="2"
                                  class="w-full px-3 py-2 rounded-xl border-2 border-slate-200
                                         focus:border-red-400 outline-none text-sm resize-none"
                                  placeholder="Jelaskan alasan penolakan..." required></textarea>
                    </div>
                    <button type="submit"
                            class="w-full py-3 rounded-xl bg-red-500 hover:bg-red-600
                                   text-white font-semibold text-sm transition-all"
                            onclick="return confirm('Tolak pembayaran ini?')">
                        <i class="bi bi-x-circle-fill mr-1.5"></i>Tolak — Bukti Tidak Valid
                    </button>
                </form>
            </div>

            @else
            <div class="text-center py-4">
                @php
                    $isVerified = $payment->status === 'VERIFIED';
                @endphp
                <div class="w-16 h-16 rounded-full mx-auto mb-3 flex items-center justify-center
                            {{ $isVerified ? 'bg-emerald-100' : 'bg-red-100' }}">
                    <i class="bi {{ $isVerified ? 'bi-check-circle-fill text-emerald-600' : 'bi-x-circle-fill text-red-500' }} text-3xl"></i>
                </div>
                <p class="font-semibold text-slate-800">{{ $payment->status_label }}</p>
                @if($payment->catatan_verifikasi)
                <p class="text-slate-500 text-xs mt-1">{{ $payment->catatan_verifikasi }}</p>
                @endif
                @if($payment->verified_at)
                <p class="text-slate-400 text-xs mt-1">
                    {{ \Carbon\Carbon::parse($payment->verified_at)->format('d M Y, H:i') }}
                </p>
                @endif
            </div>
            @endif

            {{-- Info Wallet Owner --}}
            @if($payment->booking->owner->wallet)
            <div class="mt-4 pt-4 border-t border-slate-100">
                <p class="text-xs text-slate-500 mb-1">
                    Wallet {{ $payment->booking->owner->name }}
                </p>
                <p class="font-bold text-primary-700">
                    {{ $payment->booking->owner->wallet->saldo_format }}
                </p>
            </div>
            @endif

        </div>
    </div>
</div>
@endsection
