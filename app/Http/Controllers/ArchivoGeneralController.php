<?php

namespace App\Http\Controllers;

use App\Conectors\FacturaVision;
use App\Conectors\PagoVision;
use App\Utils\Configuracion;


use App\Http\Controllers\Controller;
use App\Models\ArchivoGeneral;
use App\Models\ErrorSistema;
use App\Models\Usuario;
use App\UI\UIFiltros;
use App\Utils\Debug;
use App\Utils\MaracUtils;
use App\Utils\OrigenArchivoGeneral;
use App\Utils\RespuestaAPI;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ArchivoGeneralController extends Controller
{

  const Paginacion = 25;
  /* ADMIN SISTEMA */
  public function listar(Request $request)
  {
    $archivos_query = ArchivoGeneral::query();

    $filtros_usados_paginacion = UIFiltros::getFiltersCompleteArray($archivos_query, $request->getQueryString());

    $archivos_query = UIFiltros::buildQuery($archivos_query, $request->getQueryString());
    $filtros_usados = UIFiltros::getQueryValues($archivos_query, $request->getQueryString());


    $lista_archivos = $archivos_query->orderBy('codArchivo', 'DESC')->paginate(static::Paginacion);

    $comp_filtros = $this->comp_filtros($filtros_usados);

    $cantidad_pendientes = 0; // ArchivoGeneral::query()->where('enviado_drive', '=', 0)->count();

    return view('archivo_general.listar', compact('lista_archivos', 'filtros_usados_paginacion', 'filtros_usados', 'comp_filtros', 'cantidad_pendientes'));
  }

  /*
  Genera un zip con todos los archivos generales de la BD dentro de la carpeta archivoGeneral/
  Cada archivo se nombra como {codArchivo}_{nombreAparente} para evitar colisiones de nombres
  */
  public function descargar_todos_zip()
  {
    try {
      set_time_limit(0);

      $ruta_zip = tempnam(sys_get_temp_dir(), 'archivos_generales_');
      $zip = new \ZipArchive();
      if ($zip->open($ruta_zip, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
        throw new Exception("No se pudo crear el archivo zip");
      }
      $zip->addEmptyDir('archivoGeneral');

      $disco = Storage::disk('archivoGeneral');
      $no_encontrados = [];
      foreach (ArchivoGeneral::query()->orderBy('codArchivo')->cursor() as $archivo) {
        if (!$disco->exists($archivo->nombreGuardado)) {
          $no_encontrados[] = $archivo->getId() . " - " . $archivo->nombreAparente . " (" . $archivo->nombreGuardado . ")";
          continue;
        }
        $zip->addFile($disco->path($archivo->nombreGuardado), 'archivoGeneral/' . $archivo->getId() . '_' . $archivo->nombreAparente);
      }

      if (count($no_encontrados) > 0) {
        $zip->addFromString('archivoGeneral/_no_encontrados.txt', implode("\n", $no_encontrados));
      }
      $zip->close();

      $nombre_descarga = 'archivoGeneral_' . date('Y-m-d_H-i') . '.zip';
      return response()->download($ruta_zip, $nombre_descarga, ['Content-Type' => 'application/zip'])->deleteFileAfterSend(true);
    } catch (\Throwable $th) {
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return redirect()->route('archivo_general.listar')->with('datos_error', $msj);
    }
  }

  private function comp_filtros(array $filtros_usados): UIFiltros
  {
    $comp_filtros = new UIFiltros(false, $filtros_usados);

    $comp_filtros->añadirFiltro([
      'name' => 'codArchivo',
      'label' => 'Código:',
      'show_label' => true,
      'placeholder' => 'Buscar por codArchivo',
      'type' => 'text',
      'function' => 'contains',
      'options' => [],
      'options_label_field' => '',
      'options_id_field' => null,
      'size' => 'sm',
      'max_width' => '250px',
    ]);

    $comp_filtros->añadirFiltro([
      'name' => 'secret_code',
      'label' => 'secret_code:',
      'show_label' => true,
      'placeholder' => 'secret_code',
      'type' => 'text',
      'function' => 'contains',
      'options' => [],
      'options_label_field' => '',
      'options_id_field' => null,
      'size' => 'sm',
      'max_width' => '250px',
    ]);


    $comp_filtros->añadirFiltro([
      'name' => 'nombreAparente',
      'label' => 'Nombre Aparente:',
      'show_label' => true,
      'placeholder' => 'Nombre Aparente',
      'type' => 'text',
      'function' => 'contains',
      'options' => [],
      'options_label_field' => '',
      'options_id_field' => null,
      'size' => 'sm',
      'max_width' => '250px',
    ]);

    $comp_filtros->añadirFiltro([
      'name' => 'tabla',
      'label' => 'tabla:',
      'show_label' => true,
      'placeholder' => 'tabla',
      'type' => 'text',
      'function' => 'contains',
      'options' => [],
      'options_label_field' => '',
      'options_id_field' => null,
      'size' => 'sm',
      'max_width' => '250px',
    ]);
    $comp_filtros->añadirFiltro([
      'name' => 'columna',
      'label' => 'columna:',
      'show_label' => true,
      'placeholder' => 'columna',
      'type' => 'text',
      'function' => 'contains',
      'options' => [],
      'options_label_field' => '',
      'options_id_field' => null,
      'size' => 'sm',
      'max_width' => '250px',
    ]);

    return $comp_filtros;
  }


  /* ******************** FUNCIONES PUBLICAS ********************* */
  /* ******************** FUNCIONES PUBLICAS ********************* */
  /* ******************** FUNCIONES PUBLICAS ********************* */
  /* ******************** FUNCIONES PUBLICAS ********************* */
  /* ******************** FUNCIONES PUBLICAS ********************* */
  /* ******************** FUNCIONES PUBLICAS ********************* */
  /* ******************** FUNCIONES PUBLICAS ********************* */
  /* ******************** FUNCIONES PUBLICAS ********************* */
  /* ******************** FUNCIONES PUBLICAS ********************* */
  /* ******************** FUNCIONES PUBLICAS ********************* */
  /* ******************** FUNCIONES PUBLICAS ********************* */
  /* ******************** FUNCIONES PUBLICAS ********************* */


  public function inv_ver($codArchivo)
  {

    $archivo = ArchivoGeneral::FindBySecret($codArchivo);

    return view('Archivos.Inv_Preview', compact('archivo'));
  }

  /*
  Sube archivos al sistema y retorna los modelos ArchivoGeneral
  la idea es que esto sea reutilizable
  */
  public function cargar_unico(Request $request)
  {

    try {
      DB::beginTransaction();


      $codigo_origen = $request->codigo_origen;
      if ($codigo_origen == '') {
        return RespuestaAPI::respuestaError("Error en la subida de archivos: codigo_origen no puede ser nulo");
      }

      $logeado = Usuario::getUsuarioLogeado();
      $archivo = $request->file('archivo_cargado');
      $archivoGen = ArchivoGeneral::GenerarArchivoGeneral($archivo, $codigo_origen, $logeado);

      DB::commit();
      return RespuestaAPI::respuestaDatosOk("Se cargó exitosamente el archivo.", $archivoGen);
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return RespuestaAPI::respuestaError($msj);
    }
  }




  /*
  Sube archivos al sistema y retorna los modelos ArchivoGeneral
  la idea es que esto sea reutilizable
  */
  public function cargar_multiple(Request $request)
  {

    try {
      DB::beginTransaction();

      $listaArchivosGeneralesGenerados = [];
      $logeado = Usuario::getUsuarioLogeado();
      $codigo_origen = $request->codigo_origen;

      foreach ($request->file('archivo_cargado') as $archivo) {
        $archivoGen = ArchivoGeneral::GenerarArchivoGeneral($archivo, $codigo_origen, $logeado);
        $listaArchivosGeneralesGenerados[] = $archivoGen;
      }

      DB::commit();
      return RespuestaAPI::respuestaDatosOk("Se cargó exitosamente los archivos.", $listaArchivosGeneralesGenerados);
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return RespuestaAPI::respuestaError($msj);
    }
  }






  static function descargar_archivo($secret_code)
  {
    $archivo = ArchivoGeneral::FindBySecret($secret_code);
    return Storage::download("/archivoGeneral/" . $archivo->nombreGuardado, $archivo->nombreAparente);
  }


  public static function getPdfFile($filename)
  {
    $file = Storage::get("/archivoGeneral/$filename");
    return static::setPDFResponse($file);
  }


  public static function downloadPdfFile($filename, $nombre_aparente)
  {
    return Storage::download("/archivoGeneral/$filename", $nombre_aparente);
  }





  public static function get_image_file($secret)
  {
    $archivo = ArchivoGeneral::FindBySecret($secret);
    $file = Storage::get("archivoGeneral/$archivo->nombreGuardado");
    return static::setImageResponse($file);
  }

  public static function get_image_file_cached($secret)
  {
    $archivo = ArchivoGeneral::FindBySecret($secret);
    $file = Storage::get("archivoGeneral/$archivo->nombreGuardado");
    return static::setImageResponseCached($file);
  }



  /* Si bien es cierto le llegan 2 parametros, el 2do que llega es para que el navegador piense que ese es el nombre del PDF y lo muestre así */
  public function ver_archivo_pdf($secret, $nombre_archivo)
  {
    $archivo = ArchivoGeneral::FindBySecret($secret);
    $file = Storage::get("archivoGeneral/" . $archivo->nombreGuardado);
    return static::setPDFResponse($file, $archivo->nombreAparente);
  }





  /* ******************** FUNCIONES PRIVADAS ********************* */
  /* ******************** FUNCIONES PRIVADAS ********************* */
  /* ******************** FUNCIONES PRIVADAS ********************* */
  /* ******************** FUNCIONES PRIVADAS ********************* */
  /* ******************** FUNCIONES PRIVADAS ********************* */
  /* ******************** FUNCIONES PRIVADAS ********************* */
  /* ******************** FUNCIONES PRIVADAS ********************* */
  /* ******************** FUNCIONES PRIVADAS ********************* */


  private static function setPDFResponse($data)
  {
    return response($data, 200)->header('Content-Type', 'application/pdf');
  }
  private static function setImageResponse($data)
  {
    return response($data, 200)->header('Content-Type', 'image/png');
  }
  private static function setImageResponseCached($data)
  {
    $maxAge = 604800; // 7 días en segundos
    return response($data, 200)
      ->header('Content-Type', 'image/png')
      ->header('Cache-Control', 'public, max-age=' . $maxAge)
      ->header('Expires', gmdate('D, d M Y H:i:s', time() + $maxAge) . ' GMT');
  }
}
