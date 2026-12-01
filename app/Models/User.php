<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relación 1:1 — un usuario tiene un perfil
    public function perfil()
    {
        return $this->hasOne(Perfil::class);
    }

    // Relación 1:N — un usuario tiene muchos pedidos
    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
