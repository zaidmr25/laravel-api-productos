<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $fillable = [
        'user_id', 'total', 'estado', 'direccion_envio', 'notas',
    ];

    // Relación N:1 — un pedido pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación N:N — un pedido tiene muchos productos
    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'pedido_producto')
                    ->withPivot('cantidad', 'precio_unitario')
                    ->withTimestamps();
    }

    // Recalcular total automáticamente
    public function calcularTotal(): void
    {
        $total = $this->productos->sum(function ($p) {
            return $p->pivot->cantidad * $p->pivot->precio_unitario;
        });
        $this->update(['total' => $total]);
    }
}
