@extends('layouts.app')
@section('title', 'Tambah Kamar')
@section('page-title', 'Tambah Kamar')
@section('content')

<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('owner.kos.kamar.index', $kos->id) }}"
       class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200
              text-slate-500 hover:text-primary-700 hover:border-primary-300 transition-all">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1 class="text-2xl font-sora font-bold text-primary-900">Tambah Kamar</h1>
        <p class="text-slate-500 text-sm mt-0.5">{{ $kos->nama_kos }}</p>
    </div>
</div>

<div class="max-w-3xl">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 lg:p-8">

        @if($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200">
            <ul class="list-disc list-inside text-sm text-red-700 space-y-1">
                @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('owner.kos.kamar.store', $kos->id) }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">

                {{-- Nama Kamar --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Nama / Tipe Kamar <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama_kamar"
                           class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                  focus:border-primary-400 focus:ring-4 focus:ring-primary-50
                                  outline-none transition-all text-sm"
                           placeholder="Contoh: Kamar Standar / Tipe A / Kamar VIP"
                           value="{{ old('nama_kamar') }}" required>
                </div>

                {{-- Harga --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Harga per Bulan <span class="text-red-500">*</span>
                    </label>
                    <div class="flex">
                        <span class="flex items-center px-3 py-2.5 rounded-l-xl border-2 border-r-0
                                     border-slate-200 bg-primary-50 text-primary-700 font-bold text-sm">
                            Rp
                        </span>
                        <input type="number" name="harga_per_bulan"
                               class="flex-1 px-4 py-2.5 rounded-r-xl border-2 border-slate-200
                                      focus:border-primary-400 focus:ring-4 focus:ring-primary-50
                                      outline-none transition-all text-sm"
                               placeholder="750000"
                               value="{{ old('harga_per_bulan') }}" min="0" required>
                    </div>
                </div>

                {{-- Stok --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Jumlah Unit <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="stok"
                           class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                  focus:border-primary-400 focus:ring-4 focus:ring-primary-50
                                  outline-none transition-all text-sm"
                           value="{{ old('stok', 1) }}" min="1" required>
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select name="status"
                            class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                   focus:border-primary-400 focus:ring-4 focus:ring-primary-50
                                   outline-none transition-all text-sm bg-white" required>
                        <option value="tersedia" {{ old('status') != 'penuh' ? 'selected' : '' }}>✅ Tersedia</option>
                        <option value="penuh" {{ old('status') == 'penuh' ? 'selected' : '' }}>🔴 Penuh</option>
                    </select>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Keterangan Singkat
                    </label>
                    <input type="text" name="deskripsi"
                           class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                  focus:border-primary-400 focus:ring-4 focus:ring-primary-50
                                  outline-none transition-all text-sm"
                           placeholder="Contoh: 3x4m, lantai 2, kamar mandi dalam"
                           value="{{ old('deskripsi') }}">
                </div>

            </div>

            {{-- Fasilitas --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-slate-700 mb-3">
                    <i class="bi bi-stars text-primary-500 mr-1.5"></i>
                    Fasilitas Kamar
                </label>

                @if($fasilitasList->isNotEmpty())
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-2 mb-3">
                    @foreach($fasilitasList as $f)
                    <label class="relative flex items-center gap-2.5 p-3 rounded-xl border-2
                                  border-slate-200 cursor-pointer hover:border-primary-300
                                  hover:bg-primary-50 transition-all has-[:checked]:border-primary-500
                                  has-[:checked]:bg-primary-50">
                        <input type="checkbox" name="fasilitas_ids[]" value="{{ $f->id }}"
                               class="w-4 h-4 accent-primary-600"
                               {{ in_array($f->id, old('fasilitas_ids', [])) ? 'checked' : '' }}>
                        <i class="bi {{ $f->icon }} text-primary-500 text-sm"></i>
                        <span class="text-xs font-medium text-slate-700 leading-tight">
                            {{ $f->nama }}
                            @if($f->is_custom)
                                <span class="block text-[10px] text-amber-500 font-normal">custom</span>
                            @endif
                        </span>
                    </label>
                    @endforeach
                </div>
                @else
                    <p class="text-sm text-slate-400 mb-3">
                        Belum ada fasilitas dari admin. Tambahkan fasilitas custom di bawah.
                    </p>
                @endif

                {{-- Fasilitas Custom --}}
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-200">
                    <label class="block text-xs font-semibold text-amber-700 mb-1.5">
                        <i class="bi bi-pencil me-1"></i>
                        Tambah Fasilitas Custom
                        <span class="font-normal text-amber-600">(pisah dengan koma)</span>
                    </label>
                    <input type="text" name="fasilitas_custom"
                           class="w-full px-3 py-2 rounded-lg border border-amber-300
                                  focus:border-amber-500 outline-none text-sm bg-white"
                           placeholder="Meja Belajar, Lemari Pakaian, Springbed, Water Heater"
                           value="{{ old('fasilitas_custom') }}">
                    <p class="text-xs text-amber-600 mt-1">
                        Fasilitas custom akan tersimpan dan bisa dipilih kembali untuk kamar lain.
                    </p>
                </div>
            </div>

{{-- Foto Kamar --}}
<div class="mb-5">
    <label class="block text-sm font-semibold text-slate-700 mb-3">
        <i class="bi bi-camera text-primary-500 mr-1.5"></i>
        Foto Kamar
        <span class="text-slate-400 font-normal">(opsional · maks. 5 foto)</span>
    </label>

    <label for="fotoKamarInput"
           class="flex flex-col items-center justify-center w-full h-28 border-2
                  border-dashed border-slate-300 rounded-xl cursor-pointer
                  hover:border-primary-400 hover:bg-primary-50 transition-all">
        <i class="bi bi-camera-fill text-2xl text-slate-400 mb-1" id="kamarDropIcon"></i>
        <p class="text-xs text-slate-500" id="kamarDropText">
            Klik untuk upload foto kamar
        </p>
        <input type="file"
               name="foto_kamar[]"
               id="fotoKamarInput"
               class="hidden"
               multiple
               accept="image/jpg,image/jpeg,image/png,image/webp">
    </label>

    <div id="kamarPreviewGrid"
         class="hidden mt-3 grid grid-cols-3 sm:grid-cols-5 gap-2">
    </div>
</div>

            <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('owner.kos.kamar.index', $kos->id) }}"
                   class="px-5 py-2.5 rounded-xl border-2 border-slate-200 text-slate-600
                          hover:border-slate-300 font-semibold text-sm transition-all">
                    Batal
                </a>
                <button type="submit"
                        class="flex-1 md:flex-none px-8 py-2.5 rounded-xl bg-primary-700
                               hover:bg-primary-800 text-white font-semibold text-sm
                               transition-all shadow-sm shadow-primary-200">
                    <i class="bi bi-floppy me-1.5"></i> Simpan Kamar
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Script fasilitas checkbox (yang sudah ada) ...

    // ── Foto Kamar Preview ──
    (function () {
        const input = document.getElementById('fotoKamarInput');
        const grid  = document.getElementById('kamarPreviewGrid');
        const icon  = document.getElementById('kamarDropIcon');
        const text  = document.getElementById('kamarDropText');

        input.addEventListener('change', function () {
            grid.innerHTML = '';
            const files = Array.from(this.files);

            if (files.length === 0) {
                grid.classList.add('hidden');
                return;
            }

            text.textContent = files.length + ' foto dipilih';
            icon.className   = 'bi bi-check-circle text-xl text-emerald-500 mb-1';
            grid.classList.remove('hidden');
            grid.classList.add('grid');

            files.forEach((file, idx) => {
                const reader = new FileReader();
                reader.onload = e => {
                    const wrap  = document.createElement('div');
                    wrap.className = 'relative aspect-square';

                    const img   = document.createElement('img');
                    img.src     = e.target.result;
                    img.className = 'w-full h-full object-cover rounded-xl border-2 border-slate-200';

                    const badge = document.createElement('span');
                    badge.className = 'absolute top-1 left-1 w-5 h-5 rounded-full bg-primary-700 ' +
                                      'text-white text-[10px] font-bold flex items-center justify-center';
                    badge.textContent = idx + 1;

                    wrap.appendChild(img);
                    wrap.appendChild(badge);
                    grid.appendChild(wrap);
                };
                reader.readAsDataURL(file);
            });
        });
    })();
</script>
@endpush
@endsection
