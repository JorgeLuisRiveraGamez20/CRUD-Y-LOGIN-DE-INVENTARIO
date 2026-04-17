<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ControladorGeneral;

// Rutas para iniciar sesion
Route::get('/', [ControladorGeneral::class, 'iniciar_sesion'])->name('iniciar_sesion');
Route::post('/inicio_sesion', [ControladorGeneral::class, 'inicio_sesion'])->name('inicio_sesion');

// Ruta para registrarse
Route::get('/registrar', [ControladorGeneral::class, 'registrar'])->name('registrar');
Route::post('/registro', [ControladorGeneral::class, 'registro'])->name('registro');

// Ruta para el index
Route::get('/index', [ControladorGeneral::class, 'index'])->name('index');

// Ruta para agregar inventario
Route::post('/agregar_producto', [ControladorGeneral::class, 'agregar_producto'])->name('agregar_producto');

// Ruta para ver productos
Route::get('/leer_productos', [ControladorGeneral::class, 'leer_productos'])->name('leer_productos');

// Rutas para modificar producto
Route::get('/producto/{id}/editar', [ControladorGeneral::class, 'modificar_producto'])->name('modificar_producto');
Route::put('/producto/{id}', [ControladorGeneral::class, 'producto_modificado'])->name('producto_modificado');

// Ruta para eliminar producto
Route::delete('/eliminar_producto/{id}/eliminar', [ControladorGeneral::class, 'eliminar_producto'])->name('eliminar_producto');