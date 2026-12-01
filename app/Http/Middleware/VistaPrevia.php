<?php

namespace App\Http\Middleware;

use App\Models\Usuario;
use App\Utils\VistaPrevia as VistaPreviaUtil;
use Closure;

class VistaPrevia
{
  public function handle($request, Closure $next)
  {
    if ($request->has(VistaPreviaUtil::ParametroUrl)) {
      if ($request->query(VistaPreviaUtil::ParametroUrl) === '0') {
        VistaPreviaUtil::desactivar();
        return redirect($request->url());
      }

      if (Usuario::hayUsuarioLogeado()) {
        VistaPreviaUtil::activar();
      }
      return redirect($request->url());
    }

    $respuesta = $next($request);

    if (VistaPreviaUtil::estaActiva()) {
      $respuesta->headers->set('Cache-Control', 'no-store, private');
      $respuesta->headers->set('X-Robots-Tag', 'noindex, nofollow');
    }

    return $respuesta;
  }
}
