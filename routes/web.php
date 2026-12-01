<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::resource('productos', ProductoController::class);

Route::resource('categorias', CategoriaController::class)
    ->except(['destroy']);

Route::patch('categorias/{categoria}/estado', [CategoriaController::class, 'cambiarEstado'])
    ->name('categorias.estado');