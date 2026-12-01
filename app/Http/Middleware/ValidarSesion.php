<?php

namespace App\Http\Middleware;

use App\Debug;
use App\Models\Usuario;
use Closure;

class ValidarSesion
{

  public function handle($request, Closure $next)
  {

    if (!Usuario::hayUsuarioLogeado()) {
      return redirect()->route('user.ver_login');
    }

    return $next($request);
  }
}
