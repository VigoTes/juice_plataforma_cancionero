<?php

namespace App\Utils;

use Carbon\Carbon;
use DateInterval;
use DatePeriod;
use DateTime;
use Exception;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use IntlDateFormatter;

class FechaHelper
{
  /* retorna fecha en formato sql */
  public static function DiaActualMenosNDias(int $n)
  {
    $fechaActual = new DateTime();
    // Agregar 3 meses
    $fechaActual->modify("-$n days");
    // Mostrar el resultado
    return $fechaActual->format('Y-m-d');
  }




  /* funcion tipo libreria
    ingresa una fecha en formato peruano DD/MM/YYYY
    sale una fecha en formato sql YYYY-MM-DD

    */
  public static function formatoParaSQL($fecha)
  {

    // date('d/m/Y', strtotime($this->fechaInicio));
    /*              año                 mes                 dia*/
    return substr($fecha, 6, 4) . '-' . substr($fecha, 3, 2) . '-' . substr($fecha, 0, 2);
  }



  /* funcion tipo libreria
        ingresa una fecha en formato sql YYYY-MM-DD
        sale una fecha en formato peruano DD/MM/YYYY
    */
  public static function formatoParaVistas($fecha)
  {
    if ($fecha == "") {
      return "";
    }
    return date('d/m/Y', strtotime($fecha));
  }

  public static function formatoFechaHoraParaVistas($fecha)
  {
    return date('d/m/Y H:i:s', strtotime($fecha));
  }

  public static function formatoHoraMsParaVistas($fecha)
  {

    // Separar fecha y milisegundos

    // Separar la parte entera y los milisegundos
    [$fechaSinMs, $ms] = explode('.', $fecha);

    // Crear DateTime sin milisegundos
    $dt = DateTime::createFromFormat('Y-m-d H:i:s', $fechaSinMs);

    // Obtener segundo fraccionario con 1 decimal (truncado o redondeado)
    $decimal = round((int)$ms / 100);  // Redondear a una cifra decimal (330 → 3)

    // Armar el formato final: hora:minuto:segundo.decimal AM/PM
    $formatoFinal = $dt->format('g:i:s') . '.' . $decimal . ' ' . $dt->format('A');
    return $formatoFinal;
  }

  public static function formatoHoraParaVistas($fecha)
  {



    // Crear DateTime sin milisegundos
    $dt = DateTime::createFromFormat('Y-m-d H:i:s', $fecha);


    $formatoFinal = $dt->format('g:i:s') . ' ' . $dt->format('A');
    return $formatoFinal;
  }


  //                   Viernes 14 Septiembre 2023 - 5:05 PM
  public static function formatoFechaHoraParaVistasEscrita($fecha)
  {
    if (!$fecha) {
      return "";
    }

    $nombre_dia_ingles = date("l", strtotime($fecha));
    $codMes = date("n", strtotime($fecha));
    $dia = date("j", strtotime($fecha));
    $nombre_mes = FechaHelper::GetAbreviacionMes($codMes);


    $nombre_dia_español = static::traducirDiaAEspañol($nombre_dia_ingles);

    $fecha_restante = date("Y - g:i:s A", strtotime($fecha));
    return $nombre_dia_español . " " . $dia . " " . $nombre_mes . " " . $fecha_restante;
  }


  //                   Viernes 14 Septiembre 2023 - 5:05 PM
  public static function formatoFechaHoraParaVistasEscritaSinSegundos($fecha)
  {

    $nombre_dia_ingles = date("l", strtotime($fecha));
    $codMes = date("n", strtotime($fecha));
    $dia = date("j", strtotime($fecha));
    $abre = FechaHelper::GetAbreviacionMes($codMes);


    $nombre_dia_español = static::traducirDiaAEspañol($nombre_dia_ingles);

    $fecha_restante = date("Y - g:i A", strtotime($fecha));
    return $nombre_dia_español . " " . $dia . " " . $abre . " " . $fecha_restante;
  }





