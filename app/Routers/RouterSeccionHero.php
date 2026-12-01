<?php

namespace App\Routers;

use App\Http\Controllers\SeccionHeroController;
use Illuminate\Support\Facades\Route;

class RouterSeccionHero
{
  public static function RegisterRoutes()
  {
    Route::prefix('seccion_hero')->group(function () {
      Route::get('/listar', [SeccionHeroController::class, 'listar'])->name('seccion_hero.listar');
      Route::get('/editar/{id}', [SeccionHeroController::class, 'editar'])->name('seccion_hero.editar');
      Route::post('/actualizar', [SeccionHeroController::class, 'actualizar'])->name('seccion_hero.actualizar');
    });
  }
}
