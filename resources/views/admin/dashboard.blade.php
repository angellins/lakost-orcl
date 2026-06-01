@extends('layouts.app')
@section('title', 'Dashboard — Admin')
@section('page-title', 'Dashboard')
@section('content')

{{-- Greeting --}}
<div class="mb-7">
    <h1 class="text-2xl font-display font-bold text-slate-900 tracking-tight">
        Selamat datang, {{ Str::limit(Auth::user()->name, 20) }} 👋
    </h1>
    <p class="text-slate-500 text-sm mt-1">
        {{ now()->translatedFormat('l, d F Y') }} —
        Berikut ringkasan platform Lakost hari ini.
    </p>
</div>

{{-- ── Stat Cards ── --}}
<div class="grid grid-cols-2 xl:grid-cols-4 gap-4 mb-6">

    @php
        $statCards = [
            [
                'label'   => 'Total Kos',
                'value'   => $stats['total_kos'],
                'icon'    => 'bi-building',
                'color'   => 'from-slate-600 to-slate-500',
                'bg'      => 'bg-slate-100',
                'text'    => 'text-slate-600',
                'change'  => null,
            ],
            [
                'label'   => 'Owner Aktif',
                'value'   => $stats['total_owner'],
                'icon'    => 'bi-house-fill',
                'color'   => 'from-emerald-500 to-teal-500',
                'bg'      => 'bg-emerald-50',
                'text'    => 'text-emerald-600',
                'change'  => null,
            ],
            [
                'label'   => 'Penyewa',
                'value'   => $stats['total_penyewa'],
                'icon'    => 'bi-people-fill',
                'color'   => 'from-violet-500 to-indigo-500',
                'bg'      => 'bg-violet-50',
                'text'    => 'text-violet-600',
                'change'  => null,
            ],
            [
                'label'   => 'Booking Aktif',
                'value'   => $stats['total_booking_aktif'],
                'icon'    => 'bi-calendar-check-fill',
                'color'   => 'from-amber-500 to-orange-400',
                'bg'      => 'bg-amber-50',
                'text'    => 'text-amber-600',
                'change'  => null,
            ],
        ];
    @endphp

    @foreach($statCards as $s)
    <div class="stat-card">
        <div class="flex items-start justify-between mb-4">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br {{ $s['color'] }}
                        flex items-center justify-center shadow-sm flex-shrink-0">
                <i class="bi {{ $s['icon'] }} text-white text-base"></i>
            </div>
        </div>
        <div class="text-3xl font-display font-bold text-slate-900 leading-none mb-1">
            {{ number_format($s['value']) }}
        </div>
        <div class="text-slate-500 text-xs font-medium">{{ $s['label'] }}</div>
    </div>
    @endforeach
</div>