  public static function fechaHoraLinda($fechaHora)
  {
    // Crear objeto DateTime con la fecha proporcionada
    $fecha = new DateTime($fechaHora);

    // Obtener el año actual
    $anioActual = (new DateTime())->format('Y');

    // Obtener componentes de la fecha
    $anio = $fecha->format('Y');
    $dia = $fecha->format('j'); // Día sin ceros iniciales

    // Arreglo de meses abreviados en español
    $mesesAbreviados = static::MesesAbreviados;

    // Obtener mes abreviado (restamos 1 porque los arrays en PHP empiezan en 0)
    $mesAbreviado = $mesesAbreviados[$fecha->format('n') - 1];

    // Formatear la hora (formato 12 horas con AM/PM)
    $hora = $fecha->format('g:iA'); // g = hora en formato 12h sin ceros, i = minutos con ceros, A = AM/PM

    // Construir el formato final
    if ($anio == $anioActual) {
      // Si es el año actual, mostrar solo día, mes y hora
      return "$dia $mesAbreviado - $hora";
    } else {
      // Si no es el año actual, incluir el año
      return "$anio, $dia $mesAbreviado - $hora";
    }
  }

  //                   Viernes 14 Septiembre 2023
  public static function formatoFechaParaVistasEscrita($fecha)
  {

    $nombre_dia_ingles = date("l", strtotime($fecha));
    $codMes = date("n", strtotime($fecha));
    $dia = date("j", strtotime($fecha));
    $nombre_mes = FechaHelper::GetNombreMes($codMes);

    $nombre_dia_español = static::traducirDiaAEspañol($nombre_dia_ingles);

    $fecha_restante = date("Y", strtotime($fecha));
    return $nombre_dia_español . " " . $dia . " " . $nombre_mes . " " . $fecha_restante;
  }



  public static function formatoFechaParaVistasEscritaSinAño($fecha)
  {

    $nombre_dia_ingles = date("l", strtotime($fecha));
    $codMes = date("n", strtotime($fecha));
    $dia = date("j", strtotime($fecha));

    $nombre_mes = FechaHelper::GetNombreMes($codMes);

    $nombre_dia_español = static::traducirDiaAEspañol($nombre_dia_ingles);

    return $nombre_dia_español . " " . $dia . " " . $nombre_mes;
  }

  public static function getFechaHoraActual()
  {
    $fecha = Carbon::now();
    return FechaHelper::formatoFechaHoraParaVistas($fecha);
  }



  /*
    convierte
    2024-02-08T06:00:00+0000
    a
    2024-02-08 01:00:00
    */
  public static function ConvertirFechaUTC0_a_UTC5($fecha_llegada): string
  {
    $formateada = date("Y-m-d H:i:s", strtotime($fecha_llegada));
    return $formateada;
  }


  /*
    Retorna
    -1 si fecha1 menor a fecha2
    0 si fecha1 es exactamente igual a fecha2
    1 si fecha1 es mayor a fecha2
    */
  public static function compararFechas($fecha1, $fecha2): int
  {

    if (strtotime($fecha1) < strtotime($fecha2)) {

      return -1;
    }

    if (strtotime($fecha1) == strtotime($fecha2)) {
      return 0;
    }

    if (strtotime($fecha1) > strtotime($fecha2)) {
      return 1;
    }

    return 0;
  }

  public static function FechaMenorQue($fecha1, $fecha2): bool
  {
    return static::compararFechas($fecha1, $fecha2) == -1;
  }
  public static function FechaMayorQue($fecha1, $fecha2): bool
  {
    return static::compararFechas($fecha1, $fecha2) == 1;
  }






  //le resta dias a una fecha
  public static function restarDias(string $date, int $dias)
  {
    return date('Y-m-d', (strtotime('-' . $dias . ' day', strtotime($date))));
  }
  public static function sumarDias(string $date, int $dias)
  {
    return date('Y-m-d H:i:s', (strtotime('+' . $dias . ' day', strtotime($date))));
  }


