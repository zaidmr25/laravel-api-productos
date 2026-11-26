@extends('layouts.app')
@section('title', 'Pedidos')
@section('page-title', 'Gestión de Pedidos')

@section('content')
<div class="space-y-4">

    {{-- Filtro por estado --}}
    <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100 flex flex-wrap gap-2">
        @php $estados = ['','pendiente','procesando','enviado','entregado','cancelado']; @endphp
        @foreach($estados as $e)
        <a href="{{ route('admin.pedidos.index', $e ? ['estado'=>$e] : []) }}"
           class="text-sm px-3 py-1.5 rounded-full font-medium transition
           {{ request('estado') === $e || (!request('estado') && $e==='')
               ? 'bg-rose-500 text-white'
               : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
            {{ $e === '' ? 'Todos' : ucfirst($e) }}
        </a>
        @endforeach
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">#ID</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Cliente</th>
                    <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Total</th>
                    <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Estado</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase">Fecha</th>
                    <th class="text-right px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($pedidos as $pedido)
                @php
                    $colores = [
                        'pendiente'  => 'bg-yellow-100 text-yellow-700',
                        'procesando' => 'bg-blue-100 text-blue-700',
                        'enviado'    => 'bg-purple-100 text-purple-700',
                        'entregado'  => 'bg-green-100 text-green-700',
                        'cancelado'  => 'bg-red-100 text-red-700',
                    ];
                @endphp
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 font-mono text-gray-500">#{{ $pedido->id }}</td>
                    <td class="px-4 py-4">
                        <p class="font-medium text-gray-800">{{ $pedido->user->name }}</p>
                        <p class="text-xs text-gray-400">{{ $pedido->user->email }}</p>
                    </td>
                    <td class="px-4 py-4 text-right font-semibold text-gray-800">${{ number_format($pedido->total,2) }}</td>
                    <td class="px-4 py-4 text-center">
                        <span class="text-xs px-2 py-1 rounded-full font-medium {{ $colores[$pedido->estado] ?? '' }}">
                            {{ ucfirst($pedido->estado) }}
                        </span>
                    </td>
                    <td class="px-4 py-4 text-xs text-gray-400">{{ $pedido->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.pedidos.show', $pedido) }}"
                           class="text-xs bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded-lg hover:bg-indigo-100 transition font-medium">
                            <i class="fa-solid fa-eye mr-1"></i>Ver
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                        <i class="fa-solid fa-clipboard text-4xl mb-3"></i>
                        <p>No hay pedidos</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        @if($pedidos->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">{{ $pedidos->links() }}</div>
        @endif
    </div>
</div>
@endsection
