@extends('layouts.app')
@section('title', 'Mis Pedidos')
@section('page-title', 'Mis Pedidos')

@section('content')
<div class="space-y-4">
    @forelse($pedidos as $pedido)
    @php $colores = ['pendiente'=>'yellow','procesando'=>'blue','enviado'=>'purple','entregado'=>'green','cancelado'=>'red']; $c = $colores[$pedido->estado] ?? 'gray'; @endphp
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5">
        <div class="flex items-center justify-between mb-3">
            <div>
                <span class="font-semibold text-gray-800">Pedido #{{ $pedido->id }}</span>
                <span class="text-xs text-gray-400 ml-3">{{ $pedido->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="font-bold text-gray-800">${{ number_format($pedido->total, 2) }}</span>
                <span class="text-xs px-2 py-1 rounded-full bg-{{ $c }}-100 text-{{ $c }}-700 font-medium">{{ ucfirst($pedido->estado) }}</span>
            </div>
        </div>
        <div class="flex flex-wrap gap-2 mb-3">
            @foreach($pedido->productos as $p)
            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">
                {{ $p->nombre }} ×{{ $p->pivot->cantidad }} (${{ number_format($p->pivot->precio_unitario * $p->pivot->cantidad, 2) }})
            </span>
            @endforeach
        </div>
        @if($pedido->direccion_envio || $pedido->notas)
        <div class="text-xs text-gray-500 border-t border-gray-100 pt-2 space-y-1">
            @if($pedido->direccion_envio)
                <p><i class="fa-solid fa-location-dot mr-1 text-rose-400"></i>{{ $pedido->direccion_envio }}</p>
            @endif
            @if($pedido->notas)
                <p class="whitespace-pre-line"><i class="fa-solid fa-receipt mr-1 text-indigo-400"></i>{{ $pedido->notas }}</p>
            @endif
        </div>
        @endif
    </div>
    @empty
    <div class="text-center py-16 text-gray-400">
        <i class="fa-solid fa-bag-shopping text-4xl mb-3"></i>
        <p>Aún no tienes pedidos</p>
        <a href="{{ route('user.productos') }}" class="text-rose-500 text-sm hover:underline mt-2 inline-block">Explorar tienda →</a>
    </div>
    @endforelse

    {{ $pedidos->links() }}
</div>
@endsection
