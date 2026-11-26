@extends('layouts.app')
@section('title', 'Editar Categoría')
@section('page-title', 'Editar Categoría')

@section('content')
<div class="max-w-lg">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form method="POST" action="{{ route('admin.categorias.update', $categoria) }}" class="space-y-5">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nombre *</label>
                <input type="text" name="nombre" value="{{ old('nombre', $categoria->nombre) }}" required
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-rose-400">
                @error('nombre')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                <textarea name="descripcion" rows="2"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-rose-400">{{ old('descripcion', $categoria->descripcion) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Color</label>
                <div class="flex items-center gap-3">
                    <input type="color" name="color" value="{{ old('color', $categoria->color) }}"
                        class="w-12 h-10 border border-gray-300 rounded-lg cursor-pointer">
                    <span class="text-sm text-gray-500">Color para identificar la categoría</span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <input type="checkbox" name="activa" id="activa" value="1"
                    {{ old('activa', $categoria->activa) ? 'checked' : '' }}
                    class="w-4 h-4 text-rose-500 border-gray-300 rounded">
                <label for="activa" class="text-sm font-medium text-gray-700">Categoría activa</label>
            </div>

            <div class="flex gap-3 pt-2 border-t border-gray-100">
                <button type="submit"
                    class="bg-gradient-to-r from-rose-500 to-indigo-600 text-white px-6 py-2.5 rounded-lg text-sm font-semibold hover:opacity-90 transition">
                    <i class="fa-solid fa-floppy-disk mr-2"></i>Actualizar
                </button>
                <a href="{{ route('admin.categorias.index') }}"
                   class="px-6 py-2.5 border border-gray-200 rounded-lg text-sm text-gray-600 hover:bg-gray-50 transition">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
