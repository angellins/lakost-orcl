@extends('layouts.app')

@section('title', 'Admin Dashboard — Lakost')

@section('content')

<div style="background:linear-gradient(135deg,#1E3A8A 0%,#1D4ED8 60%,#0EA5E9 100%);color:#fff;padding:2rem 0;margin-bottom:2rem;">
    <div class="container">
        <h2><i class="bi bi-shield-check me-2"></i>Admin Dashboard</h2>
        <p class="mb-0 opacity-75">Panel Kontrol Administrator Lakost</p>
    </div>
</div>

<div class="container pb-5">
    <div class="card-lakost p-5 text-center fade-up">
        <i class="bi bi-shield-lock-fill" style="font-size:4rem;color:var(--primary);opacity:.4;"></i>
        <h4 class="mt-3" style="color:var(--primary-dark);">Admin Panel</h4>
        <p class="text-muted">Fitur admin panel akan dikembangkan lebih lanjut.</p>
    </div>
</div>

@endsection
