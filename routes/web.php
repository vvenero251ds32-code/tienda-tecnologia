<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SesionController;

Route::get('/login', [SesionController::class, 'create'])->name('login');
Route::post('/login', [SesionController::class, 'store'])->name('login.store');
Route::post('/logout', [SesionController::class, 'destroy'])->name('logout');

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::resource('productos', ProductoController::class);

Route::resource('categorias', CategoriaController::class)
    ->except(['destroy']);

Route::patch('categorias/{categoria}/estado', [CategoriaController::class, 'cambiarEstado'])
    ->name('categorias.estado');