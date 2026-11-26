@extends('layouts.app')
@section('title', 'Mi cuenta')
@section('page-title', 'Bienvenido, ' . auth()->user()->name)

@section('content')
<div class="space-y-6">

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-gray-500 uppercase">Mis Pedidos</span>
                <i class="fa-solid fa-bag-shopping text-rose-400"></i>
            </div>
            <p class="text-3xl font-bold text-gray-800">{{ $pedidos_recientes->count() }}</p>
            <a href="{{ route('user.pedidos') }}" class="text-xs text-rose-500 hover:underline mt-1 inline-block">Ver todos</a>
        </div>

        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-gray-500 uppercase">Total gastado</span>
                <i class="fa-solid fa-dollar-sign text-green-400"></i>
            </div>
            <p class="text-3xl font-bold text-gray-800">${{ number_format($total_gastado, 2) }}</p>
        </div>

        <div class="bg-gradient-to-br from-rose-500 to-indigo-600 rounded-xl p-5 text-white">
            <p class="text-sm font-medium opacity-80 mb-1">SuspiroShop</p>
            <p class="text-lg font-bold">¡Explora la tienda!</p>
            <a href="{{ route('user.productos') }}"
               class="inline-block mt-3 bg-white text-rose-600 px-4 py-1.5 rounded-lg text-sm font-semibold hover:opacity-90 transition">
                Ver productos →
            </a>
        </div>
    </div>

    {{-- Pedidos recientes --}}
    @if($pedidos_recientes->count() > 0)
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
            <h3 class="font-semibold text-gray-800">Mis pedidos recientes</h3>
            <a href="{{ route('user.pedidos') }}" class="text-sm text-rose-500 hover:underline">Ver todos</a>
        </div>
        <div class="divide-y divide-gray-50">
            @foreach($pedidos_recientes as $p)
            @php $colores = ['pendiente'=>'yellow','procesando'=>'blue','enviado'=>'purple','entregado'=>'green','cancelado'=>'red']; $c = $colores[$p->estado] ?? 'gray'; @endphp
            <div class="px-6 py-4 flex items-center justify-between">
                <div>
                    <p class="font-medium text-gray-800 text-sm">Pedido #{{ $p->id }}</p>
                    <p class="text-xs text-gray-400">{{ $p->created_at->diffForHumans() }}</p>
                </div>
                <div class="flex items-center gap-4">
                    <span class="font-semibold text-gray-700 text-sm">${{ number_format($p->total, 2) }}</span>
                    <span class="text-xs px-2 py-1 rounded-full bg-{{ $c }}-100 text-{{ $c }}-700 font-medium">{{ ucfirst($p->estado) }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>
@endsection
