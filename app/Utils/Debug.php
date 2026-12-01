<?php

namespace App\Utils;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class Debug
{
  //ESTE NO ES UN MODELO, ES UNA CLASE PARA PRINTEAR MSJS BACANES EN LA CONSOLA

  public static function rellernarCerosIzq($numero, $nDigitos)
  {
    return str_pad($numero, $nDigitos, "0", STR_PAD_LEFT);
  }


  public static function abreviar($cadena, $limiteCaracteres)
  {

    // Si la longitud es mayor que el límite...
    if (strlen($cadena) > $limiteCaracteres) {
      // Entonces corta la cadena y ponle el sufijo
      return substr($cadena, 0, $limiteCaracteres) . '...';
    }

    // Si no, entonces devuelve la cadena normal
    return $cadena;
  }

  public static function mensajeError($claseDondeOcurrio, $mensajeDeError)
  {
    error_log('********************************************

            HA OCURRIDO UN ERROR EN : ' . $claseDondeOcurrio . '

            MENSAJE DE ERROR:

            ' . $mensajeDeError . '


        ***************************************************************
        ');
  }

  public static function mensajeSimple($msj)
  {
    error_log('********************************************
            MENSAJE SIMPLE:

            ' . $msj . '


        ***************************************************************
        ');
  }

  public static function contenidoEnJS($cont)
  {
    return $cont . ' <script> x = ' . $cont . ' </script>';
  }



  public static function LogMessage($msg, $msj2 = null)
  {
    return self::Logear($msg, 'maraclog', $msj2);
  }

  public static function LogMessagePersonaJuridica($msg, $msj2 = null)
  {
    return self::Logear($msg, 'procesamiento_pj', $msj2);
  }

  public static function LogMessageVisionAi($msg, $msj2 = null)
  {
    return self::Logear($msg, 'vision_ai', $msj2);
  }

  public static function Logear($msg, string $canal, $msj2 = null)
  {
    if ($msg instanceof \BackedEnum) {
      $msg = '[Enum] ' . get_class($msg) . '::' . $msg->name . ' = "' . $msg->value . '"';
    } elseif (gettype($msg) == 'array') {
      $msg = json_encode($msg, JSON_PRETTY_PRINT);
    } elseif (gettype($msg) == 'bool') {
      $msg = $msg ? "true" : "false";
    }

    if ($msj2) {
      if ($msj2 instanceof \BackedEnum) {
        $msj2 = '[Enum] ' . get_class($msj2) . '::' . $msj2->name . ' = "' . $msj2->value . '"';
      } elseif (gettype($msj2) == 'array' || gettype($msj2) == 'object') {
        $msj2 = json_encode($msj2, JSON_PRETTY_PRINT);
      }
    }

    $segundo_msj = $msj2 ? ": " . $msj2 : "";

    Log::channel($canal)->info($msg . $segundo_msj);
  }

  public static function ConvertirAStringParaDebug($var)
  {
    if (gettype($var) == 'string') {
      return $var;
    }


    if (gettype($var) == 'array') {
      return json_encode($var, JSON_PRETTY_PRINT);
    }

    if ($var) {
      if (gettype($var) == 'array' || gettype($var) == 'object') {
        return json_encode($var, JSON_PRETTY_PRINT);
      }
    }

    if (gettype($var) == 'bool') {
      if ($var) {
        return "true";
      } else {
        return  "false";
      }
    }
  }
}
