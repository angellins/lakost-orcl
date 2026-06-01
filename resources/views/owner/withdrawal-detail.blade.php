@extends('layouts.app')
@section('title', 'Detail Penarikan #' . $withdrawal->id)
@section('page-title', 'Detail Penarikan')
@section('content')

<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('owner.withdrawal.index') }}"
       class="w-9 h-9 flex items-center justify-center rounded-xl bg-white border border-slate-200
              text-slate-500 hover:text-primary-700 hover:border-primary-300 transition-all">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1 class="text-2xl font-sora font-bold text-primary-900">Penarikan #{{ $withdrawal->id }}</h1>
    </div>
</div>

<div class="max-w-xl">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 lg:p-8">

        @php
            $statusConfig = [
                'PENDING'  => ['bg-amber-100',  'text-amber-700',  'bi-hourglass-split',    'Menunggu Persetujuan'],
                'APPROVED' => ['bg-emerald-100','text-emerald-700','bi-check-circle-fill',  'Disetujui'],
                'REJECTED' => ['bg-red-100',    'text-red-700',    'bi-x-circle-fill',      'Ditolak'],
            ][$withdrawal->status] ?? ['bg-slate-100','text-slate-600','bi-question-circle','Unknown'];
        @endphp

        {{-- Status Banner --}}
        <div class="flex flex-col items-center text-center p-5 rounded-xl
                    {{ $statusConfig[0] }} mb-6">
            <i class="bi {{ $statusConfig[2] }} text-4xl {{ $statusConfig[1] }} mb-2"></i>
            <p class="font-sora font-bold {{ $statusConfig[1] }}">{{ $statusConfig[3] }}</p>
        </div>

        <div class="space-y-3 text-sm">
            @foreach([
                ['Jumlah',        $withdrawal->jumlah_format],
                ['Bank',          $withdrawal->nama_bank],
                ['Nama Rekening', $withdrawal->nama_rekening],
                ['No. Rekening',  $withdrawal->nomor_rekening],
                ['Diajukan',      $withdrawal->created_at->format('d M Y, H:i')],
            ] as [$k, $v])
            <div class="flex justify-between py-2 border-b border-slate-100 last:border-0">
                <span class="text-slate-500">{{ $k }}</span>
                <span class="font-medium text-slate-800">{{ $v }}</span>
            </div>
            @endforeach

            @if($withdrawal->catatan_owner)
            <div class="flex justify-between py-2 border-b border-slate-100">
                <span class="text-slate-500">Catatan Saya</span>
                <span class="text-slate-700">{{ $withdrawal->catatan_owner }}</span>
            </div>
            @endif

            @if($withdrawal->processed_at)
            <div class="flex justify-between py-2 border-b border-slate-100">
                <span class="text-slate-500">Diproses</span>
                <span class="text-slate-700">
                    {{ \Carbon\Carbon::parse($withdrawal->processed_at)->format('d M Y, H:i') }}
                </span>
            </div>
            @endif

            @if($withdrawal->catatan_admin)
            <div class="flex justify-between py-2 border-b border-slate-100">
                <span class="text-slate-500">Catatan Admin</span>
                <span class="{{ $withdrawal->status === 'REJECTED' ? 'text-red-600' : 'text-slate-700' }} font-medium">
                    {{ $withdrawal->catatan_admin }}
                </span>
            </div>
            @endif
        </div>

        @if($withdrawal->bukti_transfer_admin)
        <div class="mt-5 pt-4 border-t border-slate-100">
            <a href="{{ $withdrawal->bukti_transfer_admin_url }}" target="_blank"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border-2
                      border-primary-200 text-primary-700 hover:bg-primary-50 font-semibold text-sm
                      transition-all">
                <i class="bi bi-image"></i>Lihat Bukti Transfer dari Admin
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
