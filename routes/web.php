<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\PenyewaController;

// ── Landing & Auth ────────────────────────────────────────────
Route::get('/', fn () => view('landing'))->name('landing');

Route::get('/login', [AuthController::class, 'showRoleSelection'])->name('login.role');
Route::get('/login/{role}', [AuthController::class, 'showLoginForm'])
     ->name('login.form')
     ->where('role', 'admin|owner|penyewa');
Route::post('/login',  [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register/{role?}', [AuthController::class, 'showRegisterForm'])
     ->name('register.form')
     ->where('role', 'owner|penyewa');
Route::post('/register', [AuthController::class, 'register'])->name('register');

// ── ADMIN ─────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])
     ->prefix('admin')->name('admin.')
     ->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/kategori',              [AdminController::class, 'kategoriIndex'])->name('kategori.index');
    Route::get('/kategori/tambah',       [AdminController::class, 'kategoriCreate'])->name('kategori.create');
    Route::post('/kategori',             [AdminController::class, 'kategoriStore'])->name('kategori.store');
    Route::get('/kategori/{id}/edit',    [AdminController::class, 'kategoriEdit'])->name('kategori.edit');
    Route::put('/kategori/{id}',         [AdminController::class, 'kategoriUpdate'])->name('kategori.update');
    Route::delete('/kategori/{id}',      [AdminController::class, 'kategoriDestroy'])->name('kategori.destroy');

    Route::get('/fasilitas',             [AdminController::class, 'fasilitasIndex'])->name('fasilitas.index');
    Route::get('/fasilitas/tambah',      [AdminController::class, 'fasilitasCreate'])->name('fasilitas.create');
    Route::post('/fasilitas',            [AdminController::class, 'fasilitasStore'])->name('fasilitas.store');
    Route::get('/fasilitas/{id}/edit',   [AdminController::class, 'fasilitasEdit'])->name('fasilitas.edit');
    Route::put('/fasilitas/{id}',        [AdminController::class, 'fasilitasUpdate'])->name('fasilitas.update');
    Route::delete('/fasilitas/{id}',     [AdminController::class, 'fasilitasDestroy'])->name('fasilitas.destroy');
});

// ── OWNER ─────────────────────────────────────────────────────
Route::middleware(['auth', 'role:owner'])
     ->prefix('owner')->name('owner.')
     ->group(function () {

    Route::get('/dashboard', [OwnerController::class, 'dashboard'])->name('dashboard');

    Route::get('/kos/tambah',          [OwnerController::class, 'kosCreate'])->name('kos.create');
    Route::post('/kos',                [OwnerController::class, 'kosStore'])->name('kos.store');
    Route::get('/kos/{id}/edit',       [OwnerController::class, 'kosEdit'])->name('kos.edit');
    Route::put('/kos/{id}',            [OwnerController::class, 'kosUpdate'])->name('kos.update');
    Route::delete('/kos/{id}',         [OwnerController::class, 'kosDestroy'])->name('kos.destroy');

    Route::get('/kos/{kosId}/kamar',                 [OwnerController::class, 'kamarIndex'])->name('kos.kamar.index');
    Route::get('/kos/{kosId}/kamar/tambah',          [OwnerController::class, 'kamarCreate'])->name('kos.kamar.create');
    Route::post('/kos/{kosId}/kamar',                [OwnerController::class, 'kamarStore'])->name('kos.kamar.store');
    Route::get('/kos/{kosId}/kamar/{kamarId}/edit',  [OwnerController::class, 'kamarEdit'])->name('kos.kamar.edit');
    Route::put('/kos/{kosId}/kamar/{kamarId}',       [OwnerController::class, 'kamarUpdate'])->name('kos.kamar.update');
    Route::delete('/kos/{kosId}/kamar/{kamarId}',    [OwnerController::class, 'kamarDestroy'])->name('kos.kamar.destroy');
});

// ── PENYEWA ───────────────────────────────────────────────────
Route::middleware(['auth', 'role:penyewa'])
     ->prefix('penyewa')->name('penyewa.')
     ->group(function () {

    Route::get('/dashboard',             [PenyewaController::class, 'dashboard'])->name('dashboard');
    Route::get('/kos/{id}',              [PenyewaController::class, 'showKos'])->name('kos.show');
    Route::get('/kos/{id}/variasi',      [PenyewaController::class, 'variasiKamar'])->name('kos.variasi');
    Route::get('/booking/{kamarId}',     [PenyewaController::class, 'bookingForm'])->name('booking.form');
    Route::post('/booking/{kamarId}',    [PenyewaController::class, 'bookingStore'])->name('booking.store');
});
