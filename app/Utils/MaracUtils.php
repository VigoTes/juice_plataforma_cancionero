<?php

namespace App\Utils;

use App\Utils\Debug;
use App\DetalleActividad;
use App\Models\ParametroSistema;
use DateTime;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class MaracUtils
{


  public static function GenerarCadenaAleatoria($longitud)
  {
    // Caracteres permitidos (solo letras mayúsculas y números)
    $caracteres = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $cadenaAleatoria = '';

    // Obtener la longitud de la cadena de caracteres
    $max = strlen($caracteres) - 1;

    // Generar la cadena aleatoria
    for ($i = 0; $i < $longitud; $i++) {
      $cadenaAleatoria .= $caracteres[rand(0, $max)];
    }

    return $cadenaAleatoria;
  }

  public static function rellernarCerosIzq($numero, $nDigitos)
  {
    return str_pad($numero, $nDigitos, "0", STR_PAD_LEFT);
  }

  public static function FormatearDinero(float $numero)
  {
    return number_format($numero, 2, ".", ",");
  }
  public static function getIpActualRequest()
  {

    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
      return $_SERVER['HTTP_CLIENT_IP'];
    } else if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
      return $_SERVER['HTTP_X_FORWARDED_FOR'];
    }

    return $_SERVER['REMOTE_ADDR'];
  }
  public static function ValidarExistenciaVariable($variable_name)
  {
    if (!isset($variable_name)) {
      throw new Exception("Se necesita definir la variable $variable_name");
    }
  }

  /* retorna array con nombres de los archivos */
  public static function LeerCarpeta(string $ruta_carpeta)
  {

    $real_path = realpath($ruta_carpeta);
    if (!$real_path) {
      throw new Exception("No existe la ruta $ruta_carpeta");
    }

    $archivos = scandir($real_path);

    $array_final = [];
    foreach ($archivos as $filename) {
      if ($filename != ".." && $filename != ".") {
        $array_final[] = $filename;
      }
    }

    return $array_final;
  }


  const Prioridad_Baja = 1;
  const Prioridad_Media = 2;
  const Prioridad_Alta = 3;

  const Prioridades = [
    1 => "BAJA",
    2 => "MEDIA",
    3 => "ALTA"
  ];

  const PrioridadesDefinicion = [
    1 => "Fecha límite mayor o igual a 3 días hábiles",
    2 => "Fecha límite igual a 2 días hábiles",
    3 => "Fecha límite menor o igual a 1 día habil "
  ];

  const PrioridadesParaFiltro = [
    [
      "label" => "BAJA",
      "value" => 1,
    ],
    [
      "label" => "MEDIA",
      "value" => 2,
    ],
    [
      "label" => "ALTA",
      "value" => 3,
    ]
  ];


  public static function CalcularPrioridadArtificial(string $fecha_inicio, string $fecha_fin)
  {
    $cantidad_dias = static::CalcularCantidadDiasLaborablesEntreDosFechas($fecha_inicio, $fecha_fin);
    return static::GetPrioridadSegunDias($cantidad_dias);
  }

  public static function CalcularPrioridad(string $fecha_fin)
  {
    $cantidad_dias = static::CalcularCantidadDiasLaborablesHastaFecha($fecha_fin);
    return static::GetPrioridadSegunDias($cantidad_dias);
  }


  /* 
    BAJA mayor o igual a 3 (3,4,5...)
    MEDIA igual a 2 dias habiles (2)
    ALTA igual o menor a 1 DIAS HABILES (1)
   
  */
  public static function GetPrioridadSegunDias(int $cantidad_dias)
  {
    if ($cantidad_dias >= 3) {
      return static::Prioridad_Baja; //baja 
    }

    //pasan los menores iguales a 2 
    if ($cantidad_dias == 2) {
      return static::Prioridad_Media;
    }

    if ($cantidad_dias <= 1) {
      return static::Prioridad_Alta;
    }
  }



  public static function GetDefinicionPrioridad(int $prioridad)
  {
    return static::PrioridadesDefinicion[$prioridad];
  }


  /* 
  transforma el on en 1 o 0
  */
  public static function ParseCheckboxValueToInt($value)
  {
    if ($value == "on") {
      return 1;
    }
    return 0;
  }


  public static function RecortarString(string $cadena, int $limiteCaracteres)
  {

    // Si la longitud es mayor que el límite...
    if (strlen($cadena) > $limiteCaracteres) {
      // Entonces corta la cadena y ponle el sufijo
      return substr($cadena, 0, $limiteCaracteres) . '...';
    }

    // Si no, entonces devuelve la cadena normal
    return $cadena;
  }





  const Dia_Sabado = "Saturday";
  const Dia_Domingo = "Sunday";
  /* 
  Le entran dos fechas
  y sale cuantos dias laborables hay entre esas dos fechas ()
  EJEMPLO
  Entra Jueves 20/06/2024 y Martes 25/06/2024
  se cuenta Viernes, Lunes
  return 3
  */
  public static function CalcularCantidadDiasLaborablesEntreDosFechas(string $fecha_inicio, string $fecha_fin): string
  {

    if ($fecha_inicio >= $fecha_fin) {
      return 0;
    }

    $dias_habiles_pasados = 0;
    $fecha_iterada = $fecha_inicio;
    $fechas_no_laborables = [];
    while ($fecha_iterada != $fecha_fin) {
      $fecha_iterada = date('Y-m-d', strtotime($fecha_iterada . ' + 1 days'));
      $dia_semana = date("l", strtotime($fecha_iterada));
      $es_dia_no_laboral = ($dia_semana == static::Dia_Domingo) || ($dia_semana == static::Dia_Sabado) || in_array($fecha_iterada, $fechas_no_laborables);

      if ($es_dia_no_laboral) {
        //no hacemos nada pq lo skipeamos, no cuenta
      } else {
        if ($fecha_iterada != $fecha_fin) { //verificamos que no sea la ultima fecha pq no la debemos tomar en cuenta
          //lo contamos en nuestro contador de dias laborables
          $dias_habiles_pasados++;
        }
      }
    }

    Debug::LogMessage("dif dias laborables entre $fecha_inicio hasta $fecha_fin ======== $dias_habiles_pasados");
    return $dias_habiles_pasados;
  }


  public static function CalcularCantidadDiasLaborablesHastaFecha(string $fecha_fin)
  {
    $fecha_inicio = date("Y-m-d");
    return static::CalcularCantidadDiasLaborablesEntreDosFechas($fecha_inicio, $fecha_fin);
  }

  public static function CalcularCantidadDiasLaborablesDesdeFechaXHastaHoy(string $fecha_inicio)
  {
    $fecha_fin = date("Y-m-d");
    return static::CalcularCantidadDiasLaborablesEntreDosFechas($fecha_inicio, $fecha_fin);
  }

  /* 
  https://stackoverflow.com/questions/32624838/read-date-format-in-php-excel

  entra int
  sale fecha en formato 2020-12-31
  */
  public static function parseExcelIntToDate(int $excel_date)
  {

    $unix_date = ($excel_date - 25569) * 86400;
    $excel_date = 25569 + ($unix_date / 86400);
    $unix_date = ($excel_date - 25569) * 86400;
    $parsed = gmdate("Y-m-d", $unix_date);
    return $parsed;
  }


  public static function RedirectRouteError(string $msj)
  {
    return redirect()->route('error', ['msj' => $msj]);
  }

  public static function ActivarDescargaExcelSegunParametro(string $filename)
  {
    $descargarExcel = ParametroSistema::exportacionExcelActivada();
    if ($descargarExcel) {

      header('Pragma: public');
      header('Expires: 0');

      header('Content-type: application/vnd.ms-excel');
      header("Content-Disposition: attachment; filename=$filename");
      header('Pragma: no-cache');
    }
  }

  public static function recortarCadena($cadena, $limiteCaracteres)
  {

    // Si la longitud es mayor que el límite...
    if (strlen($cadena) > $limiteCaracteres) {
      // Entonces corta la cadena y ponle el sufijo
      return substr($cadena, 0, $limiteCaracteres);
    }

    // Si no, entonces devuelve la cadena normal
    return $cadena;
  }

  public static function SepararLetrasNumeros(string $input): array
  {
    $numbers = '';
    $text = '';

    for ($i = 0; $i < strlen($input); $i++) {
      if (is_numeric($input[$i])) {
        $numbers .= $input[$i];
      } else {
        $text .= $input[$i];
      }
    }

    return [
      'numbers' => $numbers,
      'text' => $text
    ];
  }

  /* Esto es solo para que se diferencien cuales son del mismo
  Elegiré colores claros (cercanos al 255,255,255 )
  el color se basará en el semilla1 y el semilla2
  */

  const BaseColorPastel = 200;

  public static function generarColorFondo(int $semilla1, int $semilla2)
  {
    $base_color = static::BaseColorPastel;
    $variabilidad = 255 - static::BaseColorPastel;

    //normalizamos a 100 maximo porque será un exponencial
    $semilla1 = fmod($semilla1, 50);

    $valorR = pow($semilla2 + 1, $semilla1) + 3 * $semilla1 - $semilla2;
    $valorG = pow($semilla2 + 3, $semilla1) + 4 * $semilla2 + 2 * $semilla1;
    $valorB = pow($semilla2 + 5, $semilla1) + 5 * $semilla1 - 2 * $semilla2;

    /* Normalizamos los valores para que sean menores a 128 */
    $R = $base_color + fmod($valorR, $variabilidad);
    $G = $base_color + fmod($valorG, $variabilidad);
    $B = $base_color + fmod($valorB, $variabilidad);

    return "rgb($R,$G,$B)";
  }


  /**
   * Reemplaza guiones bajos "_" (y opcionalmente guiones medios "-")
   * por espacios si existe una secuencia de más de $n caracteres seguidos
   * sin espacios en el nombre (sin extensión).
   *
   * Ejemplo:
   *  Input:  "PRECIOS_COMISIONES_Y_GANANCIAS_PROPUESTA_FINAL.xlsx"
   *  Call:   normalizar("...xlsx", 15)
   *  Output: "PRECIOS COMISIONES Y GANANCIAS PROPUESTA FINAL.xlsx"
   *
   * @param string $filename       Nombre de archivo completo.
   * @param int    $n              Umbral: "más de n" caracteres seguidos sin espacios.
   * @param bool   $replaceHyphen  Si true también reemplaza '-' por espacios.
   * @return string                Nombre transformado o el original si no aplica.
   */
  public static function NormalizarFilename(string $filename, int $n = 15, bool $replaceHyphen = false): string
  {
    if ($filename === '') {
      return $filename;
    }

    $extension = pathinfo($filename, PATHINFO_EXTENSION);
    $nombre    = pathinfo($filename, PATHINFO_FILENAME);

    // Si existe una secuencia de más de $n caracteres sin espacios, hacemos el reemplazo.
    // "Más de n" -> usar {n+1,}
    if (preg_match('/\S{' . ($n + 1) . ',}/u', $nombre)) {
      $busqueda = ['_'];
      if ($replaceHyphen) {
        $busqueda[] = '-';
      }

      $nuevo = str_replace($busqueda, ' ', $nombre);
      // Normalizar múltiples espacios y trim
      $nuevo = preg_replace('/\s+/u', ' ', trim($nuevo));

      return $extension !== '' ? $nuevo . '.' . $extension : $nuevo;
    }

    // Si no hay bloques largos, devolver original
    return $filename;
  }


  /**
   * Obtiene el MIME type del archivo
   */
  public static function obtenerMimeType(string $path): string
  {
    $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

    $mimeTypes = [
      'jpg' => 'image/jpeg',
      'jpeg' => 'image/jpeg',
      'png' => 'image/png',
      'gif' => 'image/gif',
      'webp' => 'image/webp',
      'pdf' => 'application/pdf',
    ];

    return $mimeTypes[$extension] ?? 'image/jpeg';
  }

  /**
   * Obtiene la versión (hash) para los componentes CSS dinámicos
   * No dura ni 1ms esta funcion
   */
  public static function getComponentsCssVersion(): string
  {
    $mixerFile = resource_path('views/CSS/mixer_css.blade.php');
    $files = array_merge([$mixerFile], self::getIncludedViewFiles($mixerFile));
    return self::hashFiles($files);
  }

  /**
   * Obtiene la versión (hash) para los componentes JS dinámicos
   * No dura ni 1ms esta funcion
   */
  public static function getComponentsJsVersion(): string
  {
    $mixerFile = resource_path('views/CSS/mixer_javascript.blade.php');
    $files = array_merge([$mixerFile], self::getIncludedViewFiles($mixerFile));
    return self::hashFiles($files);
  }

  /**
   * Genera un hash combinado de los archivos dados
   */
  private static function hashFiles(array $files): string
  {

    $combinedHash = '';
    foreach ($files as $file) {
      if (file_exists($file)) {
        $combinedHash .= md5_file($file);
      }
    }
    return md5($combinedHash);
  }

  /**
   * Obtiene los archivos físicos de las vistas incluidas en un archivo Blade
   */
  private static function getIncludedViewFiles(string $bladeFile): array
  {
    if (!file_exists($bladeFile)) {
      return [];
    }
    $content = file_get_contents($bladeFile);
    $pattern = '/@include\s*\(\s*[\'"]([^\'"]+)[\'"]/';
    preg_match_all($pattern, $content, $matches);
    $viewFiles = [];
    foreach ($matches[1] ?? [] as $viewName) {
      // Convertir nombre de vista a ruta de archivo
      $viewPath = str_replace('.', '/', $viewName);
      $filePath = resource_path("views/{$viewPath}.blade.php");
      if (file_exists($filePath)) {
        $viewFiles[] = $filePath;
      }
    }
    return array_unique($viewFiles);
  }


  public static function getFolderSize(string $path): int
  {
    $size = 0;

    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path)) as $file) {
      if ($file->isFile()) {
        $size += $file->getSize();
      }
    }

    return $size; // en bytes
  }
}
