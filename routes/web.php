<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\PenyewaController;

// ============================================================
// LANDING PAGE (sudah ada, hanya pointer)
// ============================================================
Route::get('/', function () {
    return view('landing'); // halaman landing page Anda yang sudah ada
})->name('landing');

// ============================================================
// AUTHENTICATION ROUTES
// ============================================================

// Step 1: Pilih Role
Route::get('/login', [AuthController::class, 'showRoleSelection'])
    ->name('login.role');

// Step 2: Form Login berdasarkan role
Route::get('/login/{role}', [AuthController::class, 'showLoginForm'])
    ->name('login.form')
    ->where('role', 'admin|owner|penyewa');

// Step 3: Proses Login
Route::post('/login', [AuthController::class, 'login'])
    ->name('login');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Register (opsional)
Route::get('/register/{role?}', [AuthController::class, 'showRegisterForm'])
    ->name('register.form')
    ->where('role', 'owner|penyewa');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register');

// ============================================================
// OWNER ROUTES (hanya role = owner)
// ============================================================
Route::middleware(['auth', 'role:owner'])
    ->prefix('owner')
    ->name('owner.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [OwnerController::class, 'dashboard'])
            ->name('dashboard');

        // CRUD Kos
        Route::get('/kos/tambah',           [OwnerController::class, 'create'])->name('kos.create');
        Route::post('/kos',                  [OwnerController::class, 'store'])->name('kos.store');
        Route::get('/kos/{kos}',             [OwnerController::class, 'show'])->name('kos.show');
        Route::get('/kos/{kos}/edit',        [OwnerController::class, 'edit'])->name('kos.edit');
        Route::put('/kos/{kos}',             [OwnerController::class, 'update'])->name('kos.update');
        Route::delete('/kos/{kos}',          [OwnerController::class, 'destroy'])->name('kos.destroy');
    });

// ============================================================
// PENYEWA ROUTES (hanya role = penyewa)
// ============================================================
Route::middleware(['auth', 'role:penyewa'])
    ->prefix('penyewa')
    ->name('penyewa.')
    ->group(function () {

        // Dashboard / Katalog
        Route::get('/dashboard', [PenyewaController::class, 'dashboard'])
            ->name('dashboard');

        // Detail kos
        Route::get('/kos/{kos}', [PenyewaController::class, 'showKos'])
            ->name('kos.show');
    });

// ============================================================
// ADMIN ROUTES (hanya role = admin)
// ============================================================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // Tambahkan route admin lainnya di sini
    });
