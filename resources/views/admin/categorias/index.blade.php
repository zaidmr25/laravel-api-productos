@extends('layouts.app')
@section('title', 'Categorías')
@section('page-title', 'Gestión de Categorías')

@section('content')
<div class="space-y-4">
    <div class="flex justify-end">
        <a href="{{ route('admin.categorias.create') }}"
           class="bg-gradient-to-r from-rose-500 to-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:opacity-90 transition">
            <i class="fa-solid fa-plus mr-1"></i>Nueva categoría
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($categorias as $cat)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-start justify-between mb-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg flex items-center justify-center"
                         style="background-color: {{ $cat->color }}20">
                        <i class="fa-solid fa-tag" style="color: {{ $cat->color }}"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">{{ $cat->nombre }}</h3>
                        <p class="text-xs text-gray-400">{{ $cat->productos_count }} productos</p>
                    </div>
                </div>
                @if($cat->activa)
                    <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Activa</span>
                @else
                    <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">Inactiva</span>
                @endif
            </div>
            @if($cat->descripcion)
                <p class="text-sm text-gray-500 mb-4">{{ $cat->descripcion }}</p>
            @endif
            <div class="flex gap-2 pt-3 border-t border-gray-100">
                <a href="{{ route('admin.categorias.edit', $cat) }}"
                   class="flex-1 text-center text-xs bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded-lg hover:bg-indigo-100 transition font-medium">
                    <i class="fa-solid fa-pen mr-1"></i>Editar
                </a>
                <form method="POST" action="{{ route('admin.categorias.destroy', $cat) }}"
                      onsubmit="return confirm('¿Eliminar esta categoría?')">
                    @csrf @method('DELETE')
                    <button class="text-xs bg-red-50 text-red-500 px-3 py-1.5 rounded-lg hover:bg-red-100 transition font-medium">
                        <i class="fa-solid fa-trash mr-1"></i>Eliminar
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="col-span-3 text-center py-12 text-gray-400">
            <i class="fa-solid fa-tags text-4xl mb-3"></i>
            <p>No hay categorías creadas</p>
            <a href="{{ route('admin.categorias.create') }}" class="text-rose-500 text-sm mt-2 inline-block hover:underline">Crear la primera</a>
        </div>
        @endforelse
    </div>

    {{ $categorias->links() }}
</div>
@endsection
