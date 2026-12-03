<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\SesionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [SesionController::class, 'create'])
        ->name('login');
    Route::post('/login', [SesionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => view('inicio'))->name('inicio');
    Route::post('/logout', [SesionController::class, 'destroy'])
        ->name('logout');

    // Solo administrador
    Route::middleware('rol:admin')->group(function () {
        Route::resource('productos', ProductoController::class)
            ->only(['create', 'store', 'edit', 'update', 'destroy']);

        Route::resource('categorias', CategoriaController::class)
            ->except(['destroy']);
        Route::patch('categorias/{categoria}/estado',
            [CategoriaController::class, 'cambiarEstado'])
            ->name('categorias.estado');

        Route::resource('usuarios', UsuarioController::class)
            ->parameters(['usuarios' => 'usuario'])
            ->except(['show']);
    });

    // Cualquier usuario autenticado (va al final)
    Route::resource('productos', ProductoController::class)
        ->only(['index', 'show']);

    // Cualquier usuario autenticado (va al final)
    Route::resource('productos', ProductoController::class)
        ->only(['index', 'show']);
});