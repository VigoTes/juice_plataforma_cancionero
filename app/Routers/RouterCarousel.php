<?php

namespace App\Routers;

use App\Http\Controllers\CarouselController;
use Illuminate\Support\Facades\Route;

class RouterCarousel
{
  public static function RegisterRoutes()
  {
    Route::prefix('carousel')->group(function () {
      Route::get('/listar', [CarouselController::class, 'listar'])->name('carousel.listar');
      Route::get('/crear', [CarouselController::class, 'crear'])->name('carousel.crear');
      Route::get('/editar/{id}', [CarouselController::class, 'editar'])->name('carousel.editar');
      Route::post('/guardar', [CarouselController::class, 'guardar'])->name('carousel.guardar');
      Route::post('/actualizar', [CarouselController::class, 'actualizar'])->name('carousel.actualizar');
      Route::get('/eliminar/{id}', [CarouselController::class, 'eliminar'])->name('carousel.eliminar');

      Route::get('/{codCarousel}/foto/inv_form/{codFoto}', [CarouselController::class, 'inv_form_foto'])->name('carousel.foto.inv_form');
      Route::post('/{codCarousel}/foto/guardar', [CarouselController::class, 'guardarFoto'])->name('carousel.foto.guardar');
      Route::get('/{codCarousel}/foto/eliminar/{codFoto}', [CarouselController::class, 'eliminarFoto'])->name('carousel.foto.eliminar');
    });
  }
}
