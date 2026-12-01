<?php

namespace App\Utils;

/*
  Convierte los textos planos que se escriben en el panel (reseña, letra, créditos)
  en estructuras para las vistas. Desde el panel no se acepta HTML: todo se escapa
  antes de aplicar el formato mínimo de la reseña.
*/
class TextoCancion
{
  /*
    Reseña ("Sobre la canción"). Formato:
      - Párrafos separados por una línea en blanco.
      - "## Título" en su propia línea: subtítulo.
      - Líneas que empiezan con "- ": viñetas.
      - **texto**: negrita.
    El primer párrafo se destaca como entrada.
  */
  public static function resenaAHtml(?string $texto): string
  {
    $texto = static::normalizarSaltos($texto);
    if ($texto === '') {
      return '';
    }

    $html = [];
    $parrafo = [];
    $vinetas = [];
    $hay_parrafo_previo = false;

    $cerrarParrafo = function () use (&$parrafo, &$html, &$hay_parrafo_previo) {
      if (count($parrafo) === 0) return;
      $clase = $hay_parrafo_previo ? '' : ' class="sobre__entrada"';
      $html[] = "<p$clase>" . implode("<br>\n", $parrafo) . "</p>";
      $parrafo = [];
      $hay_parrafo_previo = true;
    };
    $cerrarVinetas = function () use (&$vinetas, &$html) {
      if (count($vinetas) === 0) return;
      $html[] = '<ul class="temas">' . implode('', array_map(fn($v) => "<li>$v</li>", $vinetas)) . '</ul>';
      $vinetas = [];
    };

    foreach (explode("\n", $texto) as $linea) {
      $linea = trim($linea);

      if ($linea === '') {
        $cerrarParrafo();
        $cerrarVinetas();
        continue;
      }

      if (str_starts_with($linea, '## ')) {
        $cerrarParrafo();
        $cerrarVinetas();
        $html[] = '<h3 class="sobre__subtitulo">' . static::enLinea(substr($linea, 3)) . '</h3>';
        // tras un subtítulo, el siguiente párrafo ya no es "entrada"
        $hay_parrafo_previo = true;
        continue;
      }

      if (str_starts_with($linea, '- ')) {
        $cerrarParrafo();
        $vinetas[] = static::enLinea(substr($linea, 2));
        continue;
      }

      $cerrarVinetas();
      $parrafo[] = static::enLinea($linea);
    }
    $cerrarParrafo();
    $cerrarVinetas();

    return implode("\n", $html);
  }

  /* Letra: estrofas separadas por línea en blanco → [ [línea, línea], [línea] ] */
  public static function aEstrofas(?string $texto): array
  {
    $texto = static::normalizarSaltos($texto);
    if ($texto === '') {
      return [];
    }

    $estrofas = preg_split("/\n\s*\n/", $texto);
    return array_values(array_map(fn($e) => array_map('rtrim', explode("\n", trim($e, "\n"))), $estrofas));
  }

  /* Créditos: una línea por dato "Etiqueta: Valor" → [ ['etiqueta' => .., 'valor' => ..] ] */
  public static function aCreditos(?string $texto): array
  {
    $texto = static::normalizarSaltos($texto);
    $creditos = [];
    foreach (explode("\n", $texto) as $linea) {
      $linea = trim($linea);
      if ($linea === '') continue;

      $pos = mb_strpos($linea, ':');
      if ($pos === false) {
        $creditos[] = ['etiqueta' => '', 'valor' => $linea];
      } else {
        $creditos[] = [
          'etiqueta' => trim(mb_substr($linea, 0, $pos)),
          'valor' => trim(mb_substr($linea, $pos + 1)),
        ];
      }
    }
    return $creditos;
  }

  /*
    Acordes: se escapan y las líneas que solo tienen acordes (ej: "DMaj7  Gm  A#",
    "Em (7mo traste)") se marcan con <span class="acorde"> para resaltarlas.
  */
  public static function acordesAHtml(?string $texto): string
  {
    $lineas = explode("\n", str_replace(["\r\n", "\r"], "\n", (string) $texto));
    $html = array_map(function ($linea) {
      $seguro = e($linea);
      return static::esLineaDeAcordes($linea) ? '<span class="acorde">' . $seguro . '</span>' : $seguro;
    }, $lineas);
    return implode("\n", $html);
  }

  public static function esLineaDeAcordes(string $linea): bool
  {
    $sin_notas = trim(preg_replace('/\([^)]*\)/u', ' ', $linea)); // quita "(7mo traste)"
    if ($sin_notas === '') {
      return false;
    }
    $acorde = '/^[A-G](#|b)?(maj|Maj|M|min|m|dim|aug|sus|add)?\d*(sus\d*|add\d*|b\d+|#\d+)*(\/[A-G](#|b)?)?$/';
    foreach (preg_split('/\s+/', $sin_notas) as $token) {
      if (!preg_match($acorde, $token) && !in_array($token, ['|', '-', 'x2', 'x3', 'x4'])) {
        return false;
      }
    }
    return true;
  }

  /* 225 → "3:45" */
  public static function formatoDuracion(?int $segundos): string
  {
    if (!$segundos || $segundos <= 0) {
      return '';
    }
    return intdiv($segundos, 60) . ':' . str_pad($segundos % 60, 2, '0', STR_PAD_LEFT);
  }

  public static function normalizarSaltos(?string $texto): string
  {
    return trim(str_replace(["\r\n", "\r"], "\n", (string) $texto));
  }

  /* Escapa y aplica **negrita** */
  private static function enLinea(string $texto): string
  {
    $seguro = e($texto);
    return preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $seguro);
  }
}
