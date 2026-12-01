<?php

namespace App\Utils;

use App\Debug;

use App\Models\ParametroSistema;
use Exception;

class ViewFormatter
{


  public function formatDinero($dinero)
  {
    return MaracUtils::FormatearDinero($dinero);
  }

  /* se le pasa de 0 a 100 */
  public function formatPorcentaje($numero, $multiplicar_por_100 = false)
  {

    $num = $numero;
    if ($multiplicar_por_100) {
      $num = $num * 100;
    }

    return number_format($num, 2) . "%";
  }

  public function secureTasa($numero, $divisor)
  {
    if ($divisor == 0) {
      return "0%";
    }

    return $this->formatPorcentaje($numero / $divisor, true);
  }

  public function limitarNumero2Decimales($numero)
  {
    return round($numero, 2);
  }

  public static function ParseIntBooleanToSiNo($valor)
  {
    if ($valor == 1 || $valor == "1") {
      return "SÍ";
    }
    return "NO";
  }
}
