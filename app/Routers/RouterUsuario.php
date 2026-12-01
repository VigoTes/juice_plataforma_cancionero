<?php

namespace App\Routers;

use App\Http\Controllers\UsuarioController;
use App\Http\Middleware\RegistroFiltrosUsuario;
use Illuminate\Support\Facades\Route;

class RouterUsuario implements ModuleRouterInterface
{
  public static function RegisterRoutes()
  {
    Route::get('/usuario/listar', [UsuarioController::class, 'listar'])->name('usuario.listar')->middleware(RegistroFiltrosUsuario::class);

    Route::get('/usuario/crear', [UsuarioController::class, 'crear'])->name('usuario.crear');
    Route::get('/usuario/editar/{codUsuario}', [UsuarioController::class, 'editar'])->name('usuario.editar');

    Route::post('/usuario/guardar', [UsuarioController::class, 'guardar'])->name('usuario.guardar');
    Route::post('/usuario/actualizar', [UsuarioController::class, 'actualizar'])->name('usuario.Actualizar');

    Route::get('/usuario/{id}/cesar', [UsuarioController::class, 'cesar'])->name('usuario.cesar');
    Route::get('/usuario/{id}/reactivar', [UsuarioController::class, 'reactivar'])->name('usuario.reactivar');

    Route::get('/usuario/toggle_usuario_rol', [UsuarioController::class, 'toggle_usuario_rol'])->name('usuario.toggle_usuario_rol');

    Route::get('/usuario/activar_acceso_rapido/{codUsuario}', [UsuarioController::class, 'activar_acceso_rapido'])->name('usuario.activar_acceso_rapido');
    Route::get('/usuario/desactivar_acceso_rapido/{codUsuario}', [UsuarioController::class, 'desactivar_acceso_rapido'])->name('usuario.desactivar_acceso_rapido');
  }
}
