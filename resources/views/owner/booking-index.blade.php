@extends('layouts.app')
@section('title', 'Booking Masuk')
@section('page-title', 'Booking Masuk')
@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-sora font-bold text-primary-900">Booking Masuk</h1>
    <p class="text-slate-500 text-sm mt-1">Semua pemesanan kamar kos milik Anda</p>
</div>

{{-- Filter Status --}}
<div class="flex flex-wrap gap-2 mb-5">
    @foreach([
        ''                => 'Semua',
        'PAID'            => 'Perlu Konfirmasi',
        'ACTIVE'          => 'Aktif',
        'WAITING_PAYMENT' => 'Belum Bayar',
        'COMPLETED'       => 'Selesai',
        'CANCELLED'       => 'Dibatalkan',
    ] as $val => $label)
    <a href="{{ route('owner.booking.index', $val ? ['status' => $val] : []) }}"
       class="px-3 py-1.5 rounded-full text-xs font-semibold transition-all
              {{ request('status') === $val || (!request('status') && $val === '')
                 ? 'bg-primary-700 text-white shadow'
                 : 'bg-white text-slate-600 border border-slate-200 hover:border-primary-300' }}">
        {{ $label }}
    </a>
    @endforeach
</div>

@if($bookings->isEmpty())
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-16 text-center">
    <i class="bi bi-inbox text-6xl text-slate-300 block mb-3"></i>
    <h3 class="font-sora font-bold text-slate-500">Belum ada booking masuk</h3>
</div>
@else
<div class="space-y-3">
    @foreach($bookings as $booking)
    @php
        $colorMap = [
            'PENDING'         => ['bg-amber-100',  'text-amber-700'],
            'WAITING_PAYMENT' => ['bg-blue-100',   'text-blue-700'],
            'PAID'            => ['bg-violet-100', 'text-violet-700'],
            'ACTIVE'          => ['bg-emerald-100','text-emerald-700'],
            'COMPLETED'       => ['bg-slate-100',  'text-slate-600'],
            'CANCELLED'       => ['bg-red-100',    'text-red-700'],
            'REJECTED'        => ['bg-red-100',    'text-red-700'],
        ][$booking->status] ?? ['bg-slate-100','text-slate-600'];
    @endphp
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 hover:shadow-md transition-all">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
            <div class="flex-1">
                <div class="flex items-center gap-2 mb-1">
                    <div class="w-8 h-8 rounded-xl bg-primary-100 flex items-center justify-center flex-shrink-0">
                        <i class="bi bi-person text-primary-700 text-xs"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-800">{{ $booking->penyewa->name ?? '-' }}</h3>
                        <p class="text-xs text-slate-400">{{ $booking->penyewa->email ?? '-' }}</p>
                    </div>
                </div>
                <div class="ml-10 text-xs text-slate-500 space-y-0.5">
                    <div>
                        <i class="bi bi-house mr-1"></i>{{ $booking->kos->nama_kos ?? '-' }}
                        · {{ $booking->kamar->nama_kamar ?? '-' }}
                    </div>
                    <div>
                        <i class="bi bi-calendar3 mr-1"></i>
                        {{ \Carbon\Carbon::parse($booking->tanggal_mulai)->format('d M Y') }}
                        ({{ $booking->durasi_bulan }} bln)
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 flex-wrap">
                <div class="text-right">
                    <div class="font-bold text-primary-700">{{ $booking->total_harga_format }}</div>
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold mt-0.5
                                 {{ $colorMap[0] }} {{ $colorMap[1] }}">
                        {{ $booking->status_label }}
                    </span>
                </div>
                <a href="{{ route('owner.booking.detail', $booking->id) }}"
                   class="px-3 py-2 rounded-xl border-2 border-slate-200 text-slate-600
                          text-xs font-semibold hover:border-primary-300 hover:text-primary-700 transition-all">
                    Detail
                </a>
                {{-- CARI tombol Detail di owner/booking-index, dan TAMBAHKAN tombol Batalkan setelahnya: --}}

{{-- Hanya tampilkan tombol Batalkan untuk booking yang ACTIVE --}}
@if($booking->status === 'ACTIVE')
<button type="button"
        onclick="openBatalkanModal(
            {{ $booking->id }},
            '{{ addslashes($booking->penyewa->name ?? '') }} — {{ addslashes($booking->kos->nama_kos ?? '') }}'
        )"
        class="px-3 py-2 rounded-xl border-2 border-red-200 bg-red-50 text-red-600
               text-xs font-semibold hover:bg-red-100 hover:border-red-300 transition-all">
    <i class="bi bi-x-octagon mr-1"></i>Batalkan
