<?php

namespace App\Utils;

use App\Utils\Debug;
use Illuminate\Support\Facades\DB;

class DniGapFinder
{
  /**
   * Encuentra los huecos en la secuencia de DNIs numéricos
   * Usa comparaciones lexicográficas para DNIs con ceros a la izquierda
   * 
   * @param int $batchSize Tamaño del lote para procesamiento (default: 100000)
   * @return array Array de huecos con formato [inicio_hueco, fin_hueco, tamaño]
   */
  public static function encontrarHuecos(int $batchSize = 10000): array
  {
    $huecos = [];
    $limite = 30 * 1000 * 1000;
    $offset = 0;
    $dniAnterior = null;

    // Procesar en lotes ordenados lexicográficamente
    while (true) {
      $lote = DB::connection('sqlite')
        ->table('persona')
        ->select('dni')
        ->where('fecha_nacimiento', '>=', '2010-01-01')
        ->orderBy('dni', 'asc') // Ordenamiento lexicográfico
        ->offset($offset)
        ->limit($batchSize)
        ->pluck('dni')
        ->toArray();

      // Si no hay más registros, terminamos
      if (empty($lote) || count($huecos) > $limite) {
        break;
      }

      foreach ($lote as $dni) {
        // Si es el primer DNI, solo guardarlo
        if ($dniAnterior === null) {
          $dniAnterior = $dni;
          continue;
        }

        // Calcular el siguiente DNI esperado después del anterior
        $dniEsperado = self::siguienteDni($dniAnterior);

        // Comparación lexicográfica: si el DNI actual es mayor que el esperado, hay hueco
        if (strcmp($dni, $dniEsperado) > 0) {
          $inicioHueco = $dniEsperado;
          $finHueco = self::anteriorDni($dni);

          $huecos[] = [
            'inicio_hueco' => $inicioHueco,
            'fin_hueco' => $finHueco,
            'tamaño' => self::calcularTamaño($inicioHueco, $finHueco)
          ];
        }

        $dniAnterior = $dni;
      }

      $offset += $batchSize;
      Debug::LogMessage("Procesados: " . number_format($offset) . " registros. Huecos encontrados: " . count($huecos));
    }

    Debug::LogMessage("Proceso completado. Total de huecos: " . count($huecos));

    return $huecos;
  }

  /**
   * Calcula el siguiente DNI manteniendo el formato (ceros a la izquierda)
   */
  private static function siguienteDni(string $dni): string
  {
    $longitud = strlen($dni);
    $numero = (int)$dni + 1;
    return str_pad((string)$numero, $longitud, '0', STR_PAD_LEFT);
  }

  /**
   * Calcula el DNI anterior manteniendo el formato (ceros a la izquierda)
   */
  private static function anteriorDni(string $dni): string
  {
    $longitud = strlen($dni);
    $numero = (int)$dni - 1;

    if ($numero < 0) {
      return str_repeat('0', $longitud);
    }

    return str_pad((string)$numero, $longitud, '0', STR_PAD_LEFT);
  }

  /**
   * Calcula el tamaño del hueco (cantidad de DNIs faltantes)
   */
  private static function calcularTamaño(string $inicio, string $fin): int
  {
    return (int)$fin - (int)$inicio + 1;
  }
}

// Ejemplo de uso:
// $huecos = DniGapFinder::encontrarHuecos(100000);
// 
// Resultado ejemplo:
// [
//     ['inicio_hueco' => '00000021', 'fin_hueco' => '00000029', 'tamaño' => 9],
//     ['inicio_hueco' => '00000150', 'fin_hueco' => '00000299', 'tamaño' => 150],
//     ['inicio_hueco' => '00012500', 'fin_hueco' => '00015000', 'tamaño' => 2501],
//     ...
// ]