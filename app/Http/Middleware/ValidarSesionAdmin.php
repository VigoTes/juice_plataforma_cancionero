<?php

namespace App\Http\Middleware;

use App\Models\Usuario;
use Closure;

class ValidarSesionAdmin
{
  public function handle($request, Closure $next)
  {
    if (!Usuario::hayUsuarioLogeado()) {
      return redirect()->route('user.ver_login');
    }

    try {
        $usuario = Usuario::getUsuarioLogeado();
    } catch (\Exception $e) {
        return redirect()->route('user.ver_login')->withErrors(['email' => 'Por favor, inicie sesión con una cuenta de administrador.']);
    }

    if ($usuario->estaActivo()) {
      return $next($request);
    }

    return redirect()->route('user.ver_login')->withErrors(['email' => 'No tienes permisos para acceder al panel de administración.']);
  }
}
