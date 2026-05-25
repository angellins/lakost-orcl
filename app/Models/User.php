<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table      = 'users';
    protected $primaryKey = 'id';

    protected $fillable = ['name', 'email', 'password', 'role'];
    protected $hidden   = ['password', 'remember_token'];
    protected $casts    = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    public function isAdmin(): bool   { return $this->role === 'admin'; }
    public function isOwner(): bool   { return $this->role === 'owner'; }
    public function isPenyewa(): bool { return $this->role === 'penyewa'; }

    public function getDashboardRoute(): string
    {
        return match ($this->role) {
            'admin'   => 'admin.dashboard',
            'owner'   => 'owner.dashboard',
            'penyewa' => 'penyewa.dashboard',
            default   => 'login.role',
        };
    }

    public function kos()
    {
        return $this->hasMany(Kos::class, 'user_id');
    }
}