  /* excel cuenta los dias como numeros desde el 1ro de enero 1900 */
  public static function BuildSqlDateFromExcel(int $dias_leidos)
  {
    $dia_inicial_excel = "1900-01-01";

    return date('Y-m-d', (strtotime('+' . $dias_leidos . ' day', strtotime($dia_inicial_excel))));
  }

  public static function sumarMinutos(string $date, int $minutos)
  {
    return date('Y-m-d H:i:s', (strtotime('+' . $minutos . ' minute', strtotime($date))));
  }

  public static function restarMinutos(string $date, int $minutos)
  {
    return date('Y-m-d H:i:s', (strtotime('-' . $minutos . ' minute', strtotime($date))));
  }

  public static function formatoFechaHoraMinutosPm($date)
  {
    return date("d/m/Y h:i A", strtotime($date));
  }

  public static function formatoParaSqlSoloDesdeHoras($date)
  {
    return date("H:i:s", strtotime($date));
  }

  public static function formatoHoraMinutosPm($date)
  {
    return date("h:i A", strtotime($date));
  }

  public static function formatoNroSemanaDelAño($date)
  {
    return date("W", strtotime($date));
  }

  public static function formatoDiaSemana($date)
  {
    $nombre_dia_ingles = date("l", strtotime($date));
    $nombre_dia_español = static::traducirDiaAEspañol($nombre_dia_ingles);
    return $nombre_dia_español;
  }

  public static function getFechaActualMenosXDias(int $dias)
  {
    $fecha = date("Y-m-d");
    return FechaHelper::restarDias($fecha, $dias);
  }

  public static function getFechaActualMasXDias(int $dias)
  {
    $fecha = Carbon::now();
    return FechaHelper::sumarDias($fecha, $dias);
  }



  // dates incomes format  Y-m-d
  // https://stackoverflow.com/questions/2157282/generate-days-from-date-range
  public static function getSQLFechasExistentes(string $date_start, string $date_end)
  {

    return "
      SELECT a.Date as fecha
        FROM (
          SELECT curdate() - INTERVAL (a.a + (10 * b.a) + (100 * c.a) + (1000 * d.a) ) DAY as Date
          from (select 0 as a union all select 1 union all select 2 union all select 3 union all select 4 union all select 5 union all select 6 union all select 7 union all select 8 union all select 9) as a
          cross join (select 0 as a union all select 1 union all select 2 union all select 3 union all select 4 union all select 5 union all select 6 union all select 7 union all select 8 union all select 9) as b
          cross join (select 0 as a union all select 1 union all select 2 union all select 3 union all select 4 union all select 5 union all select 6 union all select 7 union all select 8 union all select 9) as c
          cross join (select 0 as a union all select 1 union all select 2 union all select 3 union all select 4 union all select 5 union all select 6 union all select 7 union all select 8 union all select 9) as d
        ) a
        where a.Date between '$date_start' and '$date_end'

      ";
  }



  /* Tratar de convertir esto en el front */
  public static function traducirDiaAEspañol(string $nombreDia): string
  {

    $nombreDia = strtolower($nombreDia);
    $resultado = "";
    switch ($nombreDia) {
      case 'monday':
        $resultado = "Lunes";
        break;
      case 'tuesday':
        $resultado = "Martes";
        break;
      case 'wednesday':
        $resultado = "Miércoles";
        break;
      case 'thursday':
        $resultado = "Jueves";
        break;
      case 'friday':
        $resultado = "Viernes";
        break;
      case 'saturday':
        $resultado = "Sábado";
        break;
      case 'sunday':
        $resultado = "Domingo";
        break;

      default:
        throw new Exception("No hay un nombre asociado para este día.");
        break;
    }
    return $resultado;
  }


