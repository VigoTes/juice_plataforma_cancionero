<?php

namespace App\Routers;


use App\Http\Controllers\controllername;
use App\Http\Middleware\RegistroFiltrosUsuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

class Routermodelname implements ModuleRouterInterface
{
  public static function RegisterRoutes()
  {

    Route::get('/routename/listar', [controllername::class, 'listar'])->name('routename.listar')->middleware(RegistroFiltrosUsuario::class);

    Route::get('/routename/crear', [controllername::class, 'crear'])->name('routename.crear');
    Route::get('/routename/editar/{id}', [controllername::class, 'editar'])->name('routename.editar');

    Route::post('/routename/guardar', [controllername::class, 'guardar'])->name('routename.guardar');
    Route::post('/routename/actualizar', [controllername::class, 'actualizar'])->name('routename.actualizar');

    {ruta_importar_generada}

    //esta ruta no se llama con el name
    Route::get('/routename/eliminar/{id}', [controllername::class, 'eliminar']);
    Route::get('/routename/exportar_excel', [controllername::class, 'exportar_excel'])->name('routename.exportar_excel');
  }
}
