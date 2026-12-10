<?php

use App\Http\Controllers\Admin\PanelController;
use App\Http\Controllers\Admin\ProductoController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\CuentaController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\TemaController;
use Illuminate\Support\Facades\Route;

// Las rutas solo enlazan una dirección con un controlador: no contienen lógica.

// Catálogo y tema
Route::get('/', [CatalogoController::class, 'index'])->name('catalogo');
Route::get('/agotados', [CatalogoController::class, 'agotados'])->name('agotados');
Route::get('/tema/{valor}', [TemaController::class, 'cambiar'])->name('tema');

// Carrito
Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito');
Route::post('/carrito/anadir', [CarritoController::class, 'anadir'])->name('carrito.anadir');
Route::post('/carrito/vaciar', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');

// Autenticación
Route::get('/login', [LoginController::class, 'mostrar'])->name('login');
Route::post('/login', [LoginController::class, 'entrar'])->name('login.entrar');
Route::post('/logout', [LoginController::class, 'salir'])->name('logout');

Route::get('/cuenta', [CuentaController::class, 'index'])
    ->middleware('role:admin,customer')->name('cuenta');

// Zona de administración: solo rol admin
Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
    Route::get('/', [PanelController::class, 'index'])->name('panel');
    Route::resource('productos', ProductoController::class)->except(['show']);
});
