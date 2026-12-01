<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class MobileApiController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::with('perfil')->where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Correo o contraseña incorrectos.',
            ], 401);
        }

        $token = $user->createToken('mobile-app')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'token'  => $token,
            'user'   => $user,
        ], 200);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => ['required', 'string', Password::min(8)],
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => 'usuario',
        ]);

        $user->load('perfil');
        $token = $user->createToken('mobile-app')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'token'  => $token,
            'user'   => $user,
        ], 201);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Sesión cerrada.',
        ], 200);
    }

    public function categorias()
    {
        $categorias = Categoria::where('activa', true)
            ->withCount('productos')
            ->orderBy('nombre')
            ->get();

        return response()->json([
            'status' => 'success',
            'data'   => $categorias,
        ], 200);
    }

    public function pedidos(Request $request)
    {
        $user = $request->user();
        $query = Pedido::with(['productos', 'user:id,name,email'])->latest();

        if (!$user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        return response()->json([
            'status' => 'success',
            'data'   => $query->get(),
        ], 200);
    }

    public function crearPedido(Request $request)
    {
        $data = $request->validate([
            'direccion_envio'      => 'required|string|max:255',
            'metodo_pago'          => 'required|in:tarjeta,transferencia,efectivo',
            'notas'                => 'nullable|string|max:500',
            'tarjeta_ultimos4'     => 'nullable|string|max:4',
            'items'                => 'required|array|min:1',
            'items.*.producto_id'  => 'required|integer|exists:productos,id',
            'items.*.cantidad'     => 'required|integer|min:1',
        ]);

        try {
            $pedido = DB::transaction(function () use ($request, $data) {
                $metodoTexto = match ($data['metodo_pago']) {
                    'tarjeta'       => 'Tarjeta terminación ' . ($data['tarjeta_ultimos4'] ?? '****'),
                    'transferencia' => 'Transferencia bancaria',
                    'efectivo'      => 'Efectivo contra entrega',
                };

                $notasFinal = "Método de pago: {$metodoTexto}";
                if (!empty($data['notas'])) {
                    $notasFinal .= "\n" . $data['notas'];
                }

                $pedido = Pedido::create([
                    'user_id'         => $request->user()->id,
                    'total'           => 0,
                    'estado'          => $data['metodo_pago'] === 'efectivo' ? 'pendiente' : 'procesando',
                    'direccion_envio' => $data['direccion_envio'],
                    'notas'           => $notasFinal,
                ]);

                foreach ($data['items'] as $item) {
                    $producto = Producto::lockForUpdate()->find($item['producto_id']);

                    if (!$producto || !$producto->activo) {
                        throw new \RuntimeException("Producto #{$item['producto_id']} no disponible.");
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

            return response()->json([
                'status'  => 'success',
                'message' => 'Pedido creado y pagado correctamente.',
                'data'    => $pedido->load('productos'),
            ], 201);
        } catch (\RuntimeException $e) {
            return response()->json([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function actualizarEstadoPedido(Request $request, $id)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['status' => 'error', 'message' => 'No autorizado'], 403);
        }

        $data = $request->validate([
            'estado' => 'required|in:pendiente,procesando,enviado,entregado,cancelado',
        ]);

        $pedido = Pedido::find($id);
        if (!$pedido) {
            return response()->json(['status' => 'error', 'message' => 'Pedido no encontrado'], 404);
        }

        $pedido->update(['estado' => $data['estado']]);

        return response()->json([
            'status' => 'success',
            'data'   => $pedido->load(['productos', 'user:id,name,email']),
        ], 200);
    }

    public function perfil(Request $request)
    {
        return response()->json([
            'status' => 'success',
            'data'   => $request->user()->load('perfil'),
        ], 200);
    }

    public function actualizarPerfil(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'telefono'  => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'ciudad'    => 'nullable|string|max:100',
        ]);

        $user = $request->user();
        $user->update(['name' => $data['name']]);
        $user->perfil()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'telefono'  => $data['telefono'] ?? null,
                'direccion' => $data['direccion'] ?? null,
                'ciudad'    => $data['ciudad'] ?? null,
            ]
        );

        return response()->json([
            'status' => 'success',
            'data'   => $user->fresh('perfil'),
        ], 200);
    }
}
