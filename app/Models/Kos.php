<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kos extends Model
{
    protected $table      = 'kos';
    protected $primaryKey = 'id';

    protected $fillable = [
        'user_id',
        'kategori_id',
        'nama_kos',
        'alamat',
        'deskripsi',
        'latitude',  
        'longitude',
    ];

    // ── Scopes ────────────────────────────────────────────────

    public function scopeMilikOwner($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeTersedia($query)
    {
        return $query->whereHas('kamar', function ($q) {
            $q->where('status', 'tersedia');
        });
    }

    // ── Accessors ─────────────────────────────────────────────

    /**
     * Rentang harga dari kamar tersedia.
     * Jika min == max → tampilkan satu harga saja.
     * Jika tidak ada kamar → "Belum ada kamar"
     */
    public function getRentangHargaAttribute(): string
    {
        $min = $this->kamar()->where('status', 'tersedia')->min('harga_per_bulan');
        $max = $this->kamar()->where('status', 'tersedia')->max('harga_per_bulan');

        if (! $min) {
            return 'Belum ada kamar tersedia';
        }

        if ($min == $max) {
            return 'Rp ' . number_format($min, 0, ',', '.');
        }

        return 'Rp ' . number_format($min, 0, ',', '.') . ' - Rp ' . number_format($max, 0, ',', '.');
    }

    public function getFotoUtamaAttribute(): ?string
    {
        $foto = $this->fotos()->orderBy('urutan')->first();
        return $foto ? asset('storage/' . $foto->path) : null;
    }

    // ── Relationships ─────────────────────────────────────────

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function kamar()
    {
        return $this->hasMany(Kamar::class, 'kos_id');
    }

    public function fotos()
    {
        return $this->hasMany(KosFoto::class, 'kos_id')->orderBy('urutan');
    }
}
