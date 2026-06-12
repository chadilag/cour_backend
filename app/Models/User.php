<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'nom',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function recherches(): HasMany
    {
        return $this->hasMany(Recherche::class, 'utilisateur_id');
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class, 'utilisateur_id');
    }

    /* ── Helpers de rôle ── */
    public function isAvocat(): bool
    {
        return $this->role === 'avocat';
    }

    public function isGreffier(): bool
    {
        return $this->role === 'greffier';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
