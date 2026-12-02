<?php

namespace App\Utils;

/*
  Forma de onda de un MP3 para dibujarla en el reproductor público.
  Se guarda en version_cancion.onda como JSON: una lista de Puntos picos de 0 a 100.
  La calcula el navegador del panel al subir el MP3 (Web Audio); si no llega, se intenta con ffmpeg.
*/
class OndaAudio
{
  const Puntos = 200;

  /* Valida la onda que manda el formulario: devuelve el JSON limpio o null si no sirve */
  public static function limpiar(?string $json): ?string
  {
    if (!$json) {
      return null;
    }
    $picos = json_decode($json, true);
    if (!is_array($picos) || count($picos) < 10 || count($picos) > 1000) {
      return null;
    }
    $limpios = [];
    foreach ($picos as $pico) {
      if (!is_numeric($pico)) {
        return null;
      }
      $limpios[] = max(0, min(100, (int) round($pico)));
    }
    return json_encode($limpios);
  }

  /* Calcula la onda leyendo el audio con ffmpeg (si está instalado). Devuelve el JSON o null */
  public static function calcularConFfmpeg(string $ruta): ?string
  {
    if (!is_file($ruta)) {
      return null;
    }
    // Audio mono, 2000 muestras por segundo (así entra en memoria), enteros de 16 bits: suficiente para el dibujo
    $comando = 'ffmpeg -v error -i ' . escapeshellarg($ruta) . ' -ac 1 -ar 2000 -f s16le -';
    $proceso = @popen($comando, 'rb');
    if (!$proceso) {
      return null;
    }
    $datos = stream_get_contents($proceso);
    pclose($proceso);

    $total = intdiv(strlen((string) $datos), 2);
    if ($total < static::Puntos) {
      return null;
    }
    $muestras = unpack('s*', $datos);
    return json_encode(static::picos(array_values($muestras), 32768));
  }

  /* Reduce las muestras a Puntos picos normalizados de 0 a 100 (el más alto vale 100) */
  private static function picos(array $muestras, int $maximo): array
  {
    $total = count($muestras);
    $tramo = $total / static::Puntos;
    $picos = [];
    for ($i = 0; $i < static::Puntos; $i++) {
      $desde = (int) floor($i * $tramo);
      $hasta = min($total, (int) floor(($i + 1) * $tramo));
      // Raíz cuadrática media del tramo: se parece más a lo que muestra un DAW que el pico suelto
      $suma = 0;
      for ($j = $desde; $j < $hasta; $j++) {
        $suma += $muestras[$j] * $muestras[$j];
      }
      $n = max(1, $hasta - $desde);
      $picos[] = sqrt($suma / $n) / $maximo;
    }
    $mayor = max($picos) ?: 1;
    return array_map(fn($p) => (int) round($p / $mayor * 100), $picos);
  }
}
