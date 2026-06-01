@extends('layouts.app')
@section('title', 'Fasilitas')
@section('page-title', 'Fasilitas')
@section('content')

<div class="mb-6 flex items-center justify-between flex-wrap gap-3">
    <div>
        <h1 class="text-2xl font-sora font-bold text-primary-900">Manajemen Fasilitas</h1>
        <p class="text-slate-500 text-sm mt-1">Fasilitas default yang bisa dipilih owner saat tambah kamar</p>
    </div>
    <a href="{{ route('admin.fasilitas.create') }}"
       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary-700
              hover:bg-primary-800 text-white font-semibold text-sm transition-all shadow-sm">
        <i class="bi bi-plus-circle-fill"></i>Tambah Fasilitas
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    @if($fasilitasList->isEmpty())
    <div class="p-16 text-center text-slate-400">
        <i class="bi bi-stars text-5xl block mb-2"></i>
        <p class="font-semibold">Belum ada fasilitas default</p>
    </div>
    @else
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-primary-50 border-b border-primary-100">
                    <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">#</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Icon</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Nama Fasilitas</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Icon Class</th>
                    <th class="text-right px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($fasilitasList as $i => $f)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-5 py-4 text-slate-400">{{ $i + 1 }}</td>
                    <td class="px-5 py-4">
                        <div class="w-9 h-9 rounded-xl bg-primary-100 flex items-center justify-center">
                            <i class="bi {{ $f->icon }} text-primary-700"></i>
                        </div>
                    </td>
                    <td class="px-5 py-4 font-semibold text-slate-800">{{ $f->nama }}</td>
                    <td class="px-5 py-4">
                        <code class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded-lg">{{ $f->icon }}</code>
                    </td>
                    <td class="px-5 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.fasilitas.edit', $f->id) }}"
                               class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-primary-50
                                      text-primary-700 border border-primary-200 hover:bg-primary-100 transition-colors">
                                <i class="bi bi-pencil mr-1"></i>Edit
                            </a>
                            <form method="POST" action="{{ route('admin.fasilitas.destroy', $f->id) }}"
                                  onsubmit="return confirm('Hapus fasilitas {{ addslashes($f->nama) }}?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-50
                                               text-red-600 border border-red-200 hover:bg-red-100 transition-colors">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="p-4 border-t border-slate-100 bg-slate-50">
        <p class="text-xs text-slate-500">
            <i class="bi bi-info-circle mr-1.5"></i>
            Cari icon di
            <a href="https://icons.getbootstrap.com" target="_blank"
               class="text-primary-600 hover:underline font-medium">icons.getbootstrap.com</a>.
            Contoh: <code class="bg-slate-200 px-1 rounded">bi-wifi</code>,
            <code class="bg-slate-200 px-1 rounded">bi-car-front</code>,
            <code class="bg-slate-200 px-1 rounded">bi-droplet</code>
        </p>
    </div>
    @endif
</div>
@endsection
