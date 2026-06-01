<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\PenyewaController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\WithdrawalController;
use App\Http\Controllers\KendalaController;

// ============================================================
// PUBLIC — Landing & Auth
// ============================================================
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

// ============================================================
// PENYEWA
// ============================================================
Route::middleware(['auth', 'role:penyewa'])
     ->prefix('penyewa')
     ->name('penyewa.')
     ->group(function () {

    // Dashboard & Katalog
    Route::get('/dashboard',         [PenyewaController::class, 'dashboard'])->name('dashboard');
    Route::get('/kos/{id}',          [PenyewaController::class, 'showKos'])->name('kos.show');
    Route::get('/kos/{id}/variasi',  [PenyewaController::class, 'variasiKamar'])->name('kos.variasi');

    // ── Booking ───────────────────────────────────────────────
    Route::get('/booking/{kamarId}',       [BookingController::class, 'form'])->name('booking.form');
    Route::post('/booking/{kamarId}',      [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/{id}/detail',     [BookingController::class, 'detail'])->name('booking.detail');
    Route::post('/booking/{id}/cancel',    [BookingController::class, 'cancel'])->name('booking.cancel');
    Route::get('/bookings',                [BookingController::class, 'index'])->name('booking.index');

    // ── Payment — Upload Bukti Transfer ───────────────────────
    Route::get('/payment/{bookingId}',     [PaymentController::class, 'form'])->name('payment.form');
    Route::post('/payment/{bookingId}',    [PaymentController::class, 'upload'])->name('payment.upload');
    Route::get('/payment/{bookingId}/status', [PaymentController::class, 'status'])->name('payment.status');

    // ── Lapor Kendala ─────────────────────────────────────────
    Route::get('/lapor-kendala',  [KendalaController::class, 'index'])->name('kendala.index');
    Route::post('/lapor-kendala', [KendalaController::class, 'store'])->name('kendala.store');
});

// ============================================================
// OWNER
// ============================================================
Route::middleware(['auth', 'role:owner'])
     ->prefix('owner')
     ->name('owner.')
     ->group(function () {

    // Dashboard & Kos
    Route::get('/dashboard',          [OwnerController::class, 'dashboard'])->name('dashboard');
    Route::get('/kos/tambah',         [OwnerController::class, 'kosCreate'])->name('kos.create');
    Route::post('/kos',               [OwnerController::class, 'kosStore'])->name('kos.store');
    Route::get('/kos/{id}/edit',      [OwnerController::class, 'kosEdit'])->name('kos.edit');
    Route::put('/kos/{id}',           [OwnerController::class, 'kosUpdate'])->name('kos.update');
    Route::delete('/kos/{id}',        [OwnerController::class, 'kosDestroy'])->name('kos.destroy');

    // Kamar
    Route::get('/kos/{kosId}/kamar',                [OwnerController::class, 'kamarIndex'])->name('kos.kamar.index');
    Route::get('/kos/{kosId}/kamar/tambah',         [OwnerController::class, 'kamarCreate'])->name('kos.kamar.create');
    Route::post('/kos/{kosId}/kamar',               [OwnerController::class, 'kamarStore'])->name('kos.kamar.store');
    Route::get('/kos/{kosId}/kamar/{kamarId}/edit', [OwnerController::class, 'kamarEdit'])->name('kos.kamar.edit');
    Route::put('/kos/{kosId}/kamar/{kamarId}',      [OwnerController::class, 'kamarUpdate'])->name('kos.kamar.update');
    Route::delete('/kos/{kosId}/kamar/{kamarId}',   [OwnerController::class, 'kamarDestroy'])->name('kos.kamar.destroy');

    // ── Booking masuk ke kos owner ────────────────────────────
    Route::get('/bookings',               [BookingController::class, 'indexOwner'])->name('booking.index');
    Route::get('/bookings/{id}',          [BookingController::class, 'detailOwner'])->name('booking.detail');

    Route::get('/booking-menunggu',          [OwnerController::class, 'bookingMenunggu'])->name('booking.menunggu');
    Route::post('/booking/{id}/konfirmasi',  [OwnerController::class, 'bookingKonfirmasi'])->name('booking.konfirmasi');
    Route::post('/booking/{id}/batalkan', [OwnerController::class, 'bookingBatalkan'])->name('booking.batalkan');

    // ── Wallet & Withdrawal ───────────────────────────────────
    Route::get('/wallet',                     [WalletController::class, 'index'])->name('wallet.index');
    Route::get('/wallet/mutasi',              [WalletController::class, 'mutasi'])->name('wallet.mutasi');

    Route::get('/withdrawal',                 [WithdrawalController::class, 'index'])->name('withdrawal.index');
    Route::get('/withdrawal/ajukan',          [WithdrawalController::class, 'form'])->name('withdrawal.form');
    Route::post('/withdrawal',                [WithdrawalController::class, 'store'])->name('withdrawal.store');
    Route::get('/withdrawal/{id}',            [WithdrawalController::class, 'detail'])->name('withdrawal.detail');
});

// ============================================================
// ADMIN
// ============================================================
Route::middleware(['auth', 'role:admin'])
     ->prefix('admin')
     ->name('admin.')
     ->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Kategori
    Route::get('/kategori',              [AdminController::class, 'kategoriIndex'])->name('kategori.index');
    Route::get('/kategori/tambah',       [AdminController::class, 'kategoriCreate'])->name('kategori.create');
    Route::post('/kategori',             [AdminController::class, 'kategoriStore'])->name('kategori.store');
    Route::get('/kategori/{id}/edit',    [AdminController::class, 'kategoriEdit'])->name('kategori.edit');
    Route::put('/kategori/{id}',         [AdminController::class, 'kategoriUpdate'])->name('kategori.update');
    Route::delete('/kategori/{id}',      [AdminController::class, 'kategoriDestroy'])->name('kategori.destroy');

    // Fasilitas
    Route::get('/fasilitas',             [AdminController::class, 'fasilitasIndex'])->name('fasilitas.index');
    Route::get('/fasilitas/tambah',      [AdminController::class, 'fasilitasCreate'])->name('fasilitas.create');
    Route::post('/fasilitas',            [AdminController::class, 'fasilitasStore'])->name('fasilitas.store');
    Route::get('/fasilitas/{id}/edit',   [AdminController::class, 'fasilitasEdit'])->name('fasilitas.edit');
    Route::put('/fasilitas/{id}',        [AdminController::class, 'fasilitasUpdate'])->name('fasilitas.update');
    Route::delete('/fasilitas/{id}',     [AdminController::class, 'fasilitasDestroy'])->name('fasilitas.destroy');

    // ── Manajemen Booking & Verifikasi Pembayaran ─────────────
    Route::get('/bookings',                   [BookingController::class, 'indexAdmin'])->name('booking.index');
    Route::get('/bookings/{id}',              [BookingController::class, 'detailAdmin'])->name('booking.detail');

    // VERIFIKASI PEMBAYARAN — endpoint paling kritis
    Route::get('/payments',                   [PaymentController::class, 'indexAdmin'])->name('payment.index');
    Route::get('/payments/{id}',              [PaymentController::class, 'detailAdmin'])->name('payment.detail');
    Route::post('/payments/{id}/verify',      [PaymentController::class, 'verify'])->name('payment.verify');
    Route::post('/payments/{id}/reject',      [PaymentController::class, 'reject'])->name('payment.reject');

    // ── Manajemen Withdrawal Owner ────────────────────────────
    Route::get('/withdrawals',                [WithdrawalController::class, 'indexAdmin'])->name('withdrawal.index');
    Route::get('/withdrawals/{id}',           [WithdrawalController::class, 'detailAdmin'])->name('withdrawal.detail');
    Route::post('/withdrawals/{id}/approve',  [WithdrawalController::class, 'approve'])->name('withdrawal.approve');
    Route::post('/withdrawals/{id}/reject',   [WithdrawalController::class, 'reject'])->name('withdrawal.reject');

    // Kelola User
    Route::get('/users',          [AdminController::class, 'userIndex'])->name('user.index');
    Route::patch('/users/{id}/toggle', [AdminController::class, 'userToggle'])->name('user.toggle');

    // Refund
    Route::get('/refund',             [AdminController::class, 'refundIndex'])->name('refund.index');
    Route::post('/refund/{id}/proses',[AdminController::class, 'refundProses'])->name('refund.proses');
});
