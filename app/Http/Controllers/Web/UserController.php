<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Pedido;
use App\Models\Producto;

class UserController extends Controller
{
    public function dashboard()
    {
        $pedidos_recientes = Pedido::where('user_id', auth()->id())
            ->latest()->take(3)->get();

        $total_gastado = Pedido::where('user_id', auth()->id())
            ->where('estado', '!=', 'cancelado')
            ->sum('total');

        return view('user.dashboard', compact('pedidos_recientes', 'total_gastado'));
    }

    public function tienda()
    {
        $query = Producto::with('categoriaRelacion')
            ->where('activo', true)
            ->where('stock', '>', 0);

        if (request()->filled('cat')) {
            $query->where('categoria_id', request('cat'));
        }

        if (request()->filled('buscar')) {
            $query->where('nombre', 'like', '%' . request('buscar') . '%');
        }

        $productos  = $query->paginate(12)->withQueryString();
        $categorias = Categoria::where('activa', true)->get();

        return view('user.tienda', compact('productos', 'categorias'));
    }

    public function perfil()
    {
        $user = auth()->user()->load('perfil');
        return view('user.perfil', compact('user'));
    }

    public function actualizarPerfil(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'telefono'  => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'ciudad'    => 'nullable|string|max:100',
        ]);

        auth()->user()->update(['name' => $request->name]);

        auth()->user()->perfil()->updateOrCreate(
            ['user_id' => auth()->id()],
            $request->only('telefono', 'direccion', 'ciudad')
        );

        return back()->with('success', 'Perfil actualizado correctamente.');
    }
}
