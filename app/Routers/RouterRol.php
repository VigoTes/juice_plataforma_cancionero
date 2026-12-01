<?php

namespace App\Routers;


use App\Http\Controllers\RolController;
use App\Http\Middleware\RegistroFiltrosUsuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

class RouterRol implements ModuleRouterInterface
{
  public static function RegisterRoutes()
  {

    Route::get('/rol/listar', [RolController::class, 'listar'])->name('rol.listar')->middleware(RegistroFiltrosUsuario::class);

    Route::get('/rol/crear', [RolController::class, 'crear'])->name('rol.crear');
    Route::get('/rol/editar/{id}', [RolController::class, 'editar'])->name('rol.editar');

    Route::post('/rol/guardar', [RolController::class, 'guardar'])->name('rol.guardar');
    Route::post('/rol/actualizar', [RolController::class, 'actualizar'])->name('rol.actualizar');

    //esta ruta no se llama con el name
    Route::get('/rol/eliminar/{id}', [RolController::class, 'eliminar']);
    Route::get('/rol/exportar_excel', [RolController::class, 'exportar_excel'])->name('rol.exportar_excel');
  }
}
