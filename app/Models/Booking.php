<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table      = 'bookings';
    protected $primaryKey = 'id';

    protected $fillable = [
        'penyewa_id',
        'kamar_id',
        'kos_id',
        'owner_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'durasi_bulan',
        'harga_per_bulan',
        'total_harga',
        'status',
        'pesan_penyewa',
        'catatan_admin',
        'verified_at',
        'verified_by',
        'refund_processed_at',
        'refund_bukti',
        'refund_catatan',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
        'harga_per_bulan' => 'decimal:2',
        'total_harga'     => 'decimal:2',
        'verified_at'     => 'datetime',
    ];

    // ── Status Constants ──────────────────────────────────────
    const STATUS_PENDING          = 'PENDING';
    const STATUS_WAITING_PAYMENT  = 'WAITING_PAYMENT';
    const STATUS_PAID             = 'PAID';
    const STATUS_VERIFIED         = 'VERIFIED';
    const STATUS_ACTIVE           = 'ACTIVE';
    const STATUS_COMPLETED        = 'COMPLETED';
    const STATUS_CANCELLED        = 'CANCELLED';
    const STATUS_REJECTED         = 'REJECTED';

    // ── Scopes ────────────────────────────────────────────────
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeMenungguVerifikasi($query)
    {
        return $query->where('status', self::STATUS_PAID);
    }

    public function scopeAktif($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeMilikPenyewa($query, int $penyewaId)
    {
        return $query->where('penyewa_id', $penyewaId);
    }

    public function scopeMilikOwner($query, int $ownerId)
    {
        return $query->where('owner_id', $ownerId);
    }

    // ── Accessors ─────────────────────────────────────────────
    public function getTotalHargaFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }

    public function getHargaPerBulanFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->harga_per_bulan, 0, ',', '.');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING         => 'Menunggu Pembayaran',
            self::STATUS_WAITING_PAYMENT => 'Menunggu Konfirmasi',
            self::STATUS_PAID            => 'Bukti Dikirim',
            self::STATUS_VERIFIED        => 'Terverifikasi',
            self::STATUS_ACTIVE          => 'Aktif',
            self::STATUS_COMPLETED       => 'Selesai',
            self::STATUS_CANCELLED       => 'Dibatalkan',
            self::STATUS_REJECTED        => 'Ditolak',
            default                      => $this->status,
        };
    }

    public function getStatusBadgeColorAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING         => 'warning',
            self::STATUS_WAITING_PAYMENT => 'info',
            self::STATUS_PAID            => 'primary',
            self::STATUS_VERIFIED        => 'success',
            self::STATUS_ACTIVE          => 'success',
            self::STATUS_COMPLETED       => 'secondary',
            self::STATUS_CANCELLED       => 'danger',
            self::STATUS_REJECTED        => 'danger',
            default                      => 'secondary',
        };
    }

    // ── Relationships ─────────────────────────────────────────

    public function penyewa()
    {
        return $this->belongsTo(User::class, 'penyewa_id');
    }

    public function kamar()
    {
        return $this->belongsTo(Kamar::class, 'kamar_id');
    }

    public function kos()
    {
        return $this->belongsTo(Kos::class, 'kos_id');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function payment()
    {
        // Satu booking punya satu data pembayaran
        return $this->hasOne(Payment::class, 'booking_id');
    }

    public function walletTransactions()
    {
        // Satu booking bisa menghasilkan mutasi wallet
        return $this->hasMany(WalletTransaction::class, 'booking_id');
    }
}
