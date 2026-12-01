<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ArchivoGeneral;
use App\Models\ErrorSistema;
use Illuminate\Http\Request;
use App\Models\ParametroSistema;
use App\Utils\Debug;
use App\Utils\MaracUtils;
use App\Utils\RespuestaAPI;
use App\Utils\ViewFormatter;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class AdminPanelController extends Controller
{
  function ver_panel()
  {

    $f = new ViewFormatter();
    $tamaño_archivos = ArchivoGeneral::getTamañoTotalGb();
    $tamaño_disponible = ParametroSistema::tamaño_disponible();

    $actualizar_automaticamente = env('APP_ENV') != 'local';

    return view('admin_panel.VerAdminPanel', compact('tamaño_archivos', 'f', 'tamaño_disponible', 'actualizar_automaticamente'));
  }

  function ver_php_info()
  {

    return view('admin_panel.VerPhpinfo');
  }



  function testearPOST()
  {

    return redirect()->route('admin_panel_ver_panel')->with('datos', 'Post funcionando Correctamente :D');
  }

  function readFile($ubication, $salto_linea = "")
  {
    $fileString = "";
    $fp = fopen($ubication, "r");
    while (!feof($fp)) {
      $linea = fgets($fp);
      $fileString .= $linea . $salto_linea;
    }

    fclose($fp);
    return $fileString;
  }




  public function get_log($filename)
  {
    $proyect_folder_path = env('PROYECT_FOLDER');
    $ruta = $proyect_folder_path . "/storage/logs/marac_logs/$filename";
    $log = $this->readFile($ruta, "");
    return view('admin_panel.VerLog', compact('log', 'filename'));
  }

  public function delete_log($filename)
  {
    $proyect_folder_path = env('PROYECT_FOLDER');
    $ruta = $proyect_folder_path . "/storage/logs/marac_logs/$filename";

    $file = fopen($ruta, "w");
    fwrite($file, "");
    fclose($file);

    return RespuestaAPI::respuestaOk("Se limpió exitosamente el Log $filename");
  }

  function analizar_laravel_log()
  {

    $proyect_folder = env('PROYECT_FOLDER');
    // Ruta del archivo de log
    $ruta_archivo = $proyect_folder . '/storage/logs/laravel.log';
    $sql_ocurrencias = [];

    // Leer archivo línea por línea
    $lineas = file($ruta_archivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lineas as $linea) {
      // Eliminar la parte de la hora y local.INFO:
      $consulta = preg_replace('/^\[\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}\] local\.INFO:/', '', $linea);
      $consulta = trim($consulta);

      // Contar la ocurrencia de la consulta
      if (isset($sql_ocurrencias[$consulta])) {
        $sql_ocurrencias[$consulta]++;
      } else {
        $sql_ocurrencias[$consulta] = 1;
      }
    }

    // Ordenar el array por número de ocurrencias (de mayor a menor)
    arsort($sql_ocurrencias);

    dd($sql_ocurrencias);
    return;
    return $sql_ocurrencias;
  }



  function actualizar_estado_deploy(Request $request)
  {
    try {
      $estado = $request->estado;
      $secret_despliegue = $request->secret_despliegue;

      if ($estado == "") {
        return RespuestaAPI::respuestaError("Debe manda el campo 'estado'");
      }

      if ($estado != 'iniciado' && $estado != 'finalizado') {
        return RespuestaAPI::respuestaError("El nuevo estado solo puede ser iniciado o finalizado");
      }

      if ($secret_despliegue == "") {
        return RespuestaAPI::respuestaError("No ha ingresado un secret_despliegue");
      }

      $secret_actual = ParametroSistema::secret_despliegue();

      if ($secret_despliegue != $secret_actual) {
        return RespuestaAPI::respuestaError("El secret_despliegue no es válido");
      }


      $parametro = ParametroSistema::getParametroSistema('estado_despliegue');
      $parametro->valor = $estado;
      $parametro->fecha_hora_actualizacion = Carbon::now();
      $parametro->save();


      return RespuestaAPI::respuestaOk("Se actualizó exitosamente el estado del despliegue a " . $estado);
    } catch (\Throwable $th) {
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return RespuestaAPI::respuestaError($msj);
    }
  }

  public function get_estado_deploy()
  {
    $parametro = ParametroSistema::getParametroSistema('estado_despliegue');
    return [
      'estado' => $parametro->valor,
      'fecha_hora_actualizacion' => $parametro->getFechaHoraActualizacion()
    ];
  }


  public function webhook_youtube(Request $request)
  {
    Debug::LogMessage($request->all());
  }


  /* 
  lo retorna en GB
  */
  public function get_peso_total(): array
  {
    $f = new ViewFormatter();

    $path = env('PROYECT_FOLDER');
    $bytes = MaracUtils::getFolderSize($path);
    $kb = $bytes / 1024;
    $mb = $kb / 1024;
    $gb = $mb / 1024;

    $gb_total_usado_front = $f->limitarNumero2Decimales($gb);
    $gb_disponible_front   = $f->limitarNumero2Decimales(ParametroSistema::tamaño_disponible());

    $porcentaje = 100 * $gb_total_usado_front / $gb_disponible_front;

    return [
      'total_usado_gb' => $gb_total_usado_front,
      'disponible_gb' => $gb_disponible_front,
      'porcentaje_usado' => $porcentaje,
    ];
  }
}
