@extends('layouts.app')
@section('title', 'Refund Pembatalan')
@section('page-title', 'Refund Pembatalan')
@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-sora font-bold text-primary-900">Daftar Refund</h1>
    <p class="text-slate-500 text-sm mt-1">
        Booking yang dibatalkan setelah pembayaran terverifikasi dan butuh transfer balik ke penyewa.
    </p>
</div>

{{-- Filter Status --}}
<div class="flex flex-wrap gap-2 mb-5">
    @foreach([''=>'Semua', 'PENDING'=>'Perlu Diproses', 'PROCESSED'=>'Sudah Ditransfer'] as $val => $label)
    <a href="{{ route('admin.refund.index', $val ? ['status'=>$val] : []) }}"
       class="px-3 py-1.5 rounded-full text-xs font-semibold transition-all
              {{ request('status') === $val || (!request('status') && $val === '')
                 ? 'bg-primary-700 text-white shadow'
                 : 'bg-white text-slate-600 border border-slate-200 hover:border-primary-300' }}">
        {{ $label }}
    </a>
    @endforeach
</div>

@if($refunds->isEmpty())
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-16 text-center">
    <i class="bi bi-check-circle text-6xl text-emerald-300 block mb-3"></i>
    <h3 class="font-sora font-bold text-slate-500">Tidak ada refund yang perlu diproses</h3>
    <p class="text-slate-400 text-sm mt-1">Semua pembatalan sudah ditangani.</p>
</div>
@else
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-primary-50 border-b border-primary-100">
                    <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">#</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Penyewa</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Kos / Kamar</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Tgl. Batal</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Jumlah Refund</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Status</th>
                    <th class="text-right px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($refunds as $booking)
                @php
                    $statusRefund = $booking->refund_status ?? 'PENDING';
                    $isPending    = $statusRefund === 'PENDING';
                @endphp
                <tr class="{{ $isPending ? 'bg-red-50/40' : '' }} hover:bg-slate-50 transition-colors">

                    {{-- ID --}}
                    <td class="px-5 py-4 text-slate-400 font-mono text-xs">
                        #{{ $booking->id }}
                    </td>

                    {{-- Penyewa --}}
                    <td class="px-5 py-4">
                        <div class="font-semibold text-slate-800">
                            {{ $booking->penyewa->name ?? '-' }}
                        </div>
                        <div class="text-xs text-slate-400">
                            {{ $booking->penyewa->email ?? '-' }}
                        </div>
                    </td>

                    {{-- Kos / Kamar --}}
                    <td class="px-5 py-4">
                        <div class="font-medium text-slate-700">
                            {{ $booking->kos->nama_kos ?? '-' }}
                        </div>
                        <div class="text-xs text-slate-400">
                            {{ $booking->kamar->nama_kamar ?? '-' }}
                        </div>
                    </td>

                    {{-- Tanggal Batal --}}
                    <td class="px-5 py-4 text-slate-500 text-xs">
                        {{ $booking->updated_at->format('d M Y, H:i') }}
                    </td>

                    {{-- Jumlah Refund --}}
                    <td class="px-5 py-4">
                        <span class="font-bold text-red-600">
                            {{ $booking->total_harga_format }}
                        </span>
                        <div class="text-xs text-slate-400 mt-0.5">
                            {{ $booking->durasi_bulan }} bulan × {{ $booking->harga_per_bulan_format }}
                        </div>
                    </td>

                    {{-- Status Refund --}}
                    <td class="px-5 py-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                     {{ $isPending
                                        ? 'bg-red-100 text-red-700'
                                        : 'bg-emerald-100 text-emerald-700' }}">
                            {{ $isPending ? 'Perlu Diproses' : 'Sudah Ditransfer' }}
                        </span>
                    </td>

                    {{-- Aksi --}}
                    <td class="px-5 py-4 text-right">
                        @if($isPending)
                        <button type="button"
                                onclick="openModal({{ $booking->id }}, '{{ addslashes($booking->penyewa->name ?? '') }}', '{{ $booking->total_harga_format }}')"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs
                                       font-semibold bg-red-600 text-white hover:bg-red-700 transition-colors">
                            <i class="bi bi-arrow-counterclockwise"></i>Proses Refund
                        </button>
                        @else
                        <span class="text-xs text-slate-400 italic">Selesai</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Footer tabel --}}
    <div class="px-5 py-3 border-t border-slate-100 bg-slate-50 flex items-center justify-between">
        <p class="text-xs text-slate-500">
            Total: <strong>{{ $refunds->count() }}</strong> transaksi
        </p>
        <p class="text-xs text-slate-500">
            Perlu diproses:
            <strong class="text-red-600">
                {{ $refunds->where('refund_status', 'PENDING')->count() }}
            </strong>
        </p>
    </div>
