<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    protected $table      = 'fasilitas';
    protected $primaryKey = 'id';

    protected $fillable = ['nama', 'icon', 'is_custom', 'created_by'];

    protected $casts = ['is_custom' => 'boolean'];

    public function scopeDefault($query)
    {
        return $query->where('is_custom', 0);
    }

    public function scopeUntukOwner($query, int $userId)
    {
        return $query->where(function ($q) use ($userId) {
            $q->where('is_custom', 0)
              ->orWhere(function ($q2) use ($userId) {
                  $q2->where('is_custom', 1)->where('created_by', $userId);
              });
        });
    }

    public function kamar()
    {
        return $this->belongsToMany(Kamar::class, 'kamar_fasilitas', 'fasilitas_id', 'kamar_id');
    }
}
