@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">

    {{-- Tarjetas de estadísticas --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-gray-500 uppercase tracking-wide">Productos</span>
                <div class="w-9 h-9 bg-blue-50 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-box text-blue-500 text-sm"></i>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-800">{{ $stats['productos'] }}</p>
            @if($stats['stock_bajo'] > 0)
                <p class="text-xs text-orange-500 mt-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i>{{ $stats['stock_bajo'] }} con stock bajo</p>
            @endif
        </div>

        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-gray-500 uppercase tracking-wide">Categorías</span>
                <div class="w-9 h-9 bg-purple-50 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-tags text-purple-500 text-sm"></i>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-800">{{ $stats['categorias'] }}</p>
        </div>

        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-gray-500 uppercase tracking-wide">Pedidos</span>
                <div class="w-9 h-9 bg-rose-50 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-clipboard-list text-rose-500 text-sm"></i>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-800">{{ $stats['pedidos'] }}</p>
            @if($stats['pendientes'] > 0)
                <p class="text-xs text-rose-500 mt-1"><i class="fa-solid fa-clock mr-1"></i>{{ $stats['pendientes'] }} pendientes</p>
            @endif
        </div>

        <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-gray-500 uppercase tracking-wide">Ingresos</span>
                <div class="w-9 h-9 bg-green-50 rounded-lg flex items-center justify-center">
                    <i class="fa-solid fa-dollar-sign text-green-500 text-sm"></i>
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-800">${{ number_format($stats['ingresos'], 2) }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ $stats['usuarios'] }} usuarios registrados</p>
        </div>
    </div>

    {{-- Accesos rápidos --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <a href="{{ route('admin.productos.create') }}"
           class="flex items-center gap-3 bg-gradient-to-r from-rose-500 to-rose-600 text-white rounded-xl px-4 py-3 hover:opacity-90 transition shadow-sm">
            <i class="fa-solid fa-plus"></i>
            <span class="text-sm font-medium">Nuevo Producto</span>
        </a>
        <a href="{{ route('admin.categorias.create') }}"
           class="flex items-center gap-3 bg-gradient-to-r from-indigo-500 to-indigo-600 text-white rounded-xl px-4 py-3 hover:opacity-90 transition shadow-sm">
            <i class="fa-solid fa-plus"></i>
            <span class="text-sm font-medium">Nueva Categoría</span>
        </a>
        <a href="{{ route('admin.pedidos.index') }}"
           class="flex items-center gap-3 bg-white border border-gray-200 text-gray-700 rounded-xl px-4 py-3 hover:bg-gray-50 transition shadow-sm">
            <i class="fa-solid fa-clipboard-list text-orange-500"></i>
            <span class="text-sm font-medium">Ver Pedidos</span>
        </a>
        <a href="{{ route('admin.usuarios.index') }}"
           class="flex items-center gap-3 bg-white border border-gray-200 text-gray-700 rounded-xl px-4 py-3 hover:bg-gray-50 transition shadow-sm">
            <i class="fa-solid fa-users text-blue-500"></i>
            <span class="text-sm font-medium">Ver Usuarios</span>
        </a>
    </div>

    {{-- Pedidos recientes --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800">Pedidos Recientes</h3>
            <a href="{{ route('admin.pedidos.index') }}" class="text-sm text-rose-500 hover:underline">Ver todos</a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($pedidos_recientes as $pedido)
            <div class="flex items-center justify-between px-6 py-4">
                <div>
                    <p class="font-medium text-gray-800 text-sm">#{{ $pedido->id }} — {{ $pedido->user->name }}</p>
                    <p class="text-xs text-gray-400">{{ $pedido->created_at->diffForHumans() }}</p>
                </div>
                <div class="flex items-center gap-4">
                    <span class="text-sm font-semibold text-gray-700">${{ number_format($pedido->total, 2) }}</span>
                    @php
                        $colores = [
                            'pendiente'  => 'bg-yellow-100 text-yellow-700',
                            'procesando' => 'bg-blue-100 text-blue-700',
                            'enviado'    => 'bg-purple-100 text-purple-700',
                            'entregado'  => 'bg-green-100 text-green-700',
                            'cancelado'  => 'bg-red-100 text-red-700',
                        ];
                    @endphp
                    <span class="text-xs px-2 py-1 rounded-full font-medium {{ $colores[$pedido->estado] ?? 'bg-gray-100 text-gray-700' }}">
                        {{ ucfirst($pedido->estado) }}
                    </span>
                </div>
            </div>
            @empty
            <div class="px-6 py-8 text-center text-gray-400">
                <i class="fa-solid fa-clipboard text-3xl mb-2"></i>
                <p class="text-sm">No hay pedidos aún</p>
            </div>
            @endforelse
        </div>
    </div>

</div>
@endsection
