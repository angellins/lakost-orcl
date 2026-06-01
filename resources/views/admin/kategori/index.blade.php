@extends('layouts.app')
@section('title', 'Kategori Kos')
@section('page-title', 'Kategori Kos')
@section('content')

<div class="mb-6 flex items-center justify-between flex-wrap gap-3">
    <div>
        <h1 class="text-2xl font-sora font-bold text-primary-900">Manajemen Kategori</h1>
        <p class="text-slate-500 text-sm mt-1">Kelola jenis kos yang tersedia di platform</p>
    </div>
    <a href="{{ route('admin.kategori.create') }}"
       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary-700
              hover:bg-primary-800 text-white font-semibold text-sm transition-all shadow-sm">
        <i class="bi bi-plus-circle-fill"></i>Tambah Kategori
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    @if($kategoriList->isEmpty())
    <div class="p-16 text-center text-slate-400">
        <i class="bi bi-tags text-5xl block mb-2"></i>
        <p class="font-semibold">Belum ada kategori</p>
    </div>
    @else
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-primary-50 border-b border-primary-100">
                    <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">#</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Nama</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Deskripsi</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Jumlah Kos</th>
                    <th class="text-right px-5 py-3 text-xs font-semibold text-primary-700 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($kategoriList as $i => $k)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-5 py-4 text-slate-400">{{ $i + 1 }}</td>
                    <td class="px-5 py-4">
                        <span class="font-semibold text-slate-800">{{ $k->nama }}</span>
                    </td>
                    <td class="px-5 py-4 text-slate-500">{{ $k->deskripsi ?: '-' }}</td>
                    <td class="px-5 py-4">
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-primary-100 text-primary-700">
                            {{ $k->kos_count }} kos
                        </span>
                    </td>
                    <td class="px-5 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.kategori.edit', $k->id) }}"
                               class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-primary-50
                                      text-primary-700 border border-primary-200 hover:bg-primary-100 transition-colors">
                                <i class="bi bi-pencil mr-1"></i>Edit
                            </a>
                            <form method="POST" action="{{ route('admin.kategori.destroy', $k->id) }}"
                                  onsubmit="return confirm('Hapus kategori {{ addslashes($k->nama) }}?')">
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
    @endif
</div>
@endsection
