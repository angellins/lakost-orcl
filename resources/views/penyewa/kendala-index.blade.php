@extends('layouts.app')
@section('title', 'Lapor Kendala Kamar')
@section('content')

<div class="max-w-4xl mx-auto py-6 px-4 animate-fade-up">
    <div class="mb-6">
        <h1 class="text-2xl font-sora font-bold text-[#1E3A8A]">Pusat Kendala Penyewa</h1>
        <p class="text-slate-500 text-sm mt-1">Laporkan kerusakan fasilitas atau kendala di kamar yang sedang Anda tempati saat ini.</p>
    </div>

    @if(session('success'))
    <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-700 font-medium">
        {{ session('success') }}
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm h-fit">
            <h2 class="text-md font-bold text-slate-800 mb-4 flex items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill text-amber-500"></i> Buat Laporan Baru
            </h2>

            <div class="mb-4 bg-slate-50 p-3.5 rounded-xl border border-slate-100 text-xs text-slate-600">
                <span class="font-bold text-slate-700">Unit Terdeteksi:</span> {{ $bookingAktif->kos->nama_kos }} — Kamar No. {{ $bookingAktif->kamar->nomor_kamar }}
            </div>

            <form method="POST" action="{{ route('penyewa.kendala.store') }}">
                @csrf
                <input type="hidden" name="kos_id" value="{{ $bookingAktif->kos_id }}">
                <input type="hidden" name="kamar_id" value="{{ $bookingAktif->kamar_id }}">

                <div class="mb-4">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kendala Utama / Subjek <span class="text-rose-500">*</span></label>
                    <input type="text" name="judul_kendala" placeholder="Contoh: Lampu Kamar Mandi Mati, Kran Air Bocor"
                           class="w-full px-4 py-2.5 border-2 border-slate-200 rounded-xl text-sm font-medium outline-none focus:border-[#1D4ED8] transition-all" required>
                </div>

                <div class="mb-5">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Detail Kendala <span class="text-rose-500">*</span></label>
                    <textarea name="deskripsi_kendala" rows="4" placeholder="Jelaskan secara rinci kronologi atau detail kendala agar owner bisa segera menyiapkan perbaikan..."
                              class="w-full px-4 py-2.5 border-2 border-slate-200 rounded-xl text-sm font-medium outline-none resize-none focus:border-[#1D4ED8] transition-all" required></textarea>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-rose-500 hover:bg-rose-600 text-white font-bold text-sm shadow-sm transition-all flex items-center justify-center gap-2">
                    <i class="bi bi-send-fill"></i> Kirim Laporan ke Owner
                </button>
            </form>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm h-fit">
            <h2 class="text-md font-bold text-slate-800 mb-4"><i class="bi bi-clock-history"></i> Status Riwayat</h2>

            @if($riwayatKendala->isEmpty())
                <div class="text-center py-6 text-slate-400 text-xs">
                    <i class="bi bi-chat-left-heart text-2xl mb-1.5 block"></i> Belum ada riwayat kendala.
                </div>
            @else
                <div class="space-y-3 max-h-96 overflow-y-auto pr-1">
                    @foreach($riwayatKendala as $k)
                    <div class="p-3 border border-slate-100 rounded-xl bg-slate-50/50">
                        <div class="flex justify-between items-start gap-2">
                            <span class="font-bold text-slate-700 text-xs truncate block max-w-[120px]">{{ $k->judul_kendala }}</span>

                            @if($k->status == 'pending')
                                <span class="px-2 py-0.5 text-[10px] font-bold rounded-md bg-amber-50 text-amber-600 border border-amber-200/60">Pending</span>
                            @elseif($k->status == 'diproses')
                                <span class="px-2 py-0.5 text-[10px] font-bold rounded-md bg-blue-50 text-blue-600 border border-blue-200/60">Diproses</span>
                            @else
                                <span class="px-2 py-0.5 text-[10px] font-bold rounded-md bg-emerald-50 text-emerald-600 border border-emerald-200/60">Selesai</span>
                            @endif
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1 line-clamp-2 leading-relaxed">{{ $k->deskripsi_kendala }}</p>
                        <span class="text-[9px] text-slate-400 mt-2 block">{{ $k->created_at->diffForHumans() }}</span>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
