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

    Route::get('/routename/listar', [controllername::class, 'Listar'])->name('routename.listar')->middleware(RegistroFiltrosUsuario::class);
    Route::get('/routename/Inv_Listar', [controllername::class, 'Inv_Listar'])->name('routename.inv_listar');

    Route::get('/routename/inv_form/{primarykeyname}', [controllername::class, 'inv_form'])->name('routename.inv_form');
    Route::post('/routename/GuardarActualizar', [controllername::class, 'GuardarActualizar'])->name('routename.GuardarActualizar');
    Route::get('/routename/eliminar/{primarykeyname}', [controllername::class, 'Eliminar']);
  }
}
