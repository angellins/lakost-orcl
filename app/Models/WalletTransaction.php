<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WalletTransaction extends Model
{
    protected $table      = 'wallet_transactions';
    protected $primaryKey = 'id';

    protected $fillable = [
        'wallet_id',
        'owner_id',
        'booking_id',
        'withdrawal_id',
        'tipe',
        'jumlah',
        'saldo_sebelum',
        'saldo_sesudah',
        'keterangan',
    ];

    protected $casts = [
        'jumlah'        => 'decimal:2',
        'saldo_sebelum' => 'decimal:2',
        'saldo_sesudah' => 'decimal:2',
    ];

    // ── Tipe Constants ────────────────────────────────────────
    const TIPE_CREDIT = 'CREDIT'; // uang masuk
    const TIPE_DEBIT  = 'DEBIT';  // uang keluar

    // ── Scopes ────────────────────────────────────────────────
    public function scopeCredit($query)
    {
        return $query->where('tipe', self::TIPE_CREDIT);
    }

    public function scopeDebit($query)
    {
        return $query->where('tipe', self::TIPE_DEBIT);
    }

    // ── Accessors ─────────────────────────────────────────────
    public function getJumlahFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->jumlah, 0, ',', '.');
    }

    public function getSaldoSesudahFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->saldo_sesudah, 0, ',', '.');
    }

    public function getTipeLabelAttribute(): string
    {
        return $this->tipe === self::TIPE_CREDIT ? 'Masuk' : 'Keluar';
    }

    // ── Relationships ─────────────────────────────────────────

    public function wallet()
    {
        return $this->belongsTo(OwnerWallet::class, 'wallet_id');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function withdrawal()
    {
        return $this->belongsTo(Withdrawal::class, 'withdrawal_id');
    }
}
