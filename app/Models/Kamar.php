<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $table      = 'kamar';
    protected $primaryKey = 'id';

    protected $fillable = [
        'kos_id',
        'nama_kamar',
        'harga_per_bulan',
        'stok',
        'status',
        'deskripsi',
    ];

    protected $casts = [
        'harga_per_bulan' => 'decimal:2',
        'stok'            => 'integer',
    ];

    // ── Accessor ──────────────────────────────────────────────

    public function getHargaFormatAttribute(): string
    {
        return 'Rp ' . number_format($this->harga_per_bulan, 0, ',', '.');
    }

    // ── Relationships ─────────────────────────────────────────

    public function kos()
    {
        return $this->belongsTo(Kos::class, 'kos_id');
    }

    public function fasilitas()
    {
        return $this->belongsToMany(
            Fasilitas::class,
            'kamar_fasilitas',
            'kamar_id',
            'fasilitas_id'
        );
    }
}