  /*

  usare mi propia definicion de semana xd
  simplemente agarrare desde el primer dia que sea lunes e iré acumulando de 7 en 7 xxdxd
  */
  public static function getSemanasDelAño($año)
  {

    $fecha_inicio = $año . "-01-01";
    $fecha_fin = $año . "-12-31";

    $fechas = static::getFechasExistentes($fecha_inicio, $fecha_fin);
    $semanas = [];

    $cantidad_dias_agregados = 0; //no representa lunes, representa la cantidad de dias que ya se agarró
    $nro_semana = 1;

    $ya_iniciado = false;
    foreach ($fechas as $fecha) {

      $weekday_number = date("w", strtotime($fecha));
      if ($weekday_number == 1) {
        $ya_iniciado = true;
      }

      if ($ya_iniciado) {

        if ($cantidad_dias_agregados == 0) {
          $sumado_7d = date('Y-m-d', (strtotime('+6 day', strtotime($fecha))));
          $semanas[$nro_semana] = [
            "fecha_inicio" => $fecha,
            "fecha_fin" => $sumado_7d,
            "label" => FechaHelper::formatoParaVistas($fecha) . " a " . FechaHelper::formatoParaVistas($sumado_7d)
          ];
        }

        $cantidad_dias_agregados++;
        if ($cantidad_dias_agregados == 7) {
          $cantidad_dias_agregados = 0;
          $nro_semana++;
        }
      }
    }

    return $semanas;
  }

  public static function getAñosDesdeAnterior(int $cantidad_años_mostrar)
  {
    $año_actual = intval(date("Y"));
    $ultimo_año_mostrar = $año_actual + $cantidad_años_mostrar;

    $años = [];
    for ($i = $año_actual - 1; $i < $ultimo_año_mostrar; $i++) {
      $años[] = $i;
    }

    return $años;
  }

  public static function GetLunesAnteriorMasCercano(string $fecha_base)
  {

    $fecha_i = $fecha_base;

    while (true) {
      $nombre_dia_ingles = date("l", strtotime($fecha_i));

      if ($nombre_dia_ingles == 'Monday') {
        return $fecha_i;
      }
      $fecha_i = FechaHelper::restarDias($fecha_i, 1);
    }
  }

  /*
  le llega en formato 02:51 PM
  y sale en formato 14:51:00
  */
  public static function formatearHoraFrontParaSQL(string $hora_front)
  {
    $time = date("H:i:s", strtotime($hora_front));
    return $time;
  }

  public static function formatearFechaYHoraParaSQL(string $fecha_front, string $hora_front)
  {

    $fecha_sql = static::formatoParaSQL($fecha_front);
    $hora_sql = static::formatearHoraFrontParaSQL($hora_front);
    return $fecha_sql . " " . $hora_sql;
  }


  public static function CalcularEdad(string $fecha_nacimiento_sql)
  {

    $date_nacimiento = new DateTime($fecha_nacimiento_sql);
    $now = new DateTime();
    $interval = $now->diff($date_nacimiento);

    $edad = $interval->y;

    return $edad;
  }

  public static function getMesAñoSiguiente(array $mes_año)
  {
    $mes = $mes_año["mes"];
    $año = $mes_año["año"];

    $mes = $mes + 1;
    if ($mes == 13) {
      $año = $año + 1;
      $mes = 1;
    }

    $nombre_mes = FechaHelper::GetNombreMes($mes);

    return [
      "mes" => $mes,
      "año" => $año,
      "nombre_mes" => $nombre_mes,
      "actual" => false
    ];
  }



  /* entra array
    [
      "mes" => 1,
      "año" => 2023
    ]
    */
  public static function getMesAñoAnterior(array $mes_año)
  {
    $mes = $mes_año["mes"];
    $año = $mes_año["año"];

    $mes = $mes - 1;
    if ($mes == 0) {
      $año = $año - 1;
      $mes = 12;
    }
    $nombre_mes = FechaHelper::GetNombreMes($mes);

    return [
      "mes" => $mes,
      "año" => $año,
      "nombre_mes" => $nombre_mes,
      "actual" => false,
      "año_mes" => $año . "-" . $mes,
    ];
  }


