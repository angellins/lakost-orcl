<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table      = 'kategori';
    protected $primaryKey = 'id';
    protected $fillable   = ['nama', 'deskripsi'];

    public function kos()
    {
        return $this->hasMany(Kos::class, 'kategori_id');
    }
}
