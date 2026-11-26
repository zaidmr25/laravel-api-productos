@extends('layouts.app')
@section('title', 'Tienda')
@section('page-title', 'Tienda SuspiroShop')

@section('content')
<div class="space-y-5">

    {{-- Categorías --}}
    <div class="flex gap-2 flex-wrap">
        <a href="{{ route('user.productos') }}"
           class="text-sm px-4 py-1.5 rounded-full {{ !request('cat') ? 'bg-rose-500 text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }} transition font-medium">
            Todos
        </a>
        @foreach($categorias as $cat)
        <a href="{{ route('user.productos', ['cat' => $cat->id]) }}"
           class="text-sm px-4 py-1.5 rounded-full {{ request('cat') == $cat->id ? 'text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50' }} transition font-medium"
           style="{{ request('cat') == $cat->id ? 'background-color:'.$cat->color : '' }}">
            {{ $cat->nombre }}
        </a>
        @endforeach
    </div>

    {{-- Grid de productos --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @forelse($productos as $p)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
            <div class="bg-gradient-to-br from-gray-100 to-gray-200 h-36 flex items-center justify-center">
                <i class="fa-solid fa-box text-gray-300 text-4xl"></i>
            </div>
            <div class="p-4">
                @if($p->categoriaRelacion)
                <span class="text-xs font-medium px-2 py-0.5 rounded-full text-white"
                      style="background-color: {{ $p->categoriaRelacion->color }}">
                    {{ $p->categoriaRelacion->nombre }}
                </span>
                @endif
                <h3 class="font-semibold text-gray-800 mt-2 text-sm line-clamp-2">{{ $p->nombre }}</h3>
                <p class="text-xs text-gray-400 mt-1 line-clamp-2">{{ $p->descripcion }}</p>
                <div class="flex items-center justify-between mt-3">
                    <span class="text-lg font-bold text-gray-800">${{ number_format($p->precio, 2) }}</span>
                    <span class="text-xs text-gray-400">Stock: {{ $p->stock }}</span>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-4 text-center py-12 text-gray-400">
            <i class="fa-solid fa-store-slash text-4xl mb-3"></i>
            <p>No hay productos disponibles</p>
        </div>
        @endforelse
    </div>

    {{ $productos->links() }}
</div>
@endsection