</div>
@endif

{{-- ── MODAL KONFIRMASI REFUND ── --}}
<div id="refundModal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-sm p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">

        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-xl bg-red-100 flex items-center justify-center flex-shrink-0">
                <i class="bi bi-arrow-counterclockwise text-red-600 text-lg"></i>
            </div>
            <div>
                <h3 class="font-sora font-bold text-slate-800">Konfirmasi Proses Refund</h3>
                <p class="text-slate-500 text-xs mt-0.5">Pastikan sudah transfer ke rekening penyewa</p>
            </div>
        </div>

        {{-- Info Refund --}}
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 mb-4">
            <div class="flex justify-between text-sm mb-1">
                <span class="text-slate-500">Penyewa</span>
                <span class="font-semibold" id="modalNama">-</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-slate-500">Jumlah Refund</span>
                <span class="font-bold text-red-600" id="modalJumlah">-</span>
            </div>
        </div>

        <form id="refundForm" method="POST" action="">
            @csrf
            <div class="mb-4">
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                    Bukti Transfer Refund <span class="text-red-500">*</span>
                    <span class="text-slate-400 font-normal">(JPG/PNG maks. 2MB)</span>
                </label>
                <label class="flex flex-col items-center justify-center w-full h-28 border-2
                              border-dashed border-slate-300 rounded-xl cursor-pointer
                              hover:border-red-400 hover:bg-red-50 transition-all">
                    <div id="modalUploadPlaceholder" class="flex flex-col items-center">
                        <i class="bi bi-cloud-upload text-2xl text-slate-400 mb-1"></i>
                        <p class="text-xs text-slate-500">Klik upload bukti</p>
                    </div>
                    <img id="modalPreviewImg" src=""
                         class="hidden max-h-24 rounded-lg object-contain">
                    <input type="file" name="bukti_refund" id="modalBuktiInput"
                           class="hidden" accept="image/*" required>
                </label>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                    Catatan <span class="text-slate-400 font-normal">(opsional)</span>
                </label>
                <textarea name="catatan" rows="2"
                          class="w-full px-3 py-2 rounded-xl border-2 border-slate-200
                                 focus:border-red-400 outline-none text-sm resize-none"
                          placeholder="Contoh: Refund via transfer BCA tanggal..."></textarea>
            </div>

            <div class="flex gap-3">
                <button type="button" onclick="closeModal()"
                        class="flex-1 py-2.5 rounded-xl border-2 border-slate-200 text-slate-600
                               font-semibold text-sm hover:border-slate-300 transition-all">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 py-2.5 rounded-xl bg-red-600 hover:bg-red-700
                               text-white font-semibold text-sm transition-all">
                    <i class="bi bi-check-circle mr-1.5"></i>Konfirmasi Refund
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openModal(bookingId, nama, jumlah) {
        document.getElementById('modalNama').textContent   = nama;
        document.getElementById('modalJumlah').textContent = jumlah;
        document.getElementById('refundForm').action =
            '/admin/refund/' + bookingId + '/proses';

        // Reset preview
        document.getElementById('modalUploadPlaceholder').classList.remove('hidden');
        document.getElementById('modalPreviewImg').classList.add('hidden');
        document.getElementById('modalBuktiInput').value = '';

        const modal = document.getElementById('refundModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        const modal = document.getElementById('refundModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // Tutup modal klik di luar
    document.getElementById('refundModal').addEventListener('click', function (e) {
        if (e.target === this) closeModal();
    });

    // Preview bukti
    document.getElementById('modalBuktiInput').addEventListener('change', function () {
        if (!this.files[0]) return;
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('modalUploadPlaceholder').classList.add('hidden');
            const img = document.getElementById('modalPreviewImg');
            img.src = e.target.result;
            img.classList.remove('hidden');
        };
        reader.readAsDataURL(this.files[0]);
    });
</script>
@endpush
@endsection
