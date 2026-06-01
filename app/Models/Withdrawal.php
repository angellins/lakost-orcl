<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    protected $table      = 'withdrawals';
    protected $primaryKey = 'id';

    protected $fillable = [
        'owner_id',
        'wallet_id',
        'jumlah',
        'nama_bank',
        'nama_rekening',
        'nomor_rekening',
        'catatan_owner',
        'status',
        'bukti_transfer_admin',
        'catatan_admin',
        'processed_by',
        'processed_at',
    ];

    protected $casts = [
        'jumlah'        => 'decimal:2',
        'processed_at'  => 'datetime',
    ];

    // ── Status Constants ──────────────────────────────────────
    const STATUS_PENDING  = 'PENDING';
    const STATUS_APPROVED = 'APPROVED';
    const STATUS_REJECTED = 'REJECTED';

    // ── Scopes ────────────────────────────────────────────────
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeMilikOwner($query, int $ownerId)
    {
        return $query->where('owner_id', $ownerId);
    }

    // ── Accessors ─────────────────────────────────────────────
    public function getJumlahFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->jumlah, 0, ',', '.');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING  => 'Menunggu Persetujuan',
            self::STATUS_APPROVED => 'Disetujui',
            self::STATUS_REJECTED => 'Ditolak',
            default               => $this->status,
        };
    }

    public function getBuktiTransferAdminUrlAttribute(): ?string
    {
        return $this->bukti_transfer_admin
            ? asset('storage/' . $this->bukti_transfer_admin)
            : null;
    }

    // ── Relationships ─────────────────────────────────────────

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function wallet()
    {
        return $this->belongsTo(OwnerWallet::class, 'wallet_id');
    }

    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function walletTransaction()
    {
        // Penarikan yang sudah diproses punya 1 mutasi DEBIT di wallet
        return $this->hasOne(WalletTransaction::class, 'withdrawal_id');
    }
}
