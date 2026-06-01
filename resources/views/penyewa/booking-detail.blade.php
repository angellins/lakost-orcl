@extends('layouts.app')
@section('title', 'Detail Booking #' . $booking->id)
@section('page-title', 'Detail Booking')
@section('content')

<div class="mb-6 flex items-center gap-3 animate-fade-up">
    <a href="{{ route('penyewa.booking.index') }}"
       class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200
              text-slate-500 hover:text-[#1D4ED8] hover:border-[#1D4ED8]/30 transition-all shadow-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1 class="text-2xl font-sora font-bold text-[#1E3A8A]">Booking #{{ $booking->id }}</h1>
        <p class="text-slate-500 text-sm mt-0.5">{{ $booking->kos->nama_kos ?? '-' }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 animate-fade-up">

    <div class="lg:col-span-2 space-y-5">

        {{-- Progress Steps (Fix Mutlak Bulatan & Garis sesuai Palet Baru) --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-6">
            <h2 class="font-sora font-bold text-[#1E3A8A] text-base mb-5">Status Booking</h2>
            @php
                $steps = [
                    ['key' => 'PENDING',         'label' => 'Dibuat',       'icon' => 'bi-plus-circle-fill'],
                    ['key' => 'WAITING_PAYMENT', 'label' => 'Perlu Bayar',  'icon' => 'bi-clock-fill'],
                    ['key' => 'PAID',            'label' => 'Bukti Dikirim','icon' => 'bi-upload'],
                    ['key' => 'ACTIVE',          'label' => 'Aktif',        'icon' => 'bi-check-circle-fill'],
                    ['key' => 'COMPLETED',       'label' => 'Selesai',      'icon' => 'bi-trophy-fill'],
                ];
                $order   = array_column($steps, 'key');
                $current = array_search(
                    in_array($booking->status, ['VERIFIED']) ? 'ACTIVE' : $booking->status,
                    $order
                );
                if ($current === false) $current = 0;
            @endphp
            <div class="flex items-center">
                @foreach($steps as $i => $step)
                @php $done = $i <= $current; @endphp
                <div class="flex flex-col items-center flex-1">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center text-sm transition-all duration-300 border-2
                                {{ $done
                                   ? 'bg-blue-50 border-[#1D4ED8] text-[#1D4ED8] shadow-sm shadow-[#1D4ED8]/20'
                                   : 'bg-slate-50 border-slate-200 text-slate-400' }}">
                        <i class="bi {{ $step['icon'] }} text-xs"></i>
                    </div>
                    <p class="text-[10px] font-bold mt-1.5 text-center leading-tight transition-all duration-300
                              {{ $done ? 'text-[#1E3A8A]' : 'text-slate-400' }}">
                        {{ $step['label'] }}
                    </p>
                </div>
                @if(!$loop->last)
                <div class="h-0.5 flex-1 mx-1 rounded transition-all duration-300
                            {{ $i < $current ? 'bg-[#1D4ED8]' : 'bg-slate-100' }}"></div>
                @endif
                @endforeach
            </div>

            @if($booking->status === 'CANCELLED')
            <div class="mt-5 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm text-center font-medium">
                <i class="bi bi-x-circle mr-1"></i>Booking ini telah dibatalkan.
            </div>
            @elseif($booking->status === 'REJECTED')
            <div class="mt-5 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm text-center font-medium">
                <i class="bi bi-x-circle mr-1"></i>Booking ditolak.
                @if($booking->catatan_admin) <span class="block text-xs mt-0.5 font-normal opacity-90">Alasan: {{ $booking->catatan_admin }}</span> @endif
            </div>
            @endif
        </div>

        {{-- Detail Konten Pemesanan --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-6">
            <h2 class="font-sora font-bold text-[#1E3A8A] text-base mb-4 pb-2 border-b border-slate-50">Detail Pemesanan</h2>
            <div class="grid grid-cols-2 gap-y-3 text-sm">
                @foreach([
                    ['Kos',            $booking->kos->nama_kos ?? '-'],
                    ['Kamar',          $booking->kamar->nama_kamar ?? '-'],
                    ['Pemilik',        $booking->owner->name ?? '-'],
                    ['Tanggal Mulai',  \Carbon\Carbon::parse($booking->tanggal_mulai)->format('d F Y')],
                    ['Tanggal Selesai',\Carbon\Carbon::parse($booking->tanggal_selesai)->format('d F Y')],
                    ['Durasi',         $booking->durasi_bulan . ' Bulan'],
                    ['Harga/Bulan',    $booking->harga_per_bulan_format],
                ] as [$k, $v])
                <div class="text-slate-400 font-medium">{{ $k }}</div>
                <div class="font-semibold text-slate-800">{{ $v }}</div>
                @endforeach

                <div class="text-slate-400 font-medium self-center">Total Bayar</div>
                <div class="font-bold text-[#1D4ED8] text-base">{{ $booking->total_harga_format }}</div>

                @if($booking->pesan_penyewa)
                <div class="text-slate-400 font-medium mt-1">Pesan Saya</div>
                <div class="text-slate-600 italic bg-slate-50 p-3 rounded-xl border border-slate-100 mt-1 col-span-2 text-xs">
                    "{{ $booking->pesan_penyewa }}"
                </div>
                @endif
            </div>
        </div>

        {{-- Payment Info --}}
        @if($booking->payment)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-6">
            <h2 class="font-sora font-bold text-[#1E3A8A] text-base mb-4 pb-2 border-b border-slate-50">Status Pembayaran</h2>
            <div class="grid grid-cols-2 gap-y-3 text-sm">
                <div class="text-slate-400 font-medium">Status</div>
                <div class="font-bold text-slate-800 text-xs bg-slate-100 px-2.5 py-1 rounded-lg border border-slate-200/40 w-fit">{{ $booking->payment->status_label }}</div>
                @if($booking->payment->metode_pembayaran)
                <div class="text-slate-400 font-medium">Metode</div>
                <div class="font-semibold text-slate-800">{{ $booking->payment->metode_pembayaran }}</div>
                @endif
                @if($booking->payment->bank_pengirim)
                <div class="text-slate-400 font-medium">Bank</div>
                <div class="font-semibold text-slate-800">{{ $booking->payment->bank_pengirim }}</div>
                @endif
                @if($booking->payment->nama_pengirim)
                <div class="text-slate-400 font-medium">Atas Nama</div>
                <div class="font-semibold text-slate-800">{{ $booking->payment->nama_pengirim }}</div>
                @endif
                @if($booking->payment->tanggal_bayar)
                <div class="text-slate-400 font-medium">Tgl. Transfer</div>
                <div class="font-semibold text-slate-800">{{ \Carbon\Carbon::parse($booking->payment->tanggal_bayar)->format('d M Y') }}</div>
                @endif
                @if($booking->payment->bukti_transfer)
                <div class="text-slate-400 font-medium">Bukti</div>
                <div>
                    <a href="{{ $booking->payment->bukti_transfer_url }}" target="_blank"
                       class="inline-flex items-center gap-1.5 text-[#1D4ED8] hover:text-[#1E3A8A] font-bold text-xs transition-colors">
                        <i class="bi bi-image"></i> Lihat Bukti Transfer
                    </a>
                </div>
                @endif
                @if($booking->payment->catatan_verifikasi)
                <div class="text-slate-400 font-medium">Catatan Admin</div>
                <div class="text-rose-600 font-bold text-xs bg-rose-50 border border-rose-100 p-2 rounded-xl col-span-2 mt-1">
                    {{ $booking->payment->catatan_verifikasi }}
                </div>
                @endif
            </div>
        </div>
        @endif
    </div>

    {{-- Sidebar Kanan Aksi --}}
    <div class="space-y-4">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-5 sticky top-20">
            <h3 class="font-sora font-bold text-[#1E3A8A] mb-4 text-sm pb-2 border-b border-slate-50">Aksi</h3>

            <div class="space-y-2">
                @if(in_array($booking->status, ['WAITING_PAYMENT', 'PAID']))
                <a href="{{ route('penyewa.payment.form', $booking->id) }}"
                   class="flex items-center justify-center gap-2 w-full px-4 py-3 rounded-xl
                          bg-[#1D4ED8] hover:bg-[#1e40af] text-white font-bold text-sm
                          transition-all shadow-sm shadow-[#1D4ED8]/20">
                    <i class="bi bi-upload"></i>
                    {{ $booking->status === 'PAID' ? 'Upload Ulang Bukti' : 'Upload Bukti Transfer' }}
                </a>
                @endif

                @if(in_array($booking->status, ['PENDING', 'WAITING_PAYMENT']))
                <form method="POST" action="{{ route('penyewa.booking.cancel', $booking->id) }}"
                      onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                    @csrf
                    <button type="submit"
                            class="flex items-center justify-center gap-2 w-full px-4 py-3 rounded-xl
                                   border-2 border-rose-100 text-rose-600 hover:bg-rose-50/50 hover:border-rose-200
                                   font-bold text-sm transition-all">
                        <i class="bi bi-x-circle"></i> Batalkan Booking
                    </button>
                </form>
                @endif
            </div>

            <div class="mt-4 pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-400 font-medium">
                <div class="flex items-center gap-1.5"><i class="bi bi-clock text-sm text-slate-300"></i>Dibuat {{ $booking->created_at->format('d M Y, H:i') }}</div>
                @if($booking->verified_at)
                <div class="text-emerald-600 flex items-center gap-1.5 bg-emerald-50/50 border border-emerald-100/60 p-2 rounded-xl mt-1">
                    <i class="bi bi-check-circle-fill text-emerald-500 text-sm"></i>
                    <span class="font-bold">Verified {{ \Carbon\Carbon::parse($booking->verified_at)->format('d M Y, H:i') }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
