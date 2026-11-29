<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CarritoController extends Controller
{
    public function index()
    {
        $carrito = session('carrito', []);
        $total = collect($carrito)->sum(fn ($item) => $item['precio'] * $item['cantidad']);
        $user = auth()->user()->load('perfil');

        return view('user.carrito', compact('carrito', 'total', 'user'));
    }

    public function agregar(Request $request, Producto $producto)
    {
        if (!$producto->activo || $producto->stock < 1) {
            return back()->with('error', 'Este producto no tiene stock disponible.');
        }

        $cantidad = max(1, (int) $request->input('cantidad', 1));
        $carrito = session('carrito', []);

        $actual = $carrito[$producto->id]['cantidad'] ?? 0;
        $nuevaCantidad = $actual + $cantidad;

        if ($nuevaCantidad > $producto->stock) {
            return back()->with('error', "Solo hay {$producto->stock} unidades disponibles de {$producto->nombre}.");
        }

        $carrito[$producto->id] = [
            'producto_id' => $producto->id,
            'nombre'      => $producto->nombre,
            'precio'      => (float) $producto->precio,
            'cantidad'    => $nuevaCantidad,
            'stock'       => $producto->stock,
        ];

        session(['carrito' => $carrito]);

        return back()->with('success', "{$producto->nombre} agregado al carrito.");
    }

    public function actualizar(Request $request, Producto $producto)
    {
        $carrito = session('carrito', []);

        if (!isset($carrito[$producto->id])) {
            return back();
        }

        $cantidad = (int) $request->input('cantidad', 1);

        if ($cantidad <= 0) {
            unset($carrito[$producto->id]);
            session(['carrito' => $carrito]);
            return back()->with('success', 'Producto eliminado del carrito.');
        }

        if ($cantidad > $producto->stock) {
            return back()->with('error', "Stock máximo disponible: {$producto->stock}.");
        }

        $carrito[$producto->id]['cantidad'] = $cantidad;
        $carrito[$producto->id]['stock'] = $producto->stock;
        session(['carrito' => $carrito]);

        return back()->with('success', 'Cantidad actualizada.');
    }

    public function eliminar(Producto $producto)
    {
        $carrito = session('carrito', []);
        unset($carrito[$producto->id]);
        session(['carrito' => $carrito]);

        return back()->with('success', 'Producto eliminado del carrito.');
    }

    public function pagar(Request $request)
    {
        $carrito = session('carrito', []);

        if (empty($carrito)) {
            return redirect()->route('user.productos')->with('error', 'Tu carrito está vacío.');
        }

        $rules = [
            'direccion_envio' => 'required|string|max:255',
            'metodo_pago'     => 'required|in:tarjeta,transferencia,efectivo',
            'notas'           => 'nullable|string|max:500',
        ];

        if ($request->metodo_pago === 'tarjeta') {
            $rules['tarjeta_titular'] = 'required|string|max:100';
            $rules['tarjeta_numero']  = 'required|string|min:13|max:19';
            $rules['tarjeta_exp']     = 'required|string|max:7';
            $rules['tarjeta_cvv']     = 'required|string|min:3|max:4';
        }

        $data = $request->validate($rules);

        try {
            $pedido = DB::transaction(function () use ($carrito, $data, $request) {
                $metodoTexto = match ($data['metodo_pago']) {
                    'tarjeta'       => 'Tarjeta terminación ' . substr(preg_replace('/\D/', '', $request->tarjeta_numero), -4),
                    'transferencia' => 'Transferencia bancaria',
                    'efectivo'      => 'Efectivo contra entrega',
                };

                $notasFinal = "Método de pago: {$metodoTexto}";
                if (!empty($data['notas'])) {
                    $notasFinal .= "\n" . $data['notas'];
                }

                $pedido = Pedido::create([
                    'user_id'         => auth()->id(),
                    'total'           => 0,
                    'estado'          => $data['metodo_pago'] === 'efectivo' ? 'pendiente' : 'procesando',
                    'direccion_envio' => $data['direccion_envio'],
                    'notas'           => $notasFinal,
                ]);

                foreach ($carrito as $item) {
                    $producto = Producto::lockForUpdate()->find($item['producto_id']);

                    if (!$producto || !$producto->activo) {
                        throw new \RuntimeException("El producto {$item['nombre']} ya no está disponible.");
                    }

                    if ($producto->stock < $item['cantidad']) {
                        throw new \RuntimeException("Stock insuficiente para {$producto->nombre} (disponibles: {$producto->stock}).");
                    }

                    $pedido->productos()->attach($producto->id, [
                        'cantidad'        => $item['cantidad'],
                        'precio_unitario' => $producto->precio,
                    ]);

                    $producto->decrement('stock', $item['cantidad']);
                }

                $pedido->load('productos');
                $pedido->calcularTotal();

                return $pedido;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        session()->forget('carrito');

        return redirect()->route('user.pedidos')
            ->with('success', "¡Pago confirmado! Tu pedido #{$pedido->id} por $" . number_format($pedido->total, 2) . " está en proceso.");
    }
}
