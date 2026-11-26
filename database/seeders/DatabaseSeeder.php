<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Pedido;
use App\Models\Perfil;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin ─────────────────────────────────────────────────
        $admin = User::firstOrCreate(['email' => 'admin@suspiroshop.com'], [
            'name'     => 'Administrador',
            'password' => Hash::make('admin1234'),
            'role'     => 'admin',
        ]);

        // Perfil 1:1 del admin
        Perfil::firstOrCreate(['user_id' => $admin->id], [
            'telefono'  => '+52 55 0000 0001',
            'direccion' => 'Av. Principal 100',
            'ciudad'    => 'Monterrey, NL',
        ]);

        // ── Usuario de prueba ─────────────────────────────────────
        $usuario = User::firstOrCreate(['email' => 'usuario@suspiroshop.com'], [
            'name'     => 'María López',
            'password' => Hash::make('usuario1234'),
            'role'     => 'usuario',
        ]);

        // Perfil 1:1 del usuario
        Perfil::firstOrCreate(['user_id' => $usuario->id], [
            'telefono'  => '+52 55 1234 5678',
            'direccion' => 'Calle Roble 45',
            'ciudad'    => 'Guadalajara, JAL',
        ]);

        // ── Categorías ────────────────────────────────────────────
        $cats = [
            ['nombre' => 'Electrónicos',  'descripcion' => 'Dispositivos y gadgets tecnológicos', 'color' => '#3b82f6'],
            ['nombre' => 'Ropa',          'descripcion' => 'Prendas de vestir para toda ocasión', 'color' => '#ec4899'],
            ['nombre' => 'Accesorios',    'descripcion' => 'Complementos y artículos de moda',    'color' => '#f59e0b'],
            ['nombre' => 'Hogar',         'descripcion' => 'Artículos para el hogar y decoración', 'color' => '#10b981'],
            ['nombre' => 'Deportes',      'descripcion' => 'Equipamiento y ropa deportiva',        'color' => '#8b5cf6'],
        ];

        $categorias = [];
        foreach ($cats as $c) {
            $categorias[] = Categoria::firstOrCreate(['nombre' => $c['nombre']], array_merge($c, ['activa' => true]));
        }

        // ── Productos (relación N:1 con categorías) ────────────────
        $productosData = [
            ['nombre' => 'Auriculares Bluetooth Pro', 'descripcion' => 'Cancelación de ruido activa, 30h batería', 'precio' => 1299.00, 'stock' => 25, 'categoria_id' => $categorias[0]->id],
            ['nombre' => 'Smartphone 5G Ultra',       'descripcion' => 'Pantalla AMOLED 6.7", 256GB, 108MP',       'precio' => 8999.00, 'stock' => 10, 'categoria_id' => $categorias[0]->id],
            ['nombre' => 'Camiseta Oversize',         'descripcion' => 'Algodón 100%, corte holgado unisex',        'precio' => 299.00,  'stock' => 50, 'categoria_id' => $categorias[1]->id],
            ['nombre' => 'Hoodie Premium',            'descripcion' => 'Sudadera con capucha, fleece suave',        'precio' => 549.00,  'stock' => 30, 'categoria_id' => $categorias[1]->id],
            ['nombre' => 'Bolsa de Piel Genuina',     'descripcion' => 'Piel italiana, compartimentos múltiples',  'precio' => 1799.00, 'stock' => 8,  'categoria_id' => $categorias[2]->id],
            ['nombre' => 'Reloj Minimalista',         'descripcion' => 'Acero inoxidable, correa intercambiable',  'precio' => 2499.00, 'stock' => 15, 'categoria_id' => $categorias[2]->id],
            ['nombre' => 'Lámpara LED Escritorio',    'descripcion' => 'Luz regulable, carga USB, brazo flexible', 'precio' => 399.00,  'stock' => 40, 'categoria_id' => $categorias[3]->id],
            ['nombre' => 'Mochila Trail 30L',         'descripcion' => 'Impermeable, soporte lumbar, cinta reflectante', 'precio' => 899.00, 'stock' => 20, 'categoria_id' => $categorias[4]->id],
        ];

        $productos = [];
        foreach ($productosData as $p) {
            $cat = Categoria::find($p['categoria_id']);
            $p['categoria'] = $cat?->nombre ?? '';
            $p['activo'] = true;
            $productos[] = Producto::firstOrCreate(['nombre' => $p['nombre']], $p);
        }

        // ── Pedido (relación N:N con productos vía pedido_producto) ──
        if (Pedido::count() === 0) {
            $pedido = Pedido::create([
                'user_id'        => $usuario->id,
                'total'          => 0,
                'estado'         => 'entregado',
                'direccion_envio' => 'Calle Roble 45, Guadalajara',
            ]);

            $pedido->productos()->attach([
                $productos[0]->id => ['cantidad' => 1, 'precio_unitario' => $productos[0]->precio],
                $productos[2]->id => ['cantidad' => 2, 'precio_unitario' => $productos[2]->precio],
            ]);

            $pedido->calcularTotal();

            // Segundo pedido pendiente
            $pedido2 = Pedido::create([
                'user_id' => $usuario->id,
                'total'   => 0,
                'estado'  => 'pendiente',
            ]);

            $pedido2->productos()->attach([
                $productos[5]->id => ['cantidad' => 1, 'precio_unitario' => $productos[5]->precio],
            ]);

            $pedido2->calcularTotal();
        }
    }
}
