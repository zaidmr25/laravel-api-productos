<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SuspiroShop') — Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        [x-cloak] { display: none !important; }
        .sidebar-link.active { @apply bg-rose-600 text-white; }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-100 font-sans">

<div class="flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-white flex flex-col flex-shrink-0">
        <!-- Logo -->
        <div class="flex items-center gap-3 px-6 py-5 border-b border-gray-700">
            <div class="w-9 h-9 bg-gradient-to-br from-rose-500 to-indigo-600 rounded-lg flex items-center justify-center">
                <i class="fa-solid fa-bag-shopping text-white text-sm"></i>
            </div>
            <div>
                <span class="font-bold text-lg leading-none">SuspiroShop</span>
                <p class="text-xs text-gray-400">
                    @auth {{ ucfirst(auth()->user()->role) }} @endauth
                </p>
            </div>
        </div>

        <!-- Nav links -->
        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
            @auth
                @if(auth()->user()->isAdmin())
                    <p class="text-xs text-gray-500 uppercase tracking-wider mb-2 px-2">Administración</p>
                    <a href="{{ route('admin.dashboard') }}"
                       class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-gray-300 hover:bg-gray-800 transition {{ request()->routeIs('admin.dashboard') ? 'bg-rose-600 !text-white' : '' }}">
                        <i class="fa-solid fa-gauge-high w-4"></i> Dashboard
                    </a>
                    <a href="{{ route('admin.productos.index') }}"
                       class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-gray-300 hover:bg-gray-800 transition {{ request()->routeIs('admin.productos*') ? 'bg-rose-600 !text-white' : '' }}">
                        <i class="fa-solid fa-box w-4"></i> Productos
                    </a>
                    <a href="{{ route('admin.categorias.index') }}"
                       class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-gray-300 hover:bg-gray-800 transition {{ request()->routeIs('admin.categorias*') ? 'bg-rose-600 !text-white' : '' }}">
                        <i class="fa-solid fa-tags w-4"></i> Categorías
                    </a>
                    <a href="{{ route('admin.pedidos.index') }}"
                       class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-gray-300 hover:bg-gray-800 transition {{ request()->routeIs('admin.pedidos*') ? 'bg-rose-600 !text-white' : '' }}">
                        <i class="fa-solid fa-clipboard-list w-4"></i> Pedidos
                    </a>
                    <a href="{{ route('admin.usuarios.index') }}"
                       class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-gray-300 hover:bg-gray-800 transition {{ request()->routeIs('admin.usuarios*') ? 'bg-rose-600 !text-white' : '' }}">
                        <i class="fa-solid fa-users w-4"></i> Usuarios
                    </a>
                @else
                    <p class="text-xs text-gray-500 uppercase tracking-wider mb-2 px-2">Mi cuenta</p>
                    <a href="{{ route('user.dashboard') }}"
                       class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-gray-300 hover:bg-gray-800 transition {{ request()->routeIs('user.dashboard') ? 'bg-rose-600 !text-white' : '' }}">
                        <i class="fa-solid fa-house w-4"></i> Inicio
                    </a>
                    @php
                        $carritoCount = collect(session('carrito', []))->sum('cantidad');
                    @endphp
                    <a href="{{ route('user.productos') }}"
                       class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-gray-300 hover:bg-gray-800 transition {{ request()->routeIs('user.productos') ? 'bg-rose-600 !text-white' : '' }}">
                        <i class="fa-solid fa-store w-4"></i> Tienda
                    </a>
                    <a href="{{ route('user.carrito') }}"
                       class="sidebar-link flex items-center justify-between px-3 py-2 rounded-lg text-gray-300 hover:bg-gray-800 transition {{ request()->routeIs('user.carrito*') ? 'bg-rose-600 !text-white' : '' }}">
                        <span class="flex items-center gap-3">
                            <i class="fa-solid fa-cart-shopping w-4"></i> Carrito
                        </span>
                        @if($carritoCount > 0)
                            <span class="bg-rose-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $carritoCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('user.pedidos') }}"
                       class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-gray-300 hover:bg-gray-800 transition {{ request()->routeIs('user.pedidos') ? 'bg-rose-600 !text-white' : '' }}">
                        <i class="fa-solid fa-bag-shopping w-4"></i> Mis Pedidos
                    </a>
                    <a href="{{ route('user.perfil') }}"
                       class="sidebar-link flex items-center gap-3 px-3 py-2 rounded-lg text-gray-300 hover:bg-gray-800 transition {{ request()->routeIs('user.perfil') ? 'bg-rose-600 !text-white' : '' }}">
                        <i class="fa-solid fa-user w-4"></i> Mi Perfil
                    </a>
                @endif
            @endauth
        </nav>

        <!-- Bottom logout -->
        <div class="px-4 py-4 border-t border-gray-700">
            @auth
            <div class="flex items-center gap-3 mb-3 px-2">
                <div class="w-8 h-8 rounded-full bg-rose-500 flex items-center justify-center text-xs font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-400 truncate">{{ auth()->user()->email }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-2 px-3 py-2 rounded-lg text-gray-400 hover:bg-gray-800 hover:text-white transition text-sm">
                    <i class="fa-solid fa-right-from-bracket"></i> Cerrar sesión
                </button>
            </form>
            @endauth
        </div>
    </aside>

    <!-- Main content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Top bar -->
        <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
            <h1 class="text-xl font-semibold text-gray-800">@yield('page-title', 'Panel')</h1>
            <div class="flex items-center gap-4 text-sm text-gray-500">
                @auth
                    @if(!auth()->user()->isAdmin())
                        @php $topCarritoCount = collect(session('carrito', []))->sum('cantidad'); @endphp
                        <a href="{{ route('user.carrito') }}"
                           class="inline-flex items-center gap-2 bg-rose-50 text-rose-600 hover:bg-rose-100 px-3 py-1.5 rounded-lg font-medium transition">
                            <i class="fa-solid fa-cart-shopping"></i>
                            <span>Carrito ({{ $topCarritoCount }})</span>
                        </a>
                    @endif
                @endauth
                <span><i class="fa-regular fa-clock mr-1"></i>{{ now()->format('d/m/Y H:i') }}</span>
            </div>
        </header>

        <!-- Alerts -->
        <div class="px-6 pt-4">
            @if(session('success'))
                <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 mb-2 text-sm">
                    <i class="fa-solid fa-circle-check text-green-500"></i>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3 mb-2 text-sm">
                    <i class="fa-solid fa-circle-xmark text-red-500"></i>
                    {{ session('error') }}
                </div>
            @endif
        </div>

        <!-- Page content -->
        <main class="flex-1 overflow-y-auto px-6 py-4">
            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
