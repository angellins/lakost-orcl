@extends('layouts.app')
@section('title', 'Edit Kategori')
@section('page-title', 'Edit Kategori')
@section('content')

<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('admin.kategori.index') }}"
       class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200
              text-slate-500 hover:text-primary-700 hover:border-primary-300 transition-all">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h1 class="text-2xl font-sora font-bold text-primary-900">Edit Kategori</h1>
</div>

<div class="max-w-lg">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
        @if($errors->any())
        <div class="mb-4 p-4 rounded-xl bg-red-50 border border-red-200">
            <ul class="list-disc list-inside text-sm text-red-700 space-y-1">
                @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('admin.kategori.update', $kategori->id) }}">
            @csrf @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Nama Kategori <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama"
                       class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                              focus:border-primary-400 focus:ring-4 focus:ring-primary-50
                              outline-none transition-all text-sm"
                       value="{{ old('nama', $kategori->nama) }}" required>
            </div>
            <div class="mb-5">
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Deskripsi</label>
                <textarea name="deskripsi" rows="3"
                          class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                 focus:border-primary-400 focus:ring-4 focus:ring-primary-50
                                 outline-none transition-all text-sm resize-none">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('admin.kategori.index') }}"
                   class="px-5 py-2.5 rounded-xl border-2 border-slate-200 text-slate-600
                          font-semibold text-sm hover:border-slate-300 transition-all">
                    Batal
                </a>
                <button type="submit"
                        class="flex-1 py-2.5 rounded-xl bg-primary-700 hover:bg-primary-800
                               text-white font-semibold text-sm transition-all">
                    <i class="bi bi-floppy mr-1.5"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