  public static function getUltimosNMeses(array $mes_año, int $cantidad_meses)
  {
    $resp = [];
    $resp[] = $mes_año;

    $mes_iterado = $mes_año;
    for ($i = 0; $i < $cantidad_meses; $i++) {
      $mes_iterado = FechaHelper::getMesAñoAnterior($mes_iterado);
      $resp[] = $mes_iterado;
    }

    return $resp;
  }


  //retorna un array de objetos con codMes y año
  public static function GenerarRangoMeses(int $añoInicio, int $mesInicio): array
  {
    $resultado = [];

    // Obtener el mes y año actual
    $añoActual = (int)date('Y');
    $mesActual = (int)date('m');

    // Validar que el mes esté en rango
    if ($mesInicio < 1 || $mesInicio > 12) {
      throw new InvalidArgumentException("El mes debe estar entre 1 y 12.");
    }

    // Generar los meses desde la fecha inicial hasta la actual
    while ($añoInicio < $añoActual || ($añoInicio === $añoActual && $mesInicio <= $mesActual)) {
      $nombre_mes = static::GetNombreMes($mesInicio);

      $resultado[] = (object) [
        'codMes' => $mesInicio, // Mes como entero
        'anio' => $añoInicio,
        'nombre' =>  $nombre_mes . " " . $añoInicio,
        "monto" => 0
      ];

      // Incrementar el mes y ajustar el año si es necesario
      $mesInicio++;
      if ($mesInicio > 12) {
        $mesInicio = 1;
        $añoInicio++;
      }
    }

    return $resultado;
  }



  //retorna un array de objetos con codMes y año
  public static function GenerarMesesAño(int $año): array
  {
    $resultado = [];
    for ($i = 1; $i <= 12; $i++) {
      $nombre_mes = static::GetNombreMes($i);

      $resultado[] = (object) [
        'codMes' => $i, // Mes como entero
        'anio' => $año,
        'nombre' =>  $nombre_mes,
        "monto" => 0
      ];
    }

    // Generar los meses desde la fecha inicial hasta la actual

    return $resultado;
  }

  public static function GetNombreMes(int $mes): string
  {
    $meses = [
      "enero",
      "febrero",
      "marzo",
      "abril",
      "mayo",
      "junio",
      "julio",
      "agosto",
      "septiembre",
      "octubre",
      "noviembre",
      "diciembre"
    ];

    return $meses[$mes - 1];
  }

  const MesesAbreviados = [
    "Ene",
    "Feb",
    "Mar",
    "Abr",
    "May",
    "Jun",
    "Jul",
    "Ago",
    "Sep",
    "Oct",
    "Nov",
    "Dic"
  ];

  public static function GetAbreviacionMes(int $mes): string
  {
    $meses = static::MesesAbreviados;

    return $meses[$mes - 1];
  }


  /**
   * Convierte una fecha en formato "d/m/Y H:i:s" a formato SQL "Y-m-d H:i:s"
   *
   * @param string $fechaHora Fecha en formato "30/06/2025 17:58:06"
   * @return string|null Fecha en formato SQL o null si es inválida
   */
  public static function convertirFechaHoraYapeASQL(string $fechaHora): ?string
  {
    $dt = DateTime::createFromFormat('d/m/Y H:i:s', $fechaHora);
    if ($dt === false) {
      return null; // formato inválido
    }
    return $dt->format('Y-m-d H:i:s');
  }

