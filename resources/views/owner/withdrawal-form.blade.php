@extends('layouts.app')
@section('title', 'Ajukan Penarikan Dana')
@section('page-title', 'Ajukan Penarikan Dana')
@section('content')

<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('owner.wallet.index') }}"
       class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200
              text-slate-500 hover:text-primary-700 hover:border-primary-300 transition-all">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1 class="text-2xl font-sora font-bold text-primary-900">Ajukan Penarikan Dana</h1>
        <p class="text-slate-500 text-sm mt-0.5">
            Saldo tersedia: <strong class="text-primary-700">{{ $wallet->saldo_format }}</strong>
        </p>
    </div>
</div>

<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 lg:p-8">

        @if($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200">
            <ul class="list-disc list-inside text-sm text-red-700 space-y-1">
                @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('owner.withdrawal.store') }}">
            @csrf

            {{-- Jumlah --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                    Jumlah Penarikan <span class="text-red-500">*</span>
                </label>
                <div class="flex">
                    <span class="flex items-center px-4 py-2.5 rounded-l-xl border-2 border-r-0
                                 border-slate-200 bg-primary-50 text-primary-700 font-bold text-sm">
                        Rp
                    </span>
                    <input type="number" name="jumlah"
                           class="flex-1 px-4 py-2.5 rounded-r-xl border-2 border-slate-200
                                  focus:border-primary-400 focus:ring-4 focus:ring-primary-50
                                  outline-none transition-all text-sm"
                           placeholder="Minimal 10.000"
                           value="{{ old('jumlah') }}"
                           min="10000" max="{{ $wallet->saldo }}" required>
                </div>
                <p class="text-xs text-slate-400 mt-1">
                    Saldo tersedia: <strong>{{ $wallet->saldo_format }}</strong> · Minimum Rp 10.000
                </p>
            </div>

            <div class="border-t border-slate-100 pt-5 mb-5">
                <h3 class="font-sora font-bold text-slate-700 mb-4 text-sm">Info Rekening Tujuan</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Nama Bank <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama_bank"
                               class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                      focus:border-primary-400 focus:ring-4 focus:ring-primary-50
                                      outline-none transition-all text-sm"
                               placeholder="BCA, BNI, Mandiri, BRI..."
                               value="{{ old('nama_bank') }}" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Nama Pemilik Rekening <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama_rekening"
                               class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                      focus:border-primary-400 focus:ring-4 focus:ring-primary-50
                                      outline-none transition-all text-sm"
                               placeholder="Sesuai nama di buku rekening"
                               value="{{ old('nama_rekening', $owner->name) }}" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Nomor Rekening <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nomor_rekening"
                               class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                      focus:border-primary-400 focus:ring-4 focus:ring-primary-50
                                      outline-none transition-all text-sm"
                               placeholder="1234567890"
                               value="{{ old('nomor_rekening') }}" required>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Catatan <span class="text-slate-400 font-normal">(opsional)</span>
                        </label>
                        <textarea name="catatan_owner" rows="2"
                                  class="w-full px-4 py-2.5 rounded-xl border-2 border-slate-200
                                         focus:border-primary-400 focus:ring-4 focus:ring-primary-50
                                         outline-none transition-all text-sm resize-none"
                                  placeholder="Catatan tambahan untuk admin...">{{ old('catatan_owner') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 mb-5 text-sm text-amber-700">
                <i class="bi bi-exclamation-triangle-fill mr-1.5"></i>
                Saldo akan langsung dipotong saat pengajuan dikirim. Proses transfer oleh admin dalam
                <strong>1-3 hari kerja</strong>.
            </div>

            <div class="flex gap-3">
                <a href="{{ route('owner.wallet.index') }}"
                   class="px-5 py-2.5 rounded-xl border-2 border-slate-200 text-slate-600
                          hover:border-slate-300 font-semibold text-sm transition-all">
                    Batal
                </a>
                <button type="submit"
                        class="flex-1 py-2.5 rounded-xl bg-primary-700 hover:bg-primary-800
                               text-white font-semibold text-sm transition-all">
                    <i class="bi bi-send mr-1.5"></i>Ajukan Penarikan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
