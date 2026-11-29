@extends('layouts.app')
@section('title', 'Carrito de Compras')
@section('page-title', 'Mi Carrito y Pago')

@section('content')
@if(empty($carrito))
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
        <div class="w-16 h-16 bg-rose-50 text-rose-500 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fa-solid fa-cart-shopping text-2xl"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-800 mb-1">Tu carrito está vacío</h3>
        <p class="text-sm text-gray-400 mb-5">Agrega productos desde la tienda para realizar tu pedido.</p>
        <a href="{{ route('user.productos') }}"
           class="inline-flex items-center gap-2 bg-gradient-to-r from-rose-500 to-indigo-600 text-white px-5 py-2.5 rounded-lg text-sm font-semibold hover:opacity-90 transition">
            <i class="fa-solid fa-store"></i> Ir a la tienda
        </a>
    </div>
@else
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Lista de productos en el carrito --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="font-semibold text-gray-800">Productos seleccionados ({{ collect($carrito)->sum('cantidad') }})</h3>
                    <a href="{{ route('user.productos') }}" class="text-sm text-rose-500 hover:underline">
                        + Seguir comprando
                    </a>
                </div>

                <div class="divide-y divide-gray-100">
                    @foreach($carrito as $item)
                    <div class="p-5 flex flex-wrap sm:flex-nowrap items-center justify-between gap-4">
                        <div class="flex items-center gap-4 min-w-0 flex-1">
                            <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fa-solid fa-box text-gray-400"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="font-semibold text-gray-800 text-sm truncate">{{ $item['nombre'] }}</p>
                                <p class="text-xs text-gray-400">${{ number_format($item['precio'], 2) }} c/u · Stock: {{ $item['stock'] }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            {{-- Actualizar cantidad --}}
                            <form method="POST" action="{{ route('user.carrito.actualizar', $item['producto_id']) }}" class="flex items-center gap-1.5">
                                @csrf @method('PATCH')
                                <input type="number" name="cantidad" value="{{ $item['cantidad'] }}" min="1" max="{{ $item['stock'] }}"
                                       class="w-16 px-2 py-1.5 border border-gray-200 rounded-lg text-sm text-center focus:outline-none focus:ring-2 focus:ring-rose-400">
                                <button type="submit" title="Actualizar"
                                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-2.5 py-1.5 rounded-lg text-xs font-medium transition">
                                    <i class="fa-solid fa-rotate"></i>
                                </button>
                            </form>

                            <span class="font-bold text-gray-800 text-sm w-24 text-right">
                                ${{ number_format($item['precio'] * $item['cantidad'], 2) }}
                            </span>

                            {{-- Eliminar --}}
                            <form method="POST" action="{{ route('user.carrito.eliminar', $item['producto_id']) }}">
                                @csrf @method('DELETE')
                                <button type="submit" title="Quitar"
                                        class="text-red-400 hover:text-red-600 p-1.5 rounded-lg hover:bg-red-50 transition">
                                    <i class="fa-solid fa-trash text-sm"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Checkout y Pago --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-5">
                <h3 class="font-semibold text-gray-800 text-lg border-b border-gray-100 pb-3">Finalizar Compra</h3>

                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 rounded-lg p-3 text-xs text-red-700">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('user.carrito.pagar') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Dirección de envío *</label>
                        @php
                            $dirDefault = trim(($user->perfil?->direccion ?? '') . ($user->perfil?->ciudad ? ', ' . $user->perfil->ciudad : ''));
                        @endphp
                        <input type="text" name="direccion_envio" value="{{ old('direccion_envio', $dirDefault) }}" required
                               placeholder="Calle, número, colonia, ciudad"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-rose-400">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-2">Método de pago *</label>
                        <div class="space-y-2">
                            <label class="flex items-center gap-3 p-2.5 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="metodo_pago" value="tarjeta" class="text-rose-500"
                                       {{ old('metodo_pago', 'tarjeta') === 'tarjeta' ? 'checked' : '' }} onchange="toggleTarjeta()">
                                <i class="fa-solid fa-credit-card text-indigo-500"></i>
                                <span class="text-sm font-medium text-gray-700">Tarjeta de crédito / débito</span>
                            </label>
                            <label class="flex items-center gap-3 p-2.5 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="metodo_pago" value="transferencia" class="text-rose-500"
                                       {{ old('metodo_pago') === 'transferencia' ? 'checked' : '' }} onchange="toggleTarjeta()">
                                <i class="fa-solid fa-building-columns text-blue-500"></i>
                                <span class="text-sm font-medium text-gray-700">Transferencia bancaria</span>
                            </label>
                            <label class="flex items-center gap-3 p-2.5 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50">
                                <input type="radio" name="metodo_pago" value="efectivo" class="text-rose-500"
                                       {{ old('metodo_pago') === 'efectivo' ? 'checked' : '' }} onchange="toggleTarjeta()">
                                <i class="fa-solid fa-money-bill-wave text-green-500"></i>
                                <span class="text-sm font-medium text-gray-700">Efectivo contra entrega</span>
                            </label>
                        </div>
                    </div>

                    {{-- Datos de tarjeta --}}
                    <div id="datos-tarjeta" class="space-y-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Titular de la tarjeta</label>
                            <input type="text" name="tarjeta_titular" value="{{ old('tarjeta_titular', $user->name) }}"
                                   placeholder="Nombre como aparece en la tarjeta"
                                   class="w-full px-3 py-1.5 bg-white border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-rose-400">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Número de tarjeta</label>
                            <input type="text" name="tarjeta_numero" value="{{ old('tarjeta_numero') }}" maxlength="19"
                                   placeholder="4242 4242 4242 4242"
                                   class="w-full px-3 py-1.5 bg-white border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-rose-400">
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Vencimiento</label>
                                <input type="text" name="tarjeta_exp" value="{{ old('tarjeta_exp') }}" maxlength="7"
                                       placeholder="MM/AA"
                                       class="w-full px-3 py-1.5 bg-white border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-rose-400">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">CVV</label>
                                <input type="password" name="tarjeta_cvv" maxlength="4"
                                       placeholder="123"
                                       class="w-full px-3 py-1.5 bg-white border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-rose-400">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Notas (opcional)</label>
                        <textarea name="notas" rows="2" placeholder="Referencias de entrega..."
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-rose-400">{{ old('notas') }}</textarea>
                    </div>

                    <div class="border-t border-gray-100 pt-3 space-y-2 text-sm">
                        <div class="flex justify-between text-gray-500">
                            <span>Subtotal</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-500">
                            <span>Envío</span>
                            <span class="text-green-600 font-medium">Gratis</span>
                        </div>
                        <div class="flex justify-between text-lg font-bold text-gray-800 pt-2 border-t border-gray-100">
                            <span>Total a pagar</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full bg-gradient-to-r from-rose-500 to-indigo-600 text-white py-3 rounded-lg font-semibold text-sm hover:opacity-90 transition shadow-md">
                        <i class="fa-solid fa-lock mr-2"></i>Pagar ${{ number_format($total, 2) }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function toggleTarjeta() {
            const metodo = document.querySelector('input[name="metodo_pago"]:checked')?.value;
            const box = document.getElementById('datos-tarjeta');
            const inputs = box.querySelectorAll('input');
            const mostrar = metodo === 'tarjeta';
            box.style.display = mostrar ? 'block' : 'none';
            inputs.forEach(i => i.required = mostrar);
        }
        document.addEventListener('DOMContentLoaded', toggleTarjeta);
    </script>
    @endpush
@endif
@endsection
