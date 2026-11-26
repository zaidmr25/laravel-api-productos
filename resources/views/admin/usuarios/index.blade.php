@extends('layouts.app')
@section('title', 'Usuarios')
@section('page-title', 'Gestión de Usuarios')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Usuario</th>
                <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Rol</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Perfil</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Registro</th>
                <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Acciones</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @foreach($usuarios as $user)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-rose-400 to-indigo-500 flex items-center justify-center text-white text-sm font-bold">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-medium text-gray-800">{{ $user->name }}</p>
                            <p class="text-xs text-gray-400">{{ $user->email }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-4 py-4 text-center">
                    @if($user->role === 'admin')
                        <span class="text-xs bg-rose-100 text-rose-700 px-2 py-1 rounded-full font-medium">Admin</span>
                    @else
                        <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded-full font-medium">Usuario</span>
                    @endif
                </td>
                <td class="px-4 py-4 text-xs text-gray-500">
                    {{ $user->perfil?->ciudad ?? '—' }}
                    @if($user->perfil?->telefono) · {{ $user->perfil->telefono }} @endif
                </td>
                <td class="px-4 py-4 text-xs text-gray-400">{{ $user->created_at->format('d/m/Y') }}</td>
                <td class="px-6 py-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                        @if($user->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.usuarios.rol', $user) }}">
                            @csrf @method('PATCH')
                            <button class="text-xs bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded-lg hover:bg-indigo-100 transition font-medium">
                                {{ $user->role === 'admin' ? '→ Usuario' : '→ Admin' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.usuarios.destroy', $user) }}"
                              onsubmit="return confirm('¿Eliminar a {{ $user->name }}?')">
                            @csrf @method('DELETE')
                            <button class="text-xs bg-red-50 text-red-500 px-3 py-1.5 rounded-lg hover:bg-red-100 transition font-medium">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                        @else
                        <span class="text-xs text-gray-400 italic">Tú</span>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @if($usuarios->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">{{ $usuarios->links() }}</div>
    @endif
</div>
@endsection
