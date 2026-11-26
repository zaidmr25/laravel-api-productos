@extends('layouts.app')
@section('title', 'Productos')
@section('page-title', 'Gestión de Productos')

@section('content')
<div class="space-y-4">

    {{-- Filtros y búsqueda --}}
    <form method="GET" class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-48">
            <label class="block text-xs font-medium text-gray-600 mb-1">Buscar</label>
            <div class="relative">
                <i class="fa-solid fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                <input type="text" name="buscar" value="{{ request('buscar') }}"
                    placeholder="Nombre del producto..."
                    class="w-full pl-9 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-rose-400">
            </div>
        </div>
        <div class="min-w-40">
            <label class="block text-xs font-medium text-gray-600 mb-1">Categoría</label>
            <select name="categoria_id" class="w-full py-2 pl-3 pr-8 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-rose-400">
                <option value="">Todas</option>
                @foreach($categorias as $cat)
                    <option value="{{ $cat->id }}" {{ request('categoria_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->nombre }}
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="bg-rose-500 text-white px-4 py-2 rounded-lg text-sm hover:bg-rose-600 transition">
            <i class="fa-solid fa-search mr-1"></i>Buscar
        </button>
        <a href="{{ route('admin.productos.index') }}" class="text-gray-500 text-sm px-3 py-2 hover:text-gray-700">Limpiar</a>
        <a href="{{ route('admin.productos.create') }}"
           class="ml-auto bg-gradient-to-r from-rose-500 to-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:opacity-90 transition">
            <i class="fa-solid fa-plus mr-1"></i>Nuevo producto
        </a>
    </form>

    {{-- Tabla --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Producto</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Categoría</th>
                    <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Precio</th>
                    <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Stock</th>
                    <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Estado</th>
                    <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($productos as $producto)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4">
                        <p class="font-medium text-gray-800">{{ $producto->nombre }}</p>
                        <p class="text-xs text-gray-400 mt-0.5 line-clamp-1">{{ $producto->descripcion }}</p>
                    </td>
                    <td class="px-4 py-4">
                        @if($producto->categoriaRelacion)
                            <span class="inline-flex items-center gap-1 text-xs px-2 py-1 rounded-full font-medium text-white"
                                  style="background-color: {{ $producto->categoriaRelacion->color }}">
                                {{ $producto->categoriaRelacion->nombre }}
                            </span>
                        @else
                            <span class="text-xs text-gray-400">Sin categoría</span>
                        @endif
                    </td>
                    <td class="px-4 py-4 text-right font-semibold text-gray-800">${{ number_format($producto->precio, 2) }}</td>
                    <td class="px-4 py-4 text-center">
                        <span class="font-medium {{ $producto->stock < 5 ? 'text-red-500' : 'text-gray-800' }}">
                            {{ $producto->stock }}
                        </span>
                    </td>
                    <td class="px-4 py-4 text-center">
                        @if($producto->activo)
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full font-medium">Activo</span>
                        @else
                            <span class="text-xs bg-gray-100 text-gray-500 px-2 py-1 rounded-full font-medium">Inactivo</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.productos.edit', $producto) }}"
                               class="text-xs bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded-lg hover:bg-indigo-100 transition font-medium">
                                <i class="fa-solid fa-pen mr-1"></i>Editar
                            </a>
                            <form method="POST" action="{{ route('admin.productos.destroy', $producto) }}"
                                  onsubmit="return confirm('¿Eliminar este producto?')">
                                @csrf @method('DELETE')
                                <button class="text-xs bg-red-50 text-red-500 px-3 py-1.5 rounded-lg hover:bg-red-100 transition font-medium">
                                    <i class="fa-solid fa-trash mr-1"></i>Eliminar
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                        <i class="fa-solid fa-box-open text-4xl mb-3"></i>
                        <p>No se encontraron productos</p>
                        <a href="{{ route('admin.productos.create') }}" class="text-rose-500 text-sm mt-2 inline-block hover:underline">Crear el primero</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        @if($productos->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $productos->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
