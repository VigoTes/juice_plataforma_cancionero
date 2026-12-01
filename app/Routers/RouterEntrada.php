<?php

namespace App\Routers;


use App\Http\Controllers\EntradaController;
use App\Http\Middleware\RegistroFiltrosUsuario;
use Illuminate\Support\Facades\Route;

class RouterEntrada implements ModuleRouterInterface
{
  public static function RegisterRoutes()
  {

    Route::get('/entrada/listar', [EntradaController::class, 'listar'])->name('entrada.listar')->middleware(RegistroFiltrosUsuario::class);

    Route::get('/entrada/crear', [EntradaController::class, 'crear'])->name('entrada.crear');
    Route::get('/entrada/editar/{id}', [EntradaController::class, 'editar'])->name('entrada.editar');

    Route::post('/entrada/guardar', [EntradaController::class, 'guardar'])->name('entrada.guardar');
    Route::post('/entrada/actualizar', [EntradaController::class, 'actualizar'])->name('entrada.actualizar');

    //esta ruta no se llama con el name
    Route::get('/entrada/eliminar/{id}', [EntradaController::class, 'eliminar']);
    Route::get('/entrada/exportar_excel', [EntradaController::class, 'exportar_excel'])->name('entrada.exportar_excel');

    // En routes/web.php
    Route::post('/entrada/subir-imagen', [EntradaController::class, 'subirImagen'])->name('entrada.subirImagen');
    // Route::get('/entrada/ver/{slug}', [EntradaController::class, 'verEntrada'])->name('VerEntrada');

    Route::get('/entrada/{codEntrada}/foto/inv_form/{codFoto}', [EntradaController::class, 'inv_form_foto'])->name('entrada.foto.inv_form');
    Route::post('/entrada/{codEntrada}/foto/guardar', [EntradaController::class, 'guardarFoto'])->name('entrada.foto.guardar');
    Route::get('/entrada/{codEntrada}/foto/eliminar/{codFoto}', [EntradaController::class, 'eliminarFoto'])->name('entrada.foto.eliminar');
  }
}
