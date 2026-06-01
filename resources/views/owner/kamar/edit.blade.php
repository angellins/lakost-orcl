@extends('layouts.app')
@section('title', 'Edit Kamar — ' . $kamar->nama_kamar)
@section('page-title', 'Edit Kamar')
@section('content')

<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('owner.kos.kamar.index', $kos->id) }}"
       class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200
              text-slate-500 hover:text-primary-700 hover:border-primary-300 transition-all">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1 class="text-2xl font-sora font-bold text-primary-900">Edit Kamar</h1>
        <p class="text-slate-500 text-sm mt-0.5">
            {{ $kos->nama_kos }} › {{ $kamar->nama_kamar }}
        </p>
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

        <form method="POST" action="{{ route('owner.kos.kamar.update', [$kos->id, $kamar->id]) }}">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Nama / Tipe Kamar <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="nama_kamar"
                           class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                  focus:border-primary-400 focus:ring-4 focus:ring-primary-50
                                  outline-none transition-all text-sm"
                           value="{{ old('nama_kamar', $kamar->nama_kamar) }}" required>
                </div>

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
                               value="{{ old('harga_per_bulan', $kamar->harga_per_bulan) }}"
                               min="0" required>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Jumlah Unit <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="stok"
                           class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                  focus:border-primary-400 focus:ring-4 focus:ring-primary-50
                                  outline-none transition-all text-sm"
                           value="{{ old('stok', $kamar->stok) }}" min="1" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Status</label>
                    <select name="status"
                            class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                   focus:border-primary-400 focus:ring-4 focus:ring-primary-50
                                   outline-none transition-all text-sm bg-white" required>
                        <option value="tersedia" {{ old('status', $kamar->status) == 'tersedia' ? 'selected' : '' }}>
                            ✅ Tersedia
                        </option>
                        <option value="penuh" {{ old('status', $kamar->status) == 'penuh' ? 'selected' : '' }}>
                            🔴 Penuh
                        </option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Keterangan</label>
                    <input type="text" name="deskripsi"
                           class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                  focus:border-primary-400 focus:ring-4 focus:ring-primary-50
                                  outline-none transition-all text-sm"
                           value="{{ old('deskripsi', $kamar->deskripsi) }}">
                </div>

            </div>

            {{-- Fasilitas --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-slate-700 mb-3">
                    <i class="bi bi-stars text-primary-500 mr-1.5"></i>Fasilitas Kamar
                </label>

                @if($fasilitasList->isNotEmpty())
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-2 mb-3">
                    @foreach($fasilitasList as $f)
                    @php $checked = in_array($f->id, old('fasilitas_ids', $fasilitasTerpilih)); @endphp
                    <label class="relative flex items-center gap-2.5 p-3 rounded-xl border-2 cursor-pointer
                                  transition-all {{ $checked ? 'border-primary-500 bg-primary-50' : 'border-slate-200 hover:border-primary-300 hover:bg-primary-50' }}">
                        <input type="checkbox" name="fasilitas_ids[]" value="{{ $f->id }}"
                               class="w-4 h-4 accent-primary-600"
                               {{ $checked ? 'checked' : '' }}>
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
                @endif

                <div class="p-4 rounded-xl bg-amber-50 border border-amber-200">
                    <label class="block text-xs font-semibold text-amber-700 mb-1.5">
                        <i class="bi bi-pencil me-1"></i>Tambah Fasilitas Custom Baru
                    </label>
                    <input type="text" name="fasilitas_custom"
                           class="w-full px-3 py-2 rounded-lg border border-amber-300
                                  focus:border-amber-500 outline-none text-sm bg-white"
                           placeholder="Pisah dengan koma: Kulkas Mini, Water Heater"
                           value="{{ old('fasilitas_custom') }}">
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
                    <i class="bi bi-floppy me-1.5"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
