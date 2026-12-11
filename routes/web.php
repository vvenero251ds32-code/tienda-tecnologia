<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\SesionController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\DireccionController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\ResenaController;
use App\Http\Controllers\RegistroController;

// Público: accesible para visitantes y usuarios autenticados
Route::get('/', fn () => view('inicio'))->name('inicio');

// Solo para quien NO ha iniciado sesión (Visitante)
Route::middleware('guest')->group(function () {
    Route::get('/login', [SesionController::class, 'create'])
        ->name('login');
    Route::post('/login', [SesionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
    
    Route::get('/registro', [RegistroController::class, 'create'])
        ->name('registro.create');
    Route::post('/registro', [RegistroController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('registro.store');
});

// Solo para quien SÍ inició sesión
Route::middleware('auth')->group(function () {
    Route::post('/logout', [SesionController::class, 'destroy'])
        ->name('logout');

    Route::get('/pedidos', [PedidoController::class, 'index'])
        ->name('pedidos.index');
    Route::get('/pedidos/{pedido}', [PedidoController::class, 'show'])
        ->whereNumber('pedido')
        ->name('pedidos.show');

    Route::delete('/resenas/{resena}', [ResenaController::class, 'destroy'])
        ->name('resenas.destroy');

    // Solo administrador
    Route::middleware('rol:admin')->group(function () {
        Route::resource('productos', ProductoController::class)
            ->only(['create', 'store', 'edit', 'update', 'destroy']);

        Route::resource('categorias', CategoriaController::class)
            ->except(['destroy']);
        Route::patch('categorias/{categoria}/estado',
            [CategoriaController::class, 'cambiarEstado'])
            ->name('categorias.estado');

        Route::resource('marcas', MarcaController::class)
            ->except(['destroy']);
        Route::patch('marcas/{marca}/estado',
            [MarcaController::class, 'cambiarEstado'])
            ->name('marcas.estado');

        Route::resource('usuarios', UsuarioController::class)
            ->parameters(['usuarios' => 'usuario'])
            ->except(['show']);

        Route::patch('/pedidos/{pedido}/estado', [PedidoController::class, 'actualizarEstado'])
            ->name('pedidos.estado');
        
        Route::patch('/pagos/{pago}/validar', [PagoController::class, 'validar'])
            ->name('pagos.validar');
    });

    // Solo cliente
    Route::middleware('rol:cliente')->group(function () {
        Route::get('/carrito', [CarritoController::class, 'index'])
            ->name('carrito.index');
        Route::post('/carrito/agregar/{producto}', [CarritoController::class, 'agregar'])
            ->name('carrito.agregar');
        Route::patch('/carrito/items/{detalle}', [CarritoController::class, 'actualizar'])
            ->name('carrito.actualizar');
        Route::delete('/carrito/items/{detalle}', [CarritoController::class, 'eliminar'])
            ->name('carrito.eliminar');
        Route::delete('/carrito', [CarritoController::class, 'vaciar'])
            ->name('carrito.vaciar');

        Route::resource('direcciones', DireccionController::class)
            ->parameters(['direcciones' => 'direccion'])
            ->except(['show']);
        Route::patch('/direcciones/{direccion}/principal',
            [DireccionController::class, 'marcarPrincipal'])
            ->name('direcciones.principal');

        Route::get('/pedidos/crear', [PedidoController::class, 'create'])
            ->name('pedidos.create');
        Route::post('/pedidos', [PedidoController::class, 'store'])
            ->name('pedidos.store');

        Route::post('/pedidos/{pedido}/pagos', [PagoController::class, 'store'])
            ->name('pagos.store');

        Route::post('/productos/{producto}/resenas', [ResenaController::class, 'store'])
            ->name('resenas.store');
    });
});

// Lectura pública de catálogo (va al final para no interceptar /productos/create)
Route::resource('productos', ProductoController::class)
    ->only(['index', 'show']);