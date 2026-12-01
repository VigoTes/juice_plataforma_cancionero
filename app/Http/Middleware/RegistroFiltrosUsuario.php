<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\FiltroUsuario;

class RegistroFiltrosUsuario
{
  /**
   * Handle an incoming request.
   *
   * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
   */
  public function handle(Request $request, Closure $next)
  {
    // Ignorar peticiones que no sean GET o que no tengan nombre de ruta
    if (!$request->isMethod('get') || !$request->route()?->getName()) {
      return $next($request);
    }

    // Consultar modelo
    $urlRedireccion = FiltroUsuario::evaluarEstadoFiltros($request);


    if ($urlRedireccion) {
      session()->reflash(); // Mantiene todos los datos flash un ciclo más
      return redirect($urlRedireccion);
    }

    return $next($request);
  }
}
