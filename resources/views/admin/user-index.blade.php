@extends('layouts.app')
@section('title', 'Kelola Pengguna — Lakost')
@section('content')

<div class="container pb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="font-sora fw-bold text-primary-900 mb-1"><i class="bi bi-people me-2"></i>Kelola Pengguna</h2>
            <p class="text-muted small mb-0">Daftar seluruh akun yang terdaftar di platform Lakost (Owner & Penyewa).</p>
        </div>
        <div class="badge bg-primary px-3 py-2 rounded-pill">
            Total: {{ $users->count() }} Pengguna
        </div>
    </div>

    {{-- Tabel User --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-sm">
                <thead class="bg-light border-bottom">
                    <tr>
                        <th class="px-4 py-3 text-secondary text-uppercase tracking-wide font-semibold small" style="width: 80px;">ID</th>
                        <th class="px-4 py-3 text-secondary text-uppercase tracking-wide font-semibold small">Nama Lengkap</th>
                        <th class="px-4 py-3 text-secondary text-uppercase tracking-wide font-semibold small">Email</th>
                        <th class="px-4 py-3 text-secondary text-uppercase tracking-wide font-semibold small">Role / Hak Akses</th>
                        <th class="px-4 py-3 text-secondary text-uppercase tracking-wide font-semibold small">Tgl. Terdaftar</th>
                        <th class="px-4 py-3 text-secondary text-uppercase tracking-wide font-semibold small text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @if($users->isEmpty())
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-person-x display-6 d-block mb-2 text-secondary"></i>
                                Belum ada pengguna yang terdaftar.
                            </td>
                        </tr>
                    @else
                        @foreach($users as $user)
                        <tr>
                            {{-- ID User --}}
                            <td class="px-4 py-3 text-secondary font-mono small">#{{ $user->id }}</td>

                            {{-- Nama --}}
                            <td class="px-4 py-3">
                                <div class="fw-bold text-dark">{{ $user->name }}</div>
                            </td>

                            {{-- Email --}}
                            <td class="px-4 py-3 text-secondary">{{ $user->email }}</td>

                            {{-- Role Badge --}}
                            <td class="px-4 py-3">
                                @if($user->role === 'admin')
                                    <span class="badge bg-danger-subtle text-danger px-2.5 py-1.5 rounded-pill fw-bold small">
                                        <i class="bi bi-shield-lock me-1"></i>Admin
                                    </span>
                                @elseif($user->role === 'owner')
                                    <span class="badge bg-warning-subtle text-warning-emphasis px-2.5 py-1.5 rounded-pill fw-bold small">
                                        <i class="bi bi-house me-1"></i>Owner
                                    </span>
                                @else
                                    <span class="badge bg-success-subtle text-success px-2.5 py-1.5 rounded-pill fw-bold small">
                                        <i class="bi bi-person me-1"></i>Penyewa
                                    </span>
                                @endif
                            </td>

                            {{-- Tanggal Dibuat --}}
                            <td class="px-4 py-3 text-secondary small">
                                {{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}
                            </td>

                            {{-- Aksi --}}
                            <td class="px-4 py-3 text-end">
                                @if($user->role !== 'admin')
                                    <form action="{{ route('admin.user.toggle', $user->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-secondary rounded-3 px-2.5 py-1 small">
                                            <i class="bi bi-arrow-repeat me-1"></i>Toggle Status
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted small italic">Sistem Utama</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tombol Kembali --}}
    <div class="mt-4">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-light rounded-3 text-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
    </div>
</div>

@endsection
