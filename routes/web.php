<?php

use App\Http\Controllers\Web\AdminController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\CarritoController;
use App\Http\Controllers\Web\CategoriaController;
use App\Http\Controllers\Web\PedidoController;
use App\Http\Controllers\Web\ProductoWebController;
use App\Http\Controllers\Web\UserController;
use Illuminate\Support\Facades\Route;

// Página principal → redirige según estado
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.dashboard');
    }
    return redirect()->route('login');
});

// ─── Autenticación ────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ─── Panel de Admin ───────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Productos CRUD
    Route::resource('productos', ProductoWebController::class)->except(['show']);

    // Categorías CRUD
    Route::resource('categorias', CategoriaController::class)->except(['show']);

    // Pedidos
    Route::get('/pedidos',              [PedidoController::class, 'index'])->name('pedidos.index');
    Route::get('/pedidos/{pedido}',     [PedidoController::class, 'show'])->name('pedidos.show');
    Route::patch('/pedidos/{pedido}/estado', [PedidoController::class, 'actualizarEstado'])->name('pedidos.estado');

    // Usuarios
    Route::get('/usuarios',                        [AdminController::class, 'usuarios'])->name('usuarios.index');
    Route::patch('/usuarios/{user}/rol',           [AdminController::class, 'cambiarRol'])->name('usuarios.rol');
    Route::delete('/usuarios/{user}',              [AdminController::class, 'eliminarUsuario'])->name('usuarios.destroy');
});

// ─── Panel de Usuario ─────────────────────────────────────────
Route::prefix('usuario')->name('user.')->middleware('auth')->group(function () {
    Route::get('/dashboard',  [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/tienda',     [UserController::class, 'tienda'])->name('productos');
    Route::get('/carrito',                       [CarritoController::class, 'index'])->name('carrito');
    Route::post('/carrito/agregar/{producto}',   [CarritoController::class, 'agregar'])->name('carrito.agregar');
    Route::patch('/carrito/actualizar/{producto}', [CarritoController::class, 'actualizar'])->name('carrito.actualizar');
    Route::delete('/carrito/eliminar/{producto}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');
    Route::post('/carrito/pagar',                [CarritoController::class, 'pagar'])->name('carrito.pagar');
    Route::get('/pedidos',    [PedidoController::class, 'misPedidos'])->name('pedidos');
    Route::get('/perfil',     [UserController::class, 'perfil'])->name('perfil');
    Route::post('/perfil',    [UserController::class, 'actualizarPerfil'])->name('perfil.update');
});
