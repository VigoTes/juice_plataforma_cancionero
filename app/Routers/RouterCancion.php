<?php

namespace App\Routers;

use App\Http\Controllers\CancionController;
use Illuminate\Support\Facades\Route;

class RouterCancion implements ModuleRouterInterface
{
  public static function RegisterRoutes()
  {
    Route::get('/cancion/listar', [CancionController::class, 'listar'])->name('cancion.listar');

    Route::get('/cancion/crear', [CancionController::class, 'crear'])->name('cancion.crear');
    Route::get('/cancion/editar/{id}', [CancionController::class, 'editar'])->name('cancion.editar');

    Route::post('/cancion/guardar', [CancionController::class, 'guardar'])->name('cancion.guardar');
    Route::post('/cancion/actualizar', [CancionController::class, 'actualizar'])->name('cancion.actualizar');

    //esta ruta no se llama con el name
    Route::get('/cancion/eliminar/{id}', [CancionController::class, 'eliminar']);
    Route::get('/cancion/{codCancion}/quitar_portada', [CancionController::class, 'quitar_portada'])->name('cancion.quitar_portada');

    /* Versiones (MP3) de una canción */
    Route::get('/cancion/{codCancion}/version/crear', [CancionController::class, 'crear_version'])->name('cancion.version.crear');
    Route::get('/cancion/{codCancion}/version/editar/{codVersion}', [CancionController::class, 'editar_version'])->name('cancion.version.editar');
    Route::post('/cancion/{codCancion}/version/guardar', [CancionController::class, 'guardar_version'])->name('cancion.version.guardar');
    Route::post('/cancion/{codCancion}/version/actualizar', [CancionController::class, 'actualizar_version'])->name('cancion.version.actualizar');
    Route::get('/cancion/{codCancion}/version/marcar_principal/{codVersion}', [CancionController::class, 'marcar_principal_version'])->name('cancion.version.marcar_principal');
    Route::get('/cancion/{codCancion}/version/cambiar_visible/{codVersion}', [CancionController::class, 'cambiar_visible_version'])->name('cancion.version.cambiar_visible');
    //esta ruta no se llama con el name
    Route::get('/cancion/{codCancion}/version/eliminar/{codVersion}', [CancionController::class, 'eliminar_version']);
  }
}
