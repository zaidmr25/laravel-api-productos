<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    // Admin: ver todos los pedidos
    public function index(Request $request)
    {
        $query = Pedido::with(['user', 'productos']);

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $pedidos = $query->latest()->paginate(15)->withQueryString();

        return view('admin.pedidos.index', compact('pedidos'));
    }

    public function show(Pedido $pedido)
    {
        $pedido->load(['user', 'productos']);
        return view('admin.pedidos.show', compact('pedido'));
    }

    public function actualizarEstado(Request $request, Pedido $pedido)
    {
        $request->validate([
            'estado' => 'required|in:pendiente,procesando,enviado,entregado,cancelado',
        ]);

        $pedido->update(['estado' => $request->estado]);

        return back()->with('success', 'Estado del pedido actualizado.');
    }

    // Usuario: sus propios pedidos
    public function misPedidos()
    {
        $pedidos = Pedido::with('productos')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('user.pedidos', compact('pedidos'));
    }
}
