@extends('layouts.app')
@section('title', 'Booking Kamar — ' . $kamar->nama_kamar)
@section('page-title', 'Konfirmasi Booking')
@section('content')

<div class="mb-6 flex items-center gap-3">
    <a href="javascript:history.back()"
       class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200
              text-slate-500 hover:text-primary-700 hover:border-primary-300 transition-all">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1 class="text-2xl font-sora font-bold text-primary-900">Konfirmasi Booking</h1>
        <p class="text-slate-500 text-sm mt-0.5">Isi detail masa sewa sebelum melanjutkan</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Form --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 lg:p-8">

            @if($errors->any())
            <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200">
                <ul class="list-disc list-inside text-sm text-red-700 space-y-1">
                    @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('penyewa.booking.store', $kamar->id) }}">
                @csrf

                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Tanggal Mulai Sewa <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="tanggal_mulai"
                               class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                      focus:border-primary-400 focus:ring-4 focus:ring-primary-50
                                      outline-none transition-all text-sm"
                               min="{{ date('Y-m-d') }}"
                               value="{{ old('tanggal_mulai', date('Y-m-d')) }}" required>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Durasi Sewa <span class="text-red-500">*</span>
                        </label>
                        <select name="durasi_bulan" id="durasi_bulan"
                                class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                       focus:border-primary-400 focus:ring-4 focus:ring-primary-50
                                       outline-none transition-all text-sm bg-white" required>
                            @for($i = 1; $i <= 24; $i++)
                            <option value="{{ $i }}" {{ old('durasi_bulan', 1) == $i ? 'selected' : '' }}>
                                {{ $i }} Bulan
                            </option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Pesan untuk Pemilik
                            <span class="text-slate-400 font-normal">(opsional)</span>
                        </label>
                        <textarea name="pesan_penyewa" rows="3"
                                  class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                         focus:border-primary-400 focus:ring-4 focus:ring-primary-50
                                         outline-none transition-all text-sm resize-none"
                                  placeholder="Contoh: Saya ingin pindah tanggal 1 bulan depan...">{{ old('pesan_penyewa') }}</textarea>
                    </div>

                    {{-- Preview Harga --}}
                    <div class="p-4 rounded-xl bg-primary-50 border-2 border-primary-100">
                        <p class="text-xs font-semibold text-primary-700 uppercase tracking-wide mb-3">
                            Ringkasan Pembayaran
                        </p>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between text-slate-600">
                                <span>Harga per bulan</span>
                                <span class="font-medium">{{ $kamar->harga_format }}</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Durasi</span>
                                <span class="font-medium" id="preview_durasi">1 Bulan</span>
                            </div>
                            <div class="border-t border-primary-200 pt-2 flex justify-between">
                                <span class="font-bold text-primary-900">Total Pembayaran</span>
                                <span class="font-bold text-primary-700 text-base" id="preview_total">
                                    {{ $kamar->harga_format }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex gap-3 mt-6">
                    <a href="javascript:history.back()"
                       class="px-5 py-2.5 rounded-xl border-2 border-slate-200 text-slate-600
                              hover:border-slate-300 font-semibold text-sm transition-all">
                        Batal
                    </a>
                    <button type="submit"
                            class="flex-1 px-6 py-2.5 rounded-xl bg-primary-700 hover:bg-primary-800
                                   text-white font-semibold text-sm transition-all shadow-sm shadow-primary-200">
                        <i class="bi bi-calendar-check-fill mr-1.5"></i>Buat Booking
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Sidebar Info Kamar --}}
    <div>
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden sticky top-20">
            @if($kamar->kos->fotos->isNotEmpty())
            <img src="{{ asset('storage/'.$kamar->kos->fotos->first()->path) }}"
                 class="w-full h-40 object-cover" alt="{{ $kamar->kos->nama_kos }}">
            @else
            <div class="h-40 bg-gradient-to-br from-primary-700 to-sky-500 flex items-center justify-center">
                <i class="bi bi-house-fill text-5xl text-white/20"></i>
            </div>
            @endif

            <div class="p-5">
                <h3 class="font-sora font-bold text-primary-900">{{ $kamar->kos->nama_kos }}</h3>
                <p class="text-slate-500 text-xs mt-1 mb-3">
                    <i class="bi bi-geo-alt mr-1"></i>{{ Str::limit($kamar->kos->alamat, 50) }}
                </p>
                <div class="border-t border-slate-100 pt-3 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Tipe Kamar</span>
                        <span class="font-semibold text-slate-800">{{ $kamar->nama_kamar }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Harga/Bulan</span>
                        <span class="font-bold text-primary-700">{{ $kamar->harga_format }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Pemilik</span>
                        <span class="text-slate-700">{{ $kamar->kos->owner->name ?? '-' }}</span>
                    </div>
                </div>
                @if($kamar->fasilitas->isNotEmpty())
                <div class="mt-3 pt-3 border-t border-slate-100">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Fasilitas</p>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($kamar->fasilitas->take(6) as $f)
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-lg
                                     bg-primary-50 text-primary-700 text-xs font-medium">
                            <i class="bi {{ $f->icon }} text-xs"></i>{{ $f->nama }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
    const harga  = {{ $kamar->harga_per_bulan }};
    const durasi = document.getElementById('durasi_bulan');
    const prevD  = document.getElementById('preview_durasi');
    const prevT  = document.getElementById('preview_total');

    function fmt(n) {
        return 'Rp ' + n.toLocaleString('id-ID');
    }

    durasi.addEventListener('change', function () {
        const d = parseInt(this.value);
        prevD.textContent = d + ' Bulan';
        prevT.textContent = fmt(harga * d);
    });
</script>
@endpush
@endsection
