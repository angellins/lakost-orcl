<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kos extends Model
{
    use HasFactory;

    /**
     * Nama tabel
     */
    protected $table = 'kos';

    /**
     * Primary key
     */
    protected $primaryKey = 'id';

    /**
     * Mass assignable attributes
     */
    protected $fillable = [
        'user_id',
        'nama_kos',
        'alamat',
        'harga_per_bulan',
        'deskripsi',
        'status',
    ];

    /**
     * Cast attributes
     */
    protected $casts = [
        'harga_per_bulan' => 'decimal:2',
        'created_at'      => 'datetime',
        'updated_at'      => 'datetime',
    ];

    // ============================================================
    // SCOPE
    // ============================================================

    /**
     * Hanya tampilkan kos yang tersedia
     */
    public function scopeTersedia($query)
    {
        return $query->where('status', 'tersedia');
    }

    /**
     * Scope kos milik owner tertentu
     */
    public function scopeMilikOwner($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // ============================================================
    // ACCESSORS
    // ============================================================

    /**
     * Format harga dengan Rupiah
     */
    public function getHargaFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->harga_per_bulan, 0, ',', '.');
    }

    /**
     * Label status dengan warna
     */
    public function getStatusBadgeAttribute(): string
    {
        return $this->status === 'tersedia'
            ? '<span class="badge-tersedia">Tersedia</span>'
            : '<span class="badge-penuh">Penuh</span>';
    }

    // ============================================================
    // RELATIONSHIPS
    // ============================================================

    /**
     * Kos dimiliki oleh seorang User (Owner)
     */
    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