</button>
@endif
            </div>
        </div>
    </div>
    @endforeach
    {{-- TAMBAHKAN sebelum @push('scripts') di owner/booking-index.blade.php --}}

{{-- ── MODAL BATALKAN BOOKING ── --}}
<div id="modalBatalkan"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-11 h-11 rounded-xl bg-red-100 flex items-center justify-center flex-shrink-0">
                <i class="bi bi-x-octagon-fill text-red-600 text-xl"></i>
            </div>
            <div>
                <h3 class="font-sora font-bold text-slate-800">Batalkan Booking?</h3>
                <p class="text-slate-500 text-xs mt-0.5" id="batalkanInfo">-</p>
            </div>
        </div>

        {{-- Warning saldo --}}
        <div class="p-3 rounded-xl bg-red-50 border border-red-200 mb-4">
            <div class="flex items-start gap-2 text-xs text-red-700">
                <i class="bi bi-exclamation-triangle-fill text-red-500 mt-0.5 flex-shrink-0"></i>
                <div>
                    <strong>Peringatan:</strong> Membatalkan booking aktif akan
                    <strong>mengurangi saldo wallet Anda</strong>
                    sebesar nilai transaksi untuk keperluan refund ke penyewa.
                    Tindakan ini tidak bisa dibatalkan.
                </div>
            </div>
        </div>

        <form id="formBatalkan" method="POST" action="">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Alasan Pembatalan <span class="text-red-500">*</span>
                </label>
                <textarea name="alasan_batal"
                          id="alasanBatalInput"
                          rows="4"
                          class="w-full px-4 py-3 rounded-xl border-2 border-slate-200
                                 focus:border-red-400 focus:ring-4 focus:ring-red-50
                                 outline-none transition-all text-sm resize-none"
                          placeholder="Jelaskan alasan pembatalan secara detail (minimal 10 karakter)..."
                          required></textarea>
                <p class="text-xs text-slate-400 mt-1" id="charCount">0 / 500 karakter</p>
            </div>

            {{-- Konfirmasi checkbox --}}
            <label class="flex items-start gap-3 mb-4 cursor-pointer">
                <input type="checkbox"
                       id="konfirmasiCheckbox"
                       class="mt-0.5 w-4 h-4 accent-red-600 flex-shrink-0"
                       required>
                <span class="text-xs text-slate-600">
                    Saya mengerti bahwa pembatalan ini akan mengurangi saldo wallet saya
                    dan tidak dapat dibatalkan.
                </span>
            </label>

            <div class="flex gap-3">
                <button type="button"
                        onclick="closeAllModal()"
                        class="flex-1 py-2.5 rounded-xl border-2 border-slate-200 text-slate-600
                               font-semibold text-sm hover:border-slate-300 transition-all">
                    Kembali
                </button>
                <button type="submit"
                        id="btnSubmitBatal"
                        class="flex-1 py-2.5 rounded-xl bg-red-600 hover:bg-red-700
                               text-white font-bold text-sm transition-all
                               disabled:opacity-50 disabled:cursor-not-allowed">
                    <i class="bi bi-x-octagon-fill mr-1.5"></i>Batalkan Booking
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // ── Modal Batalkan ──
    function openBatalkanModal(bookingId, info) {
        document.getElementById('batalkanInfo').textContent = info;
        document.getElementById('formBatalkan').action = '/owner/booking/' + bookingId + '/batalkan';
        document.getElementById('alasanBatalInput').value = '';
        document.getElementById('konfirmasiCheckbox').checked = false;
        document.getElementById('charCount').textContent = '0 / 500 karakter';

        const el = document.getElementById('modalBatalkan');
        el.classList.remove('hidden');
        el.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeAllModal() {
        ['modalBatalkan', 'modalSetujui', 'modalTolak'].forEach(id => {
            const el = document.getElementById(id);
            if (el) { el.classList.add('hidden'); el.classList.remove('flex'); }
        });
        document.body.style.overflow = '';
    }

    // Tutup klik overlay
    document.getElementById('modalBatalkan').addEventListener('click', function (e) {
        if (e.target === this) closeAllModal();
    });

    // Counter karakter
    const alasanInput = document.getElementById('alasanBatalInput');
    if (alasanInput) {
        alasanInput.addEventListener('input', function () {
            document.getElementById('charCount').textContent =
                this.value.length + ' / 500 karakter';
        });
    }
</script>
@endpush
</div>
@endif
@endsection
