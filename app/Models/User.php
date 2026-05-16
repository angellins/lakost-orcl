<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Nama tabel di Oracle (uppercase konvensional)
     */
    protected $table = 'users';

    /**
     * Primary key
     */
    protected $primaryKey = 'id';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // ============================================================
    // ROLE HELPERS
    // ============================================================

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    public function isPenyewa(): bool
    {
        return $this->role === 'penyewa';
    }

    public function getDashboardRoute(): string
    {
        return match($this->role) {
            'admin'   => 'admin.dashboard',
            'owner'   => 'owner.dashboard',
            'penyewa' => 'penyewa.dashboard',
            default   => 'login',
        };
    }

    // ============================================================
    // RELATIONSHIPS
    // ============================================================

    /**
     * Owner memiliki banyak Kos
     */
    public function kos()
    {
        return $this->hasMany(Kos::class, 'user_id');
    }
}
