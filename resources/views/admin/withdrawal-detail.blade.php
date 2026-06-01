@extends('layouts.app')
@section('title', 'Proses Penarikan #' . $withdrawal->id)
@section('page-title', 'Proses Penarikan Dana')
@section('content')

<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('admin.withdrawal.index') }}"
       class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200
              text-slate-500 hover:text-primary-700 hover:border-primary-300 transition-all">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1 class="text-2xl font-sora font-bold text-primary-900">Penarikan #{{ $withdrawal->id }}</h1>
        <p class="text-slate-500 text-sm mt-0.5">{{ $withdrawal->owner->name ?? '-' }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-5 gap-5">

    {{-- Detail --}}
    <div class="lg:col-span-3">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
            <h2 class="font-sora font-bold text-primary-900 mb-4">Detail Pengajuan</h2>
            <div class="grid grid-cols-2 gap-y-3 text-sm">
                @foreach([
                    ['Owner',          $withdrawal->owner->name ?? '-'],
                    ['Email',          $withdrawal->owner->email ?? '-'],
                    ['Jumlah',         $withdrawal->jumlah_format],
                    ['Bank Tujuan',    $withdrawal->nama_bank],
                    ['Nama Rekening',  $withdrawal->nama_rekening],
                    ['No. Rekening',   $withdrawal->nomor_rekening],
                    ['Diajukan',       $withdrawal->created_at->format('d M Y, H:i')],
                ] as [$k, $v])
                <div class="text-slate-500">{{ $k }}</div>
                <div class="font-medium text-slate-800 {{ $k === 'Jumlah' ? 'text-primary-700 font-bold text-base' : '' }}">
                    {{ $v }}
                </div>
                @endforeach

                @if($withdrawal->catatan_owner)
                <div class="text-slate-500">Catatan Owner</div>
                <div class="text-slate-700 italic">"{{ $withdrawal->catatan_owner }}"</div>
                @endif
            </div>

            @if($withdrawal->wallet)
            <div class="mt-5 p-4 rounded-xl bg-primary-50 border border-primary-100">
                <p class="text-xs text-slate-500 mb-1">Saldo wallet owner saat ini</p>
                <p class="font-bold text-primary-700 text-lg">{{ $withdrawal->wallet->saldo_format }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Aksi --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 sticky top-20">

            @if($withdrawal->status === 'PENDING')

            <h3 class="font-sora font-bold text-primary-900 mb-1">Tindakan Admin</h3>
            <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-700 text-xs mb-4">
                <i class="bi bi-info-circle mr-1.5"></i>
                Transfer <strong>{{ $withdrawal->jumlah_format }}</strong> ke rekening
                <strong>{{ $withdrawal->nama_bank }}</strong> a/n
                <strong>{{ $withdrawal->nama_rekening }}</strong>
                no. <strong class="font-mono">{{ $withdrawal->nomor_rekening }}</strong>,
                lalu upload bukti di bawah.
            </div>

            {{-- Approve --}}
            <form method="POST"
                  action="{{ route('admin.withdrawal.approve', $withdrawal->id) }}"
                  enctype="multipart/form-data" class="mb-3">
                @csrf
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-slate-600 mb-1">
                        Bukti Transfer ke Owner <span class="text-red-500">*</span>
                    </label>
                    <label class="flex flex-col items-center justify-center w-full h-28 border-2
                                  border-dashed border-slate-300 rounded-xl cursor-pointer
                                  hover:border-emerald-400 hover:bg-emerald-50 transition-all"
                           id="approveUploadLabel">
                        <div id="approvePlaceholder" class="flex flex-col items-center">
                            <i class="bi bi-cloud-upload text-2xl text-slate-400 mb-1"></i>
                            <p class="text-xs text-slate-500">Upload bukti transfer</p>
                        </div>
                        <img id="approvePreview" src=""
                             class="hidden max-h-24 rounded-lg object-contain">
                        <input type="file" name="bukti_transfer_admin" id="approveInput"
                               class="hidden" accept="image/*" required>
                    </label>
                </div>
                <div class="mb-3">
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan (opsional)</label>
                    <textarea name="catatan_admin" rows="2"
                              class="w-full px-3 py-2 rounded-xl border-2 border-slate-200
                                     focus:border-emerald-400 outline-none text-xs resize-none"
                              placeholder="Catatan untuk owner..."></textarea>
                </div>
                <button type="submit"
                        class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700
                               text-white font-semibold text-sm transition-all"
                        onclick="return confirm('Setujui? Pastikan sudah transfer ke rekening owner.')">
                    <i class="bi bi-check-circle-fill mr-1.5"></i>Setujui — Sudah Transfer
                </button>
            </form>

            <div class="border-t border-slate-100 pt-3">
                <form method="POST" action="{{ route('admin.withdrawal.reject', $withdrawal->id) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="block text-xs font-semibold text-slate-600 mb-1">
                            Alasan Penolakan <span class="text-red-500">*</span>
                        </label>
                        <textarea name="catatan_admin" rows="2"
                                  class="w-full px-3 py-2 rounded-xl border-2 border-slate-200
                                         focus:border-red-400 outline-none text-xs resize-none"
                                  placeholder="Jelaskan alasan penolakan..." required></textarea>
                    </div>
                    <button type="submit"
                            class="w-full py-3 rounded-xl bg-red-500 hover:bg-red-600
                                   text-white font-semibold text-sm transition-all"
                            onclick="return confirm('Tolak? Saldo owner akan dikembalikan.')">
                        <i class="bi bi-x-circle-fill mr-1.5"></i>Tolak Pengajuan
                    </button>
                </form>
            </div>

            @else
            <div class="text-center py-4">
                @php
                    $isApproved = $withdrawal->status === 'APPROVED';
                @endphp
                <div class="w-16 h-16 rounded-full mx-auto mb-3 flex items-center justify-center
                            {{ $isApproved ? 'bg-emerald-100' : 'bg-red-100' }}">
                    <i class="bi {{ $isApproved ? 'bi-check-circle-fill text-emerald-600' : 'bi-x-circle-fill text-red-500' }} text-3xl"></i>
                </div>
                <p class="font-semibold text-slate-800">{{ $withdrawal->status_label }}</p>
                @if($withdrawal->catatan_admin)
                <p class="text-slate-500 text-xs mt-1">{{ $withdrawal->catatan_admin }}</p>
                @endif
                @if($withdrawal->processed_at)
                <p class="text-slate-400 text-xs mt-1">
                    {{ \Carbon\Carbon::parse($withdrawal->processed_at)->format('d M Y, H:i') }}
                </p>
                @endif
                @if($withdrawal->bukti_transfer_admin)
                <a href="{{ $withdrawal->bukti_transfer_admin_url }}" target="_blank"
                   class="mt-3 inline-flex items-center gap-1.5 text-xs text-primary-600 hover:underline font-medium">
                    <i class="bi bi-image"></i>Lihat Bukti Transfer
                </a>
                @endif
            </div>
            @endif

        </div>
    </div>
</div>

@push('scripts')
<script>
    const input = document.getElementById('approveInput');
    if (input) {
        input.addEventListener('change', function () {
            if (!this.files[0]) return;
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById('approvePlaceholder').classList.add('hidden');
                const img = document.getElementById('approvePreview');
                img.src = e.target.result;
                img.classList.remove('hidden');
            };
            reader.readAsDataURL(this.files[0]);
        });
    }
</script>
@endpush
@endsection
