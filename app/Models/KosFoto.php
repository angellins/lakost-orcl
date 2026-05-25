<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KosFoto extends Model
{
    protected $table      = 'kos_foto';
    protected $primaryKey = 'id';

    protected $fillable = ['kos_id', 'path', 'urutan'];

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->path);
    }

    public function kos()
    {
        return $this->belongsTo(Kos::class, 'kos_id');
    }
}
