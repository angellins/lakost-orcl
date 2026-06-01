@extends('layouts.app')
@section('title', 'Tambah Kos Baru')
@section('page-title', 'Tambah Kos Baru')
@section('content')

<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('owner.dashboard') }}"
       class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200
              text-slate-500 hover:text-primary-700 hover:border-primary-300 transition-all">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1 class="text-2xl font-sora font-bold text-primary-900">Tambah Kos Baru</h1>
        <p class="text-slate-500 text-sm mt-0.5">Isi informasi dasar kos. Kamar ditambahkan setelah ini.</p>
    </div>
</div>

<div class="max-w-3xl">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 lg:p-8">

        @if($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200">
            <ul class="list-disc list-inside text-sm text-red-700 space-y-1">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('owner.kos.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">

                {{-- Nama Kos --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Nama Kos <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama_kos"
                           class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                  focus:border-primary-400 focus:ring-4 focus:ring-primary-50
                                  outline-none transition-all text-sm"
                           placeholder="Contoh: Kos Melati Indah"
                           value="{{ old('nama_kos') }}" required>
                </div>

                {{-- Alamat --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Alamat Lengkap <span class="text-red-500">*</span>
                    </label>
                    <textarea name="alamat" rows="2"
                              class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                     focus:border-primary-400 focus:ring-4 focus:ring-primary-50
                                     outline-none transition-all text-sm resize-none"
                              placeholder="Jl. Contoh No. 12, Kelurahan, Kecamatan, Kota"
                              required>{{ old('alamat') }}</textarea>
                </div>

                {{-- Kategori --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Kategori Kos
                    </label>
                    <select name="kategori_id"
                            class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                   focus:border-primary-400 focus:ring-4 focus:ring-primary-50
                                   outline-none transition-all text-sm bg-white">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoriList as $k)
                            <option value="{{ $k->id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }}>
                                {{ $k->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Deskripsi --}}
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Deskripsi & Peraturan Kos
                    </label>
                    <textarea name="deskripsi" rows="4"
                              class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                     focus:border-primary-400 focus:ring-4 focus:ring-primary-50
                                     outline-none transition-all text-sm resize-none"
                              placeholder="Deskripsikan kos, fasilitas umum, dan peraturan yang berlaku...">{{ old('deskripsi') }}</textarea>
                </div>

                {{-- Upload Foto --}}
        <div class="md:col-span-2">
            <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                Foto Kos
                <span class="text-slate-400 font-normal">(Maks. 5 foto · JPG/PNG/WEBP · maks. 2MB/foto)</span>
            </label>

            {{-- Drop Zone --}}
            <label for="fotoInput"
                class="flex flex-col items-center justify-center w-full h-36 border-2
                        border-dashed border-slate-300 rounded-xl cursor-pointer
                        hover:border-primary-400 hover:bg-primary-50 transition-all"
                id="dropZone">
                <i class="bi bi-images text-3xl text-slate-400 mb-1" id="dropIcon"></i>
                <p class="text-sm text-slate-500" id="dropText">
                    Klik atau drag & drop foto kos di sini
                </p>
                <p class="text-xs text-slate-400 mt-0.5">Bisa pilih banyak foto sekaligus</p>
                <input type="file"
                    name="fotos[]"
                    id="fotoInput"
                    class="hidden"
                    multiple
                    accept="image/jpg,image/jpeg,image/png,image/webp">
            </label>

            {{-- Preview Grid --}}
            <div id="fotoPreviewGrid"
                class="hidden mt-3 grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-2">
            </div>

            {{-- Counter --}}
            <p id="fotoCounter" class="hidden text-xs text-slate-500 mt-2">
                <span id="fotoCount">0</span> foto dipilih
            </p>
        </div>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('owner.dashboard') }}"
                   class="px-5 py-2.5 rounded-xl border-2 border-slate-200 text-slate-600
                          hover:border-slate-300 font-semibold text-sm transition-all">
                    Batal
                </a>
                <button type="submit"
                        class="flex-1 md:flex-none px-8 py-2.5 rounded-xl bg-primary-700
                               hover:bg-primary-800 text-white font-semibold text-sm
                               transition-all shadow-sm shadow-primary-200">
                    <i class="bi bi-floppy me-1.5"></i>
                    Simpan & Tambah Kamar
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const input    = document.getElementById('fotoInput');
    const grid     = document.getElementById('fotoPreviewGrid');
    const counter  = document.getElementById('fotoCounter');
    const countEl  = document.getElementById('fotoCount');
    const dropIcon = document.getElementById('dropIcon');
    const dropText = document.getElementById('dropText');

    input.addEventListener('change', function () {
        renderPreviews(Array.from(this.files));
    });

    function renderPreviews(files) {
        grid.innerHTML = '';

        if (files.length === 0) {
            grid.classList.add('hidden');
            counter.classList.add('hidden');
            dropIcon.className = 'bi bi-images text-3xl text-slate-400 mb-1';
            dropText.textContent = 'Klik atau drag & drop foto kos di sini';
            return;
        }

        grid.classList.remove('hidden');
        grid.classList.add('grid');
        counter.classList.remove('hidden');
        countEl.textContent = files.length;
        dropText.textContent = files.length + ' foto dipilih — klik untuk ganti';
        dropIcon.className = 'bi bi-check-circle text-2xl text-emerald-500 mb-1';

        files.forEach((file, idx) => {
            const reader = new FileReader();
            reader.onload = e => {
                const wrap = document.createElement('div');
                wrap.className = 'relative group aspect-square';

                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'w-full h-full object-cover rounded-xl border-2 border-slate-200';

                // Badge urutan
                const badge = document.createElement('span');
                badge.className = 'absolute top-1 left-1 w-5 h-5 rounded-full bg-primary-700 ' +
                                  'text-white text-[10px] font-bold flex items-center justify-center';
                badge.textContent = idx + 1;

                // Overlay nama file
                const name = document.createElement('div');
                name.className = 'absolute bottom-0 left-0 right-0 bg-black/50 text-white ' +
                                 'text-[10px] p-1 rounded-b-xl truncate opacity-0 ' +
                                 'group-hover:opacity-100 transition-opacity';
                name.textContent = file.name;

                wrap.appendChild(img);
                wrap.appendChild(badge);
                wrap.appendChild(name);
                grid.appendChild(wrap);
            };
            reader.readAsDataURL(file);
        });
    }

    // Drag & drop
    const dropZone = document.getElementById('dropZone');
    ['dragenter','dragover'].forEach(ev => {
        dropZone.addEventListener(ev, e => {
            e.preventDefault();
            dropZone.classList.add('border-primary-500', 'bg-primary-50');
        });
    });
    ['dragleave','drop'].forEach(ev => {
        dropZone.addEventListener(ev, e => {
            e.preventDefault();
            dropZone.classList.remove('border-primary-500', 'bg-primary-50');
        });
    });
    dropZone.addEventListener('drop', e => {
        e.preventDefault();
        const dt    = e.dataTransfer;
        const files = Array.from(dt.files).filter(f => f.type.startsWith('image/'));

        // Inject ke input (DataTransfer trick)
        const dtr = new DataTransfer();
        files.forEach(f => dtr.items.add(f));
        input.files = dtr.files;

        renderPreviews(files);
    });
})();
</script>
@endpush
@endsection
