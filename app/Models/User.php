<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table      = 'users';
    protected $primaryKey = 'id';

    protected $fillable = ['name', 'email', 'password', 'role'];
    protected $hidden   = ['password', 'remember_token'];
    protected $casts    = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    // ── Role Helpers ──────────────────────────────────────────
    public function isAdmin(): bool   { return $this->role === 'admin'; }
    public function isOwner(): bool   { return $this->role === 'owner'; }
    public function isPenyewa(): bool { return $this->role === 'penyewa'; }

    public function getDashboardRoute(): string
    {
        return match ($this->role) {
            'admin'   => 'admin.dashboard',
            'owner'   => 'owner.dashboard',
            'penyewa' => 'penyewa.dashboard',
            default   => 'login.role',
        };
    }

    // ── Relationships — Umum ──────────────────────────────────

    public function kos()
    {
        return $this->hasMany(Kos::class, 'user_id');
    }

    // ── Relationships — Sebagai Penyewa ───────────────────────

    /** Semua booking yang pernah dibuat penyewa ini */
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'penyewa_id');
    }

    /** Semua data pembayaran penyewa ini */
    public function payments()
    {
        return $this->hasMany(Payment::class, 'penyewa_id');
    }

    // ── Relationships — Sebagai Owner ─────────────────────────

    /** Semua booking yang masuk ke kos milik owner ini */
    public function bookingsAsOwner()
    {
        return $this->hasMany(Booking::class, 'owner_id');
    }

    /**
     * Wallet milik owner ini.
     * Wallet dibuat otomatis saat owner pertama kali menerima booking verified.
     */
    public function wallet()
    {
        return $this->hasOne(OwnerWallet::class, 'owner_id');
    }

    /** Semua pengajuan penarikan dana owner ini */
    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class, 'owner_id');
    }

    // ── Wallet Helper ─────────────────────────────────────────

    /**
     * Ambil atau buat wallet owner.
     * Dipakai di service layer saat admin verifikasi pembayaran.
     */
    public function getOrCreateWallet(): OwnerWallet
    {
        return $this->wallet ?? OwnerWallet::create([
            'owner_id'      => $this->id,
            'saldo'         => 0,
            'total_masuk'   => 0,
            'total_ditarik' => 0,
        ]);
    }
}
