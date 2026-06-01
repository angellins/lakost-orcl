<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kendala extends Model
{
    protected $table = 'kendala';
    protected $fillable = ['kos_id', 'kamar_id', 'user_id', 'judul_kendala', 'deskripsi_kendala', 'status'];

    public function kos() { return $this->belongsTo(Kos::class, 'kos_id'); }
    public function kamar() { return $this->belongsTo(Kamar::class, 'kamar_id'); }
    public function penyewa() { return $this->belongsTo(User::class, 'user_id'); }
}
