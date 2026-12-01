<?php

namespace App\Utils;

use App\Models\Usuario;
use Illuminate\Support\Facades\Session;

/*
  Modo vista previa del sitio público: muestra los borradores de las entradas en lugar de sus originales.
  Solo se activa para un administrador logeado, con ?vista_previa=1 (se recuerda en sesión) y se sale con ?vista_previa=0.
*/
class VistaPrevia
{
  const ParametroUrl = 'vista_previa';
  const LlaveSesion = 'vista_previa_activa';

  public static function estaActiva(): bool
  {
    return Usuario::hayUsuarioLogeado() && Session::get(static::LlaveSesion, false) === true;
  }

  public static function activar(): void
  {
    Session::put(static::LlaveSesion, true);
  }

  public static function desactivar(): void
  {
    Session::forget(static::LlaveSesion);
  }
}
