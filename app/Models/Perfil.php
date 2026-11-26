<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perfil extends Model
{
    protected $table = 'perfiles';

    protected $fillable = [
        'user_id', 'telefono', 'direccion', 'ciudad', 'foto',
    ];

    // Relación 1:1 — el perfil pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
