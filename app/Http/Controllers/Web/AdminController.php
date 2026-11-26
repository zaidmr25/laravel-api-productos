<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'productos'  => Producto::count(),
            'categorias' => Categoria::count(),
            'pedidos'    => Pedido::count(),
            'usuarios'   => User::where('role', 'usuario')->count(),
            'ingresos'   => Pedido::where('estado', '!=', 'cancelado')->sum('total'),
            'pendientes' => Pedido::where('estado', 'pendiente')->count(),
            'stock_bajo' => Producto::where('stock', '<', 5)->count(),
        ];

        $pedidos_recientes = Pedido::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'pedidos_recientes'));
    }

    // Gestión de usuarios
    public function usuarios()
    {
        $usuarios = User::with('perfil')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.usuarios.index', compact('usuarios'));
    }

    public function cambiarRol(User $user)
    {
        $user->update([
            'role' => $user->role === 'admin' ? 'usuario' : 'admin',
        ]);

        return back()->with('success', "Rol de {$user->name} actualizado.");
    }

    public function eliminarUsuario(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'No puedes eliminarte a ti mismo.');
        }

        $user->delete();
        return back()->with('success', 'Usuario eliminado.');
    }
}
