@extends('layouts.app')
@section('title', 'Menunggu Konfirmasi')
@section('page-title', 'Menunggu Konfirmasi')
@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-sora font-bold text-primary-900">Menunggu Konfirmasi</h1>
    <p class="text-slate-500 text-sm mt-1">
        Penyewa sudah kirim bukti transfer — periksa dan setujui atau tolak.
    </p>
</div>

@if($bookings->isEmpty())
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-16 text-center">
    <i class="bi bi-hourglass text-6xl text-slate-300 block mb-3"></i>
    <h3 class="font-sora font-bold text-slate-500">Tidak ada booking yang menunggu</h3>
    <p class="text-slate-400 text-sm mt-1">Semua booking sudah ditangani.</p>
</div>
@else

{{-- Info Banner --}}
<div class="p-4 rounded-xl bg-amber-50 border border-amber-200 mb-5 flex items-start gap-3">
    <i class="bi bi-exclamation-triangle-fill text-amber-500 text-lg flex-shrink-0 mt-0.5"></i>
    <div class="text-sm text-amber-800">
        <strong>Perhatian:</strong> Pastikan Anda sudah cek bukti transfer di
        <a href="{{ route('admin.payment.index') }}" class="underline font-semibold">
            halaman verifikasi pembayaran
        </a>
        sebelum menyetujui booking secara manual di sini.
        Persetujuan di sini hanya mengubah status booking, bukan memverifikasi pembayaran.
    </div>
</div>

