@extends('layouts.app')
@section('title', 'Tienda')
@section('page-title', 'Tienda SuspiroShop')

@section('content')
@php
    $carrito = session('carrito', []);
    $carritoCount = collect($carrito)->sum('cantidad');
    $carritoTotal = collect($carrito)->sum(fn ($i) => $i['precio'] * $i['cantidad']);
@endphp

<div class="space-y-5">

    {{-- Buscador + Acceso rápido al carrito --}}
    <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('user.productos') }}" class="flex flex-1 min-w-60 gap-2">
            @if(request('cat'))
                <input type="hidden" name="cat" value="{{ request('cat') }}">
            @endif
            <div class="relative flex-1">
                <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                <input type="text" name="buscar" value="{{ request('buscar') }}"
                    placeholder="Buscar productos..."
                    class="w-full pl-9 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-rose-400">
            </div>
            <button type="submit" class="bg-rose-500 text-white px-4 py-2 rounded-lg text-sm hover:bg-rose-600 transition font-medium">
                Buscar
            </button>
            @if(request('buscar') || request('cat'))
                <a href="{{ route('user.productos') }}" class="px-3 py-2 text-sm text-gray-500 hover:text-gray-700">Limpiar</a>
            @endif
        </form>

        <a href="{{ route('user.carrito') }}"
           class="inline-flex items-center gap-2 bg-gradient-to-r from-rose-500 to-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:opacity-90 transition shadow-sm">
            <i class="fa-solid fa-cart-shopping"></i>
            <span>Ir al Carrito ({{ $carritoCount }})</span>
            @if($carritoCount > 0)
                <span class="bg-white/20 px-2 py-0.5 rounded text-xs">${{ number_format($carritoTotal, 2) }}</span>
            @endif
        </a>
    </div>

    {{-- Categorías --}}
    <div class="flex gap-2 flex-wrap">
        <a href="{{ route('user.productos', request('buscar') ? ['buscar' => request('buscar')] : []) }}"
           class="text-sm px-4 py-1.5 rounded-full {{ !request('cat') ? 'bg-rose-500 text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }} transition font-medium">
            Todos
        </a>
        @foreach($categorias as $cat)
        <a href="{{ route('user.productos', array_filter(['cat' => $cat->id, 'buscar' => request('buscar')])) }}"
           class="text-sm px-4 py-1.5 rounded-full {{ request('cat') == $cat->id ? 'text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }} transition font-medium"
           style="{{ request('cat') == $cat->id ? 'background-color:'.$cat->color : '' }}">
            {{ $cat->nombre }}
        </a>
        @endforeach
    </div>

    {{-- Grid de productos --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @forelse($productos as $p)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition flex flex-col">
            <div class="bg-gradient-to-br from-gray-100 to-gray-200 h-36 flex items-center justify-center relative">
                <i class="fa-solid fa-box text-gray-300 text-4xl"></i>
                @if(isset($carrito[$p->id]))
                    <span class="absolute top-2 right-2 bg-rose-500 text-white text-xs font-bold px-2 py-0.5 rounded-full shadow">
                        En carrito: {{ $carrito[$p->id]['cantidad'] }}
                    </span>
                @endif
            </div>
            <div class="p-4 flex-1 flex flex-col">
                <div>
                    @if($p->categoriaRelacion)
                    <span class="text-xs font-medium px-2 py-0.5 rounded-full text-white"
                          style="background-color: {{ $p->categoriaRelacion->color }}">
                        {{ $p->categoriaRelacion->nombre }}
                    </span>
                    @endif
                    <h3 class="font-semibold text-gray-800 mt-2 text-sm line-clamp-2">{{ $p->nombre }}</h3>
                    <p class="text-xs text-gray-400 mt-1 line-clamp-2">{{ $p->descripcion }}</p>
                </div>

                <div class="mt-auto pt-3">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-lg font-bold text-gray-800">${{ number_format($p->precio, 2) }}</span>
                        <span class="text-xs {{ $p->stock < 5 ? 'text-orange-500 font-medium' : 'text-gray-400' }}">
                            Stock: {{ $p->stock }}
                        </span>
                    </div>

                    <form method="POST" action="{{ route('user.carrito.agregar', $p) }}" class="flex items-center gap-2">
                        @csrf
                        <input type="number" name="cantidad" value="1" min="1" max="{{ $p->stock }}"
                               class="w-16 px-2 py-1.5 border border-gray-200 rounded-lg text-sm text-center focus:outline-none focus:ring-2 focus:ring-rose-400">
                        <button type="submit"
                                class="flex-1 bg-gradient-to-r from-rose-500 to-indigo-600 text-white py-1.5 px-3 rounded-lg text-xs font-semibold hover:opacity-90 transition">
                            <i class="fa-solid fa-cart-plus mr-1"></i>Agregar
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12 text-gray-400">
            <i class="fa-solid fa-store-slash text-4xl mb-3"></i>
            <p>No hay productos disponibles</p>
        </div>
        @endforelse
    </div>

    {{ $productos->links() }}
</div>
@endsection
