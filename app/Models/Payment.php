<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table      = 'payments';
    protected $primaryKey = 'id';

    protected $fillable = [
        'booking_id',
        'penyewa_id',
        'jumlah',
        'metode_pembayaran',
        'bank_pengirim',
        'nama_pengirim',
        'nomor_rekening_pengirim',
        'bukti_transfer',
        'tanggal_bayar',
        'status',
        'catatan_verifikasi',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'jumlah'       => 'decimal:2',
        'tanggal_bayar'=> 'datetime',
        'verified_at'  => 'datetime',
    ];

    // ── Status Constants ──────────────────────────────────────
    const STATUS_PENDING  = 'PENDING';
    const STATUS_UPLOADED = 'UPLOADED';
    const STATUS_VERIFIED = 'VERIFIED';
    const STATUS_REJECTED = 'REJECTED';

    // ── Scopes ────────────────────────────────────────────────
    public function scopeMenungguVerifikasi($query)
    {
        return $query->where('status', self::STATUS_UPLOADED);
    }

    // ── Accessors ─────────────────────────────────────────────
    public function getJumlahFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->jumlah, 0, ',', '.');
    }

    public function getBuktiTransferUrlAttribute(): ?string
    {
        return $this->bukti_transfer
            ? asset('storage/' . $this->bukti_transfer)
            : null;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING  => 'Belum Upload Bukti',
            self::STATUS_UPLOADED => 'Menunggu Verifikasi Admin',
            self::STATUS_VERIFIED => 'Pembayaran Diterima',
            self::STATUS_REJECTED => 'Pembayaran Ditolak',
            default               => $this->status,
        };
    }

    // ── Relationships ─────────────────────────────────────────

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function penyewa()
    {
        return $this->belongsTo(User::class, 'penyewa_id');
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