{{-- ── Action Required ── --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">

    {{-- Pembayaran --}}
    <div class="glass-card p-5 flex items-center gap-5">
        <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0"
             style="background: linear-gradient(135deg, rgba(59,130,246,0.15), rgba(99,102,241,0.1));
                    border: 1px solid rgba(59,130,246,0.2);">
            <i class="bi bi-shield-check text-blue-500 text-2xl"></i>
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-0.5">
                Menunggu Verifikasi
            </p>
            <p class="text-3xl font-display font-bold text-slate-900 leading-none">
                {{ $stats['payment_pending'] }}
            </p>
            <p class="text-xs text-slate-500 mt-1">pembayaran perlu dicek</p>
        </div>
        <a href="{{ route('admin.payment.index') }}"
           class="flex-shrink-0 flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-semibold
                  text-white transition-all"
           style="background: linear-gradient(135deg, #3B82F6, #6366F1);
                  box-shadow: 0 4px 12px rgba(99,102,241,0.3);">
            Proses <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    {{-- Penarikan --}}
    <div class="glass-card p-5 flex items-center gap-5">
        <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0"
             style="background: linear-gradient(135deg, rgba(245,158,11,0.15), rgba(234,88,12,0.1));
                    border: 1px solid rgba(245,158,11,0.2);">
            <i class="bi bi-cash-coin text-amber-500 text-2xl"></i>
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-0.5">
                Pengajuan Penarikan
            </p>
            <p class="text-3xl font-display font-bold text-slate-900 leading-none">
                {{ $stats['withdrawal_pending'] }}
            </p>
            <p class="text-xs text-slate-500 mt-1">menunggu persetujuan</p>
        </div>
        <a href="{{ route('admin.withdrawal.index') }}"
           class="flex-shrink-0 flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-semibold
                  text-white transition-all"
           style="background: linear-gradient(135deg, #F59E0B, #EA580C);
                  box-shadow: 0 4px 12px rgba(245,158,11,0.3);">
            Proses <i class="bi bi-arrow-right"></i>
        </a>
    </div>
</div>

{{-- ── Keuangan + Transaksi Terbaru ── --}}
<div class="grid grid-cols-1 lg:grid-cols-5 gap-5">

    {{-- Ringkasan Keuangan --}}
    <div class="lg:col-span-2 glass-card p-5">
        <h2 class="font-display font-bold text-slate-800 mb-5">Ringkasan Keuangan</h2>

        <div class="space-y-4">
            <div>
                <div class="flex justify-between text-sm mb-1.5">
                    <span class="text-slate-500">Total Terverifikasi</span>
                    <span class="font-semibold text-emerald-600">
                        Rp {{ number_format($stats['total_transaksi'], 0, ',', '.') }}
                    </span>
                </div>
                <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full rounded-full bg-gradient-to-r from-emerald-400 to-teal-400"
                         style="width: 75%"></div>
                </div>
            </div>
            <div>
                <div class="flex justify-between text-sm mb-1.5">
                    <span class="text-slate-500">Total Ditarik</span>
                    <span class="font-semibold text-red-500">
                        Rp {{ number_format($stats['total_withdrawal'], 0, ',', '.') }}
                    </span>
                </div>
                <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full rounded-full bg-gradient-to-r from-red-400 to-rose-400"
                         style="width: 40%"></div>
                </div>
            </div>
        </div>

        <div class="mt-5 pt-4 border-t border-slate-100">
            <div class="flex justify-between items-center">
                <span class="text-sm text-slate-600 font-medium">Saldo di Platform</span>
                <span class="font-display font-bold text-lg text-slate-900">
                    Rp {{ number_format($stats['total_transaksi'] - $stats['total_withdrawal'], 0, ',', '.') }}
                </span>
            </div>
        </div>

        {{-- Quick Links --}}
        <div class="mt-5 grid grid-cols-3 gap-2">
            @foreach([
                ['route'=>'admin.kategori.index',  'icon'=>'bi-tags',         'label'=>'Kategori'],
                ['route'=>'admin.fasilitas.index', 'icon'=>'bi-stars',        'label'=>'Fasilitas'],
                ['route'=>'admin.booking.index',   'icon'=>'bi-calendar3',    'label'=>'Booking'],
            ] as $ql)
            <a href="{{ route($ql['route']) }}"
               class="flex flex-col items-center gap-1.5 p-3 rounded-xl bg-slate-50
                      hover:bg-emerald-50 hover:text-emerald-700 text-slate-500
                      border border-slate-100 hover:border-emerald-200
                      transition-all text-center group">
                <i class="bi {{ $ql['icon'] }} text-base group-hover:text-emerald-600 transition-colors"></i>
                <span class="text-[11px] font-medium leading-tight">{{ $ql['label'] }}</span>
            </a>
            @endforeach
        </div>
    </div>

    {{-- Pembayaran Terbaru --}}
    <div class="lg:col-span-3 glass-card p-5">
        <div class="flex items-center justify-between mb-5">
            <h2 class="font-display font-bold text-slate-800">Pembayaran Terbaru</h2>
            <a href="{{ route('admin.payment.index') }}"
               class="text-xs font-semibold text-emerald-600 hover:text-emerald-700
                      flex items-center gap-1 transition-colors">
                Lihat semua <i class="bi bi-arrow-right text-xs"></i>
            </a>
        </div>

        @if($paymentTerbaru->isEmpty())
        <div class="flex flex-col items-center justify-center py-10 text-slate-400">
            <i class="bi bi-inbox text-4xl mb-2"></i>
            <p class="text-sm">Belum ada pembayaran</p>
        </div>
        @else
        <div class="space-y-2">
            @foreach($paymentTerbaru as $pay)
            @php
                $pColors = [
                    'PENDING'  => ['bg-slate-100',  'text-slate-500'],
                    'UPLOADED' => ['bg-blue-100',   'text-blue-700'],
                    'VERIFIED' => ['bg-emerald-100','text-emerald-700'],
                    'REJECTED' => ['bg-red-100',    'text-red-600'],
                ][$pay->status] ?? ['bg-slate-100','text-slate-500'];
            @endphp
            <a href="{{ route('admin.payment.detail', $pay->id) }}"
               class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50
                      border border-transparent hover:border-slate-200
                      transition-all group cursor-pointer">
                <div class="w-9 h-9 rounded-xl bg-slate-100 flex items-center justify-center
                            flex-shrink-0 group-hover:bg-slate-200 transition-colors">
                    <i class="bi bi-person text-slate-500 text-sm"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-slate-800 truncate">
                        {{ $pay->penyewa->name ?? '-' }}
                    </p>
                    <p class="text-xs text-slate-400 truncate">
                        {{ $pay->booking->kos->nama_kos ?? '-' }}
                    </p>
                </div>
                <div class="text-right flex-shrink-0">
                    <p class="text-sm font-bold text-slate-800">{{ $pay->jumlah_format }}</p>
                    <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded-md
                                 {{ $pColors[0] }} {{ $pColors[1] }}">
                        {{ $pay->status_label }}
                    </span>
                </div>
            </a>
            @endforeach
        </div>
        @endif
    </div>
</div>
@endsection
