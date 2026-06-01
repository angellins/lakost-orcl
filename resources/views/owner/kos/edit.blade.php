@extends('layouts.app')
@section('title', 'Edit Kos — ' . $kos->nama_kos)
@section('page-title', 'Edit Kos')
@section('content')

<div class="mb-6 flex items-center gap-3 animate-fade-up">
    <a href="{{ route('owner.dashboard') }}"
       class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200
              text-slate-500 hover:text-[#1D4ED8] hover:border-[#1D4ED8]/30 transition-all shadow-sm">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1 class="text-2xl font-sora font-bold text-[#1E3A8A]">Edit Kos</h1>
        <p class="text-slate-500 text-sm mt-0.5">{{ $kos->nama_kos }}</p>
    </div>
</div>

<div class="max-w-3xl animate-fade-up">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/60 p-6 lg:p-8">

        @if($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200">
            <ul class="list-disc list-inside text-sm text-rose-700 space-y-1 font-medium">
                @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('owner.kos.update', $kos->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">
                        Nama Kos <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="nama_kos"
                           class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                  focus:border-[#1D4ED8] focus:ring-4 focus:ring-[#1D4ED8]/10
                                  outline-none transition-all text-sm font-semibold text-slate-800"
                           value="{{ old('nama_kos', $kos->nama_kos) }}" required>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">
                        Alamat <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="alamat" rows="2"
                              class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                     focus:border-[#1D4ED8] focus:ring-4 focus:ring-[#1D4ED8]/10
                                     outline-none transition-all text-sm resize-none font-medium text-slate-700"
                              required>{{ old('alamat', $kos->alamat) }}</textarea>
                </div>

                {{-- Koordinat Maps (Stay Menetap Mengunci Nilai) --}}
                <div class="md:col-span-2 grid grid-cols-2 gap-3 bg-slate-50/60 p-4 rounded-xl border border-slate-100">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">
                            Latitude <span class="font-normal text-slate-400">(Angka Depan)</span>
                        </label>
                        <input type="number" name="latitude" step="any"
                               class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                      focus:border-[#1D4ED8] outline-none transition-all text-sm text-slate-700 font-mono"
                               placeholder="-7.1194"
                               value="{{ old('latitude', $kos->latitude) }}">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">
                            Longitude <span class="font-normal text-slate-400">(Angka Belakang)</span>
                        </label>
                        <input type="number" name="longitude" step="any"
                               class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                      focus:border-[#1D4ED8] outline-none transition-all text-sm text-slate-700 font-mono"
                               placeholder="112.4157"
                               value="{{ old('longitude', $kos->longitude) }}">
                    </div>
                    <p class="col-span-2 text-[11px] text-slate-400 font-medium leading-normal mt-1">
                        <i class="bi bi-info-circle text-[#1D4ED8]"></i>
                        Koordinat ini digunakan sistem untuk merender peta otomatis pada detail penyewa agar presisi mengarah ke unit kos Anda.
                    </p>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">Kategori</label>
                    <select name="kategori_id"
                            class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                   focus:border-[#1D4ED8] focus:ring-4 focus:ring-[#1D4ED8]/10
                                   outline-none transition-all text-sm bg-white font-medium text-slate-700">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoriList as $k)
                            <option value="{{ $k->id }}"
                                    {{ old('kategori_id', $kos->kategori_id) == $k->id ? 'selected' : '' }}>
                                {{ $k->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">Deskripsi</label>
                    <textarea name="deskripsi" rows="4"
                              class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                     focus:border-[#1D4ED8] focus:ring-4 focus:ring-[#1D4ED8]/10
                                     outline-none transition-all text-sm resize-none text-slate-700 font-medium">{{ old('deskripsi', $kos->deskripsi) }}</textarea>
                </div>

                {{-- Foto Existing Berhasil Tersimpan --}}
                @if($kos->fotos->isNotEmpty())
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">
                        Foto Saat Ini <span class="text-slate-400 font-normal text-xs">(Centang boks merah untuk menghapus foto)</span>
                    </label>
                    <div class="flex flex-wrap gap-3">
                        @foreach($kos->fotos as $foto)
                        <div class="relative group">
                            <img src="{{ asset('storage/'.$foto->path) }}"
                                 class="w-24 h-24 object-cover rounded-xl border-2 border-slate-200 shadow-sm">
                            <label class="absolute top-1.5 right-1.5 cursor-pointer bg-white/80 p-1 rounded-md border border-slate-200 shadow-sm flex items-center justify-center">
                                <input type="checkbox" name="hapus_foto[]"
                                       value="{{ $foto->id }}"
                                       class="w-3.5 h-3.5 accent-rose-500 rounded">
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

{{-- Upload Banyak Foto Baru --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700 mb-1.5">
                        Tambah Banyak Foto Baru (Carousel)
                    </label>
                    <div class="flex flex-col items-center justify-center w-full h-28 border-2
                                border-dashed border-slate-300 rounded-xl cursor-pointer bg-slate-50/50
                                hover:border-[#1D4ED8] hover:bg-blue-50/30 transition-all relative group">
                        <i class="bi bi-cloud-arrow-up text-3xl text-slate-400 group-hover:text-[#1D4ED8] mb-1"></i>
                        <p class="text-xs text-slate-500 font-bold group-hover:text-[#1E3A8A]">Klik untuk memilih beberapa foto sekaligus</p>

                        {{-- NAMA INPUT HARUS SINKRON: foto_kos_baru[] --}}
                        <input type="file" name="foto_kos_baru[]" class="absolute inset-0 opacity-0 cursor-pointer w-full h-full" multiple accept="image/*" id="newFotoInput">
                    </div>

                    <div id="new-foto-preview" class="flex flex-wrap gap-2.5 mt-3"></div>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('owner.dashboard') }}"
                   class="px-5 py-2.5 rounded-xl border-2 border-slate-200 text-slate-600
                          hover:border-slate-300 font-bold text-sm transition-all bg-white shadow-sm">
                    Batal
                </a>
                <button type="submit"
                        class="flex-1 md:flex-none px-8 py-2.5 rounded-xl bg-[#7288AE]
                               hover:bg-[#4B5694] text-white font-bold text-sm
                               transition-all shadow-sm shadow-[#1D4ED8]/20 flex items-center justify-center gap-2">
                    <i class="bi bi-floppy-fill"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    let formChanged = false;

    // 1. Deteksi jika ada perubahan input di dalam form
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('input', () => { formChanged = true; });
        form.addEventListener('change', () => { formChanged = true; });

        // Jika form di-submit secara sah, matikan flag peringatan
        form.addEventListener('submit', () => { formChanged = false; });
    }

    // 2. Intersepsi Tombol Kembali (Panah Kiri)
    const btnKembali = document.querySelector('a[href*="dashboard"]');
    if (btnKembali) {
        btnKembali.addEventListener('click', function (e) {
            if (formChanged) {
                e.preventDefault(); // Blokir jalan kembali dulu

                const yakin = confirm('Perubahan belum disimpan. Yakin ingin membatalkan perubahan dan kembali ke dashboard?');
                if (yakin) {
                    window.location.href = this.href; // Jika oke, baru jalan balik
                }
            }
        });
    }

    // 3. Logika Penampung Multi-Preview Foto (Tetap Dipertahankan)
    document.getElementById('newFotoInput').addEventListener('change', function (e) {
        const preview = document.getElementById('new-foto-preview');
        preview.innerHTML = '';

        const files = e.target.files;
        if (files && files.length > 0) {
            formChanged = true; // Set flag berubah karena ada foto baru masuk
            Array.from(files).forEach(file => {
                const reader = new FileReader();
                reader.onload = function (event) {
                    const div = document.createElement('div');
                    div.className = 'relative shadow-sm rounded-xl overflow-hidden border border-slate-200/80 bg-white p-1';

                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.className = 'w-20 h-20 object-cover rounded-lg';

                    div.appendChild(img);
                    preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        }
    });
</script>
@endpush
@endsection
