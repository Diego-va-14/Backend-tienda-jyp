<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProfileController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Aquí se definen todas las rutas para la API REST de la tienda.
| Base URL: /api
|
*/

// Ruta de prueba para verificar autenticación
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum')->name('user.show');

// ========== AUTENTICACIÓN (Público) ==========
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->name('auth.register');
    Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
    Route::post('/logout', [AuthController::class, 'logout'])
        ->middleware('auth:sanctum')
        ->name('auth.logout');
});

// ========== PERFIL (Autenticado) ==========
Route::prefix('profile')->middleware('auth:sanctum')->group(function () {
    Route::get('/', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/change-password', [ProfileController::class, 'changePassword'])->name('profile.change-password');
});

// ========== ÓRDENES (Autenticado) ==========
Route::get('/orders', [ProfileController::class, 'myOrders'])->middleware('auth:sanctum')->name('orders.my');
Route::apiResource('orders', OrderController::class);

// ========== PRODUCTOS (Público - Lectura, Autenticado - Escritura) ==========
Route::apiResource('products', ProductController::class);

// ========== CATEGORÍAS (Público - Lectura, Autenticado - Escritura) ==========
Route::apiResource('categories', CategoryController::class);

