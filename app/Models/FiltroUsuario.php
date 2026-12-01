<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FiltroUsuario extends MaracModel
{
  protected $table = 'filtro_usuario';
  protected $primaryKey = 'codFiltro';
  public $timestamps = false;

  protected $fillable = [
    'codUsuario',
    'ruta_listado',
    'filtros'
  ];

  /**
   * Evalúa la URL actual y la BD para decidir si se debe hacer una redirección
   * Devuelve string (URL) o null
   */
  public static function evaluarEstadoFiltros($request)
  {
    $usuario = Usuario::getUsuarioLogeado();
    $ruta = $request->route()->getName();
    $query = $request->getQueryString();

    // Caso 1: El usuario hizo clic en "Limpiar Filtros"
    if ($request->has('limpiar_filtros')) {
      static::where('codUsuario', $usuario->codUsuario)
        ->where('ruta_listado', $ruta)
        ->delete();

      return route($ruta);
    }

    // Caso 2: Hay filtros en la URL, entonces se guardan
    if (!empty($query)) {
      static::updateOrCreate(
        ['codUsuario' => $usuario->codUsuario, 'ruta_listado' => $ruta],
        ['filtros' => $query]
      );
      return null;
    }

    // Caso 3: URL sin filtros, buscamos en BD si el usuario tiene filtros guardados
    $guardado = static::where('codUsuario', $usuario->codUsuario)
      ->where('ruta_listado', $ruta)
      ->first();

    if ($guardado && !empty($guardado->filtros)) {
      return $request->url() . '?' . $guardado->filtros;
    }

    return null;
  }
}
