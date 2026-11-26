@extends('layouts.app')
@section('title', 'Pedido #' . $pedido->id)
@section('page-title', 'Pedido #' . $pedido->id)

@section('content')
<div class="max-w-2xl space-y-5">

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-semibold text-gray-800">Cliente: {{ $pedido->user->name }}</h3>
                <p class="text-sm text-gray-400">{{ $pedido->user->email }}</p>
            </div>
            <div class="text-right">
                <p class="text-2xl font-bold text-gray-800">${{ number_format($pedido->total, 2) }}</p>
                <p class="text-xs text-gray-400">{{ $pedido->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        {{-- Cambiar estado --}}
        <form method="POST" action="{{ route('admin.pedidos.estado', $pedido) }}" class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
            @csrf @method('PATCH')
            <label class="text-sm font-medium text-gray-600">Estado:</label>
            <select name="estado" class="flex-1 py-1.5 px-3 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-rose-400">
                @foreach(['pendiente','procesando','enviado','entregado','cancelado'] as $e)
                    <option value="{{ $e }}" {{ $pedido->estado === $e ? 'selected' : '' }}>{{ ucfirst($e) }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-rose-500 text-white px-4 py-1.5 rounded-lg text-sm hover:bg-rose-600 transition">Actualizar</button>
        </form>
    </div>

    {{-- Productos del pedido --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="font-semibold text-gray-800 mb-4">Productos del pedido</h3>
        <div class="divide-y divide-gray-100">
            @foreach($pedido->productos as $p)
            <div class="flex items-center justify-between py-3">
                <div>
                    <p class="font-medium text-gray-800 text-sm">{{ $p->nombre }}</p>
                    <p class="text-xs text-gray-400">Cantidad: {{ $p->pivot->cantidad }} × ${{ number_format($p->pivot->precio_unitario, 2) }}</p>
                </div>
                <p class="font-semibold text-gray-800">${{ number_format($p->pivot->cantidad * $p->pivot->precio_unitario, 2) }}</p>
            </div>
            @endforeach
        </div>
    </div>

    <a href="{{ route('admin.pedidos.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700">
        <i class="fa-solid fa-arrow-left"></i> Volver a pedidos
    </a>
</div>
@endsection