  /**
   * Convierte el número serial de fecha de Excel a formato SQL (Y-m-d).
   * Si recibe un string (desde un CSV), lo devuelve sin modificar.
   */
  public static function convertirFechaExcelASQL($valor_celda)
  {
    if (is_numeric($valor_celda)) {
      return Date::excelToDateTimeObject($valor_celda)->format('d/m/Y');
    }

    // Si no es un número (ej: CSV con fecha en texto "2026-03-12"), lo devolvemos tal cual
    return $valor_celda;
  }


  public static function getFechasExistentes(string $date_start, string $date_end): array
  {
    $period = new DatePeriod(
      new DateTime($date_start),
      new DateInterval('P1D'),
      new DateTime($date_end),
      DatePeriod::INCLUDE_END_DATE
    );

    $array = [];
    foreach ($period as $a) {
      $array[] = $a->format('Y-m-d');
    }
    return $array;
  }

  /* 
  ingresa una cantidad de segundos 

  arroja la cantidad de horas, minutos y segundos (lo va descontando) por ejemplo si ingresa 90, sale 1m 30s
  */
  public static function FormatearSegundosADuracion(float $segundos): string
  {
    $horas = intdiv($segundos, 3600);
    $segundos %= 3600;

    $minutos = intdiv($segundos, 60);
    $segundos %= 60;

    $partes = [];
    if ($horas > 0) $partes[] = $horas . 'h';
    if ($minutos > 0) $partes[] = $minutos . 'm';
    if ($segundos > 0 || empty($partes)) $partes[] = $segundos . 's';

    return implode(' ', $partes);
  }

  /**
   * Convierte una fecha con formato "YYYY-MM-DD HH-MM-SS"
   * a formato SQL estándar "YYYY-MM-DD HH:MM:SS".
   *
   * Ejemplo:
   * Entrada:  2026-02-25 17-23-46
   * Salida:   2026-02-25 17:23:46
   *
   * @param string $fecha Cadena de fecha a convertir.
   * @return string|null  Fecha en formato SQL o null si el formato es inválido.
   */
  public static function convertirFormatoArchivoVideoASql(string $fecha): ?string
  {
    // Verificar que la cadena cumpla con el formato esperado
    // YYYY-MM-DD HH-MM-SS
    if (!preg_match('/^\d{4}-\d{2}-\d{2} \d{2}-\d{2}-\d{2}$/', $fecha)) {
      return null;
    }

    // Separar la parte de la fecha y la hora
    [$fechaParte, $horaParte] = explode(' ', $fecha);

    // Reemplazar los guiones de la hora por dos puntos
    $horaParte = str_replace('-', ':', $horaParte);

    // Reconstruir la fecha en formato SQL
    return $fechaParte . ' ' . $horaParte;
  }



  private static function formatear($fecha, $formato)
  {
    $date = new DateTime($fecha);

    $formatter = new IntlDateFormatter(
      'es_ES',
      IntlDateFormatter::NONE,
      IntlDateFormatter::NONE,
      null,
      null,
      $formato
    );

    $resultado = $formatter->format($date);

    // Primera letra en mayuscula
    return mb_convert_case($resultado, MB_CASE_TITLE, "UTF-8");
  }

  // 03 Agosto 2026
  public static function completa($fecha)
  {
    return self::formatear($fecha, 'dd MMMM yyyy');
  }

  // 03 Ago 2026
  public static function corta($fecha)
  {
    return self::formatear($fecha, 'dd MMM yyyy');
  }

  // Agosto 2026
  public static function mesAnio($fecha)
  {
    return self::formatear($fecha, 'MMMM yyyy');
  }

  // 03/08/2026
  public static function numerica($fecha)
  {
    return self::formatear($fecha, 'dd/MM/yyyy');
  }

  // Hace 2 días
  public static function relativo($fecha)
  {
    $date = new DateTime($fecha);
    $now = new DateTime();

    $diff = $now->diff($date);

    if ($diff->days == 0) return 'Hoy';
    if ($diff->days == 1) return 'Ayer';

    return 'Hace ' . $diff->days . ' días';
  }
}
