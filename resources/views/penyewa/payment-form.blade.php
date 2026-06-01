@extends('layouts.app')
@section('title', 'Upload Bukti Transfer')
@section('page-title', 'Upload Bukti Transfer')
@section('content')

<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('penyewa.booking.detail', $booking->id) }}"
       class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200
              text-slate-500 hover:text-primary-700 hover:border-primary-300 transition-all">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1 class="text-2xl font-sora font-bold text-primary-900">Upload Bukti Transfer</h1>
        <p class="text-slate-500 text-sm mt-0.5">Booking #{{ $booking->id }} · {{ $booking->kos->nama_kos }}</p>
    </div>
</div>

<div class="max-w-2xl space-y-5">

    {{-- Info Rekening Tujuan --}}
    <div class="p-5 rounded-2xl bg-gradient-to-br from-primary-800 to-primary-600 text-white">
        <p class="text-xs font-semibold uppercase tracking-widest text-primary-200 mb-3">
            <i class="bi bi-bank mr-1.5"></i>Transfer ke Rekening Berikut
        </p>
        <div class="grid grid-cols-2 gap-y-2 text-sm mb-4">
            <span class="text-primary-300">Bank</span>
            <span class="font-bold">BCA</span>
            <span class="text-primary-300">No. Rekening</span>
            <span class="font-bold tracking-wider">1234 5678 90</span>
            <span class="text-primary-300">Atas Nama</span>
            <span class="font-bold">LAKOST INDONESIA</span>
        </div>
        <div class="border-t border-white/20 pt-3 flex items-center justify-between">
            <span class="text-primary-200 text-sm">Total Transfer</span>
            <span class="font-sora font-bold text-xl">{{ $booking->total_harga_format }}</span>
        </div>
        <div class="mt-3 p-2.5 rounded-xl bg-white/10 text-xs text-primary-200">
            <i class="bi bi-exclamation-triangle mr-1"></i>
            Transfer tepat sesuai nominal. Jangan dibulatkan atau dikurangi.
        </div>
    </div>

    {{-- Rejected Warning --}}
    @if($payment->status === 'REJECTED' && $payment->catatan_verifikasi)
    <div class="p-4 rounded-xl bg-red-50 border border-red-200">
        <p class="font-semibold text-red-800 text-sm mb-1">
            <i class="bi bi-x-circle-fill mr-1.5"></i>Bukti sebelumnya ditolak
        </p>
        <p class="text-red-700 text-sm">{{ $payment->catatan_verifikasi }}</p>
    </div>
    @endif

    {{-- Form Upload --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">

        @if($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200">
            <ul class="list-disc list-inside text-sm text-red-700 space-y-1">
                @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
        @endif

        <form method="POST"
              action="{{ route('penyewa.payment.upload', $booking->id) }}"
              enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Metode Pembayaran <span class="text-red-500">*</span>
                    </label>
                    <select name="metode_pembayaran"
                            class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                   focus:border-primary-400 outline-none transition-all text-sm bg-white"
                            required>
                        <option value="">-- Pilih --</option>
                        @foreach(['Cash', 'Mobile Banking', 'ATM', 'e-wallet'] as $m)
                        <option value="{{ $m }}" {{ old('metode_pembayaran') == $m ? 'selected' : '' }}>
                            {{ $m }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Tanggal Transfer <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="tanggal_bayar"
                           class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                  focus:border-primary-400 outline-none transition-all text-sm"
                           max="{{ date('Y-m-d') }}"
                           value="{{ old('tanggal_bayar', date('Y-m-d')) }}" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Bank Pengirim <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="bank_pengirim"
                           class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                  focus:border-primary-400 outline-none transition-all text-sm"
                           placeholder="BCA, BNI, Mandiri..."
                           value="{{ old('bank_pengirim') }}" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Nama Pengirim <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama_pengirim"
                           class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                  focus:border-primary-400 outline-none transition-all text-sm"
                           placeholder="Sesuai nama di rekening"
                           value="{{ old('nama_pengirim', Auth::user()->name) }}" required>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Nomor Rekening Pengirim <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nomor_rekening_pengirim"
                           class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                  focus:border-primary-400 outline-none transition-all text-sm"
                           placeholder="Nomor rekening asal transfer"
                           value="{{ old('nomor_rekening_pengirim') }}" required>
                </div>
            </div>

            {{-- Upload Bukti --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Foto Bukti Transfer <span class="text-red-500">*</span>
                    <span class="text-slate-400 font-normal">(JPG/PNG, maks. 3MB)</span>
                </label>
                <label class="flex flex-col items-center justify-center w-full h-36 border-2
                              border-dashed border-slate-300 rounded-xl cursor-pointer
                              hover:border-primary-400 hover:bg-primary-50 transition-all"
                       id="uploadLabel">
                    <div id="uploadPlaceholder" class="flex flex-col items-center">
                        <i class="bi bi-cloud-upload text-3xl text-slate-400 mb-1"></i>
                        <p class="text-sm text-slate-500">Klik untuk pilih foto bukti transfer</p>
                    </div>
                    <img id="buktiPreviewImg" src="" class="hidden max-h-32 rounded-lg object-contain">
                    <input type="file" name="bukti_transfer" id="buktiInput"
                           class="hidden" accept="image/*" required>
                </label>
            </div>

            <button type="submit"
                    class="w-full py-3 rounded-xl bg-primary-700 hover:bg-primary-800
                           text-white font-semibold text-sm transition-all shadow-sm shadow-primary-200">
                <i class="bi bi-upload mr-1.5"></i>Kirim Bukti Transfer
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('buktiInput').addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('uploadPlaceholder').classList.add('hidden');
            const img = document.getElementById('buktiPreviewImg');
            img.src = e.target.result;
            img.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush
@endsection
