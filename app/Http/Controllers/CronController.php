<?php

namespace App\Http\Controllers;

use App\Crons\EnviarArchivosADriveCron;
use App\Crons\EnviarCorreosCron;
use App\Models\EjecucionCron;
use App\Http\Controllers\Controller;
use App\Utils\Fecha;
use App\Utils\FechaHelper;
use Illuminate\Http\Request;

use App\Utils\RespuestaAPI;
use RapidWeb\GoogleOAuth2Handler\GoogleOAuth2Handler;

class CronController extends Controller
{

  /* 
    el key es el codigo del cron y el valor es la clase
  */
  public static function getCronsCodesWithClases(): array
  {
    $crons = [
      EnviarCorreosCron::getLogName() => EnviarCorreosCron::class,
      EnviarArchivosADriveCron::getLogName() => EnviarArchivosADriveCron::class,
    ];
    return $crons;
  }


  public function ver_horario()
  {
    $crons = static::getCronsCodesWithClases();

    $pesos_logs = [];
    foreach ($crons as $cron_code => $cron_class) {
      $pesos_logs[$cron_code] = static::obtenerPesoArchivoLog($cron_code);
    }

    $hoy = date("Y-m-d");
    $fecha_front = FechaHelper::formatoParaVistas($hoy);
    return view('ejecucion_cron.horario', compact('crons', 'pesos_logs', 'fecha_front'));
  }

  public function inv_ejecuciones(string $fecha_sql)
  {
    $crons = static::getCronsCodesWithClases();

    $htmls = [];
    foreach ($crons as $croncode => $classname) {
      $ejecuciones = EjecucionCron::where('tipo', $croncode)->whereDate('fh_inicio', $fecha_sql)->get();
      $htmls[$croncode] = view('ejecucion_cron.inv_ejecuciones', compact('ejecuciones'))->render();
    }

    return RespuestaAPI::respuestaDatosOk("Ejecuciones obtenidas exitosamente", $htmls);
  }

  private static function obtenerPesoArchivoLog(string $cron_code): string
  {

    $ruta = storage_path('logs/marac_logs/' . $cron_code . '.log');

    if (!is_file($ruta)) {
      return "0Kb";
    }

    $bytes = filesize($ruta);
    $kb = $bytes / 1024;

    if ($kb > 1024) {
      $val = round($kb / 1024, 2);
      $unidad = 'MB';
      return $val . $unidad;
    }

    $kb = round($kb, 2);
    return $kb . "Kb";
  }



  public function inv_form(int $codEjecucion)
  {
    $ejecucion = EjecucionCron::findOrFail($codEjecucion);


    return view('ejecucion_cron.inv_form', compact('ejecucion'));
  }

  public function execute_cron(string $cron_code, Request $request)
  {
    //primero validamos que el cron existe
    $cron_codes = static::getCronsCodesWithClases();
    if (!key_exists($cron_code, $cron_codes)) {
      return RespuestaAPI::respuestaError("El cron $cron_code no existe");
    }

    $cron = new $cron_codes[$cron_code]($request->all());
    return $cron->execute()->toRespuestaApi();
  }
}
