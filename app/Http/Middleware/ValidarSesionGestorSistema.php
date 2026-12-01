<?php

namespace App\Http\Middleware;

use App\Models\Usuario;
use Closure;

class ValidarSesionGestorSistema
{
  /**
   * Handle an incoming request.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  \Closure  $next
   * @return mixed
   */
  public function handle($request, Closure $next)
  {
    $logeado = Usuario::getUsuarioLogeado(false);

    if (!$logeado->esAdminSistema()) {
      return redirect()->route('user.home');
    }

    return $next($request);
  }
}
