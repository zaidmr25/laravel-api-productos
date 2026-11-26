<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = [
        'nombre', 'descripcion', 'precio', 'stock',
        'categoria', 'categoria_id', 'imagen', 'activo',
    ];

    protected $casts = [
        'precio'  => 'decimal:2',
        'stock'   => 'integer',
        'activo'  => 'boolean',
    ];

    // Relación N:1 — un producto pertenece a una categoría
    public function categoriaRelacion()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    // Relación N:N — un producto puede estar en muchos pedidos
    public function pedidos()
    {
        return $this->belongsToMany(Pedido::class, 'pedido_producto')
                    ->withPivot('cantidad', 'precio_unitario')
                    ->withTimestamps();
    }
}