{{-- Card Layout — beda dari booking-index yang pakai list --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    @foreach($bookings as $booking)
    <div class="bg-white rounded-2xl shadow-sm border-2 border-amber-200
                hover:shadow-md hover:border-amber-300 transition-all overflow-hidden">

        {{-- Top: Status bar --}}
        <div class="h-1.5 bg-gradient-to-r from-amber-400 to-orange-400"></div>

        <div class="p-5">

            {{-- Header Card --}}
            <div class="flex items-start justify-between mb-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center
                                justify-center flex-shrink-0">
                        <i class="bi bi-person-fill text-amber-600"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-slate-800 leading-tight">
                            {{ $booking->penyewa->name ?? '-' }}
                        </h3>
                        <p class="text-xs text-slate-400">
                            {{ $booking->penyewa->email ?? '-' }}
                        </p>
                    </div>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                             bg-amber-100 text-amber-700 flex-shrink-0 ml-2">
                    <i class="bi bi-hourglass-split mr-1"></i>Menunggu
                </span>
            </div>

            {{-- Info Booking --}}
            <div class="bg-slate-50 rounded-xl p-3 mb-3 space-y-1.5 text-xs">
                <div class="flex justify-between">
                    <span class="text-slate-500">Kos / Kamar</span>
                    <span class="font-medium text-slate-800 text-right">
                        {{ $booking->kos->nama_kos ?? '-' }} ·
                        {{ $booking->kamar->nama_kamar ?? '-' }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Masa Sewa</span>
                    <span class="font-medium text-slate-700">
                        {{ \Carbon\Carbon::parse($booking->tanggal_mulai)->format('d M Y') }}
                        ({{ $booking->durasi_bulan }} bln)
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Total Bayar</span>
                    <span class="font-bold text-primary-700">{{ $booking->total_harga_format }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Booking Masuk</span>
                    <span class="text-slate-600">{{ $booking->created_at->format('d M Y, H:i') }}</span>
                </div>
            </div>

            {{-- Bukti Transfer --}}
            @if($booking->payment && $booking->payment->bukti_transfer)
            <div class="mb-4">
                <p class="text-xs font-semibold text-slate-500 mb-2">
                    <i class="bi bi-image mr-1"></i>Bukti Transfer Penyewa
                </p>
                <a href="{{ $booking->payment->bukti_transfer_url }}" target="_blank">
                    <img src="{{ $booking->payment->bukti_transfer_url }}"
                         class="w-full h-28 object-cover rounded-xl border-2 border-slate-200
                                hover:border-primary-300 transition-all cursor-zoom-in"
                         alt="Bukti Transfer">
                </a>
                <div class="mt-1.5 grid grid-cols-2 gap-1 text-xs text-slate-500">
                    <span><i class="bi bi-bank mr-1"></i>{{ $booking->payment->bank_pengirim ?? '-' }}</span>
                    <span><i class="bi bi-person mr-1"></i>{{ $booking->payment->nama_pengirim ?? '-' }}</span>
                </div>
            </div>
            @else
            <div class="mb-4 p-3 rounded-xl bg-slate-100 text-center text-xs text-slate-400">
                <i class="bi bi-image-alt block text-2xl mb-1"></i>Belum ada bukti transfer
            </div>
            @endif

            {{-- Tombol Aksi — Penekanan Visual Kuat --}}
            <div class="grid grid-cols-2 gap-2">

                {{-- Tombol SETUJUI — hijau solid, dominan --}}
                <button type="button"
                        onclick="openSetujuiModal({{ $booking->id }}, '{{ addslashes($booking->penyewa->name ?? '') }}')"
                        class="flex items-center justify-center gap-2 py-3 rounded-xl
                               bg-emerald-600 hover:bg-emerald-700 active:scale-95
                               text-white font-bold text-sm transition-all
                               shadow-md shadow-emerald-200">
                    <i class="bi bi-check-circle-fill text-base"></i>
                    Setujui
                </button>

                {{-- Tombol TOLAK — merah outline tapi jelas --}}
                <button type="button"
                        onclick="openTolakModal({{ $booking->id }}, '{{ addslashes($booking->penyewa->name ?? '') }}')"
                        class="flex items-center justify-center gap-2 py-3 rounded-xl
                               border-2 border-red-400 bg-red-50 hover:bg-red-100
                               active:scale-95 text-red-700 font-bold text-sm transition-all">
                    <i class="bi bi-x-circle-fill text-base"></i>
                    Tolak
                </button>

            </div>

            {{-- Link detail --}}
            <a href="{{ route('owner.booking.detail', $booking->id) }}"
               class="flex items-center justify-center gap-1.5 mt-2 py-2 text-xs
                      text-slate-500 hover:text-primary-700 transition-colors font-medium">
                <i class="bi bi-eye text-xs"></i>Lihat Detail Lengkap
            </a>
        </div>
    </div>
    @endforeach
</div>
@endif

{{-- ── MODAL SETUJUI ── --}}
<div id="modalSetujui"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-11 h-11 rounded-xl bg-emerald-100 flex items-center justify-center flex-shrink-0">
                <i class="bi bi-check-circle-fill text-emerald-600 text-xl"></i>
            </div>
            <div>
                <h3 class="font-sora font-bold text-slate-800">Setujui Booking?</h3>
                <p class="text-slate-500 text-xs mt-0.5" id="setujuiNama">-</p>
            </div>
        </div>
        <p class="text-sm text-slate-600 mb-4">
            Booking ini akan disetujui. Status berubah menjadi <strong>Aktif</strong>.
            Pastikan bukti transfer sudah valid sebelum menyetujui.
        </p>
        <form id="formSetujui" method="POST" action="">
            @csrf
            <input type="hidden" name="aksi" value="setujui">
            <div class="mb-4">
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                    Catatan (opsional)
                </label>
                <textarea name="catatan" rows="2"
                          class="w-full px-3 py-2 rounded-xl border-2 border-slate-200
                                 focus:border-emerald-400 outline-none text-sm resize-none"
                          placeholder="Pesan untuk penyewa..."></textarea>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="closeAllModal()"
                        class="flex-1 py-2.5 rounded-xl border-2 border-slate-200 text-slate-600
                               font-semibold text-sm hover:border-slate-300 transition-all">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700
                               text-white font-bold text-sm transition-all shadow-sm shadow-emerald-200">
                    <i class="bi bi-check-circle-fill mr-1.5"></i>Ya, Setujui
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ── MODAL TOLAK ── --}}
<div id="modalTolak"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-11 h-11 rounded-xl bg-red-100 flex items-center justify-center flex-shrink-0">
                <i class="bi bi-x-circle-fill text-red-600 text-xl"></i>
            </div>
            <div>
                <h3 class="font-sora font-bold text-slate-800">Tolak Booking?</h3>
                <p class="text-slate-500 text-xs mt-0.5" id="tolakNama">-</p>
            </div>
        </div>
        <p class="text-sm text-slate-600 mb-4">
            Booking ini akan ditolak. Penyewa akan diberitahu alasan penolakan.
        </p>
        <form id="formTolak" method="POST" action="">
            @csrf
            <input type="hidden" name="aksi" value="tolak">
            <div class="mb-4">
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                    Alasan Penolakan <span class="text-red-500">*</span>
                </label>
                <textarea name="catatan" rows="3"
                          class="w-full px-3 py-2 rounded-xl border-2 border-slate-200
                                 focus:border-red-400 outline-none text-sm resize-none"
                          placeholder="Jelaskan alasan penolakan kepada penyewa..."
                          required></textarea>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="closeAllModal()"
                        class="flex-1 py-2.5 rounded-xl border-2 border-slate-200 text-slate-600
                               font-semibold text-sm hover:border-slate-300 transition-all">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 py-2.5 rounded-xl bg-red-600 hover:bg-red-700
                               text-white font-bold text-sm transition-all">
                    <i class="bi bi-x-circle-fill mr-1.5"></i>Ya, Tolak
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openSetujuiModal(id, nama) {
        document.getElementById('setujuiNama').textContent = nama;
        document.getElementById('formSetujui').action = '/owner/booking/' + id + '/konfirmasi';
        showModal('modalSetujui');
    }

    function openTolakModal(id, nama) {
        document.getElementById('tolakNama').textContent = nama;
        document.getElementById('formTolak').action = '/owner/booking/' + id + '/konfirmasi';
        showModal('modalTolak');
    }

    function showModal(id) {
        document.getElementById(id).classList.remove('hidden');
        document.getElementById(id).classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeAllModal() {
        ['modalSetujui', 'modalTolak', 'modalBatalkan'].forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.classList.add('hidden');
                el.classList.remove('flex');
            }
        });
        document.body.style.overflow = '';
    }

    // Klik overlay tutup modal
    ['modalSetujui', 'modalTolak'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('click', e => { if (e.target === el) closeAllModal(); });
    });
</script>
@endpush
@endsection
