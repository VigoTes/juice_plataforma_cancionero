<?php

namespace App\Exceptions;

use App\Models\ErrorSistema;
use Exception;

/*
  Error de datos ingresados por el usuario (ej: "El MP3 pesa más de 20 MB").
  Su mensaje se muestra tal cual en el panel, sin registrarlo como error del sistema.
*/
class ErrorValidacion extends Exception
{
  /* Mensaje para mostrar: el propio si es de validación; si no, se registra y se da el código de error */
  public static function mensajeParaUsuario(\Throwable $th): string
  {
    if ($th instanceof ErrorValidacion) {
      return $th->getMessage();
    }
    return ErrorSistema::RegistrarErrorObtenerMensaje($th);
  }
}
