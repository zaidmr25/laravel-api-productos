<?php

use App\Http\Controllers\Api\MobileApiController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Versión 1 (v1)
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    // Endpoints públicos de productos (compatibilidad Postman / escuela)
    Route::get('/productos', [ProductoController::class, 'index']);
    Route::get('/productos/{id}', [ProductoController::class, 'show']);
    Route::post('/productos', [ProductoController::class, 'store']);
    Route::put('/productos/{id}', [ProductoController::class, 'update']);
    Route::delete('/productos/{id}', [ProductoController::class, 'destroy']);

    // Autenticación móvil (Sanctum) y categorías
    Route::post('/login', [MobileApiController::class, 'login']);
    Route::post('/register', [MobileApiController::class, 'register']);
    Route::get('/categorias', [MobileApiController::class, 'categorias']);

    // Rutas protegidas con token Bearer
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [MobileApiController::class, 'logout']);
        Route::get('/pedidos', [MobileApiController::class, 'pedidos']);
        Route::post('/pedidos', [MobileApiController::class, 'crearPedido']);
        Route::patch('/pedidos/{id}/estado', [MobileApiController::class, 'actualizarEstadoPedido']);
        Route::get('/perfil', [MobileApiController::class, 'perfil']);
        Route::put('/perfil', [MobileApiController::class, 'actualizarPerfil']);
    });
});
