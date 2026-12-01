<?php

namespace App\Http\Controllers;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

use App\EstadoContacto;
use App\Models\ArchivoGeneral;
use App\Models\Entrada;
use App\Enums\TipoEntrada;
use App\Utils\OrigenArchivoGeneral;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use App\Models\Cliente;
use App\Utils\FechaHelper;
use App\Utils\Debug;
use App\Models\ErrorSistema;
use App\Models\FacturaEmitida;
use App\Models\Job;
use App\Models\PagoFactura;
use Exception;

use App\Models\Usuario;

use App\Utils\MaracUtils;

class JobsController extends Controller
{
  /*
    Este controller es para hacer operaciones específicas en la base de datos, pero que solo deban ser corridas una vez
    Cada Job está linkeado a una funcion en este controller y tiene un registro en la tabla job


  */


  public function listar()
  {
    $listaJobs = Job::orderBy('fechaHoraCreacion', 'DESC')->get();

    return view('jobs.listar', compact('listaJobs'));
  }
  /*  */

  public function guardar_actualizar(Request $request)
  {

    try {
      db::beginTransaction();

      $codJob = $request->codJob;
      if ($codJob == "-1") { //nuevo
        $job = new Job();
        $job->ejecutado = 0;
        $job->fechaHoraCreacion = Carbon::now();

        $msj = "creado";
      } else { //editar
        $job = Job::findOrFail($codJob);
        $msj = "editado";
      }

      $job->nombre = $request->nombre;
      $job->descripcion = $request->descripcion;
      $job->functionName = $request->functionName;


      $job->save();


      db::commit();

      return redirect()->route('jobs.listar')->with('datos', "Job $msj exitosamente");
    } catch (\Throwable $th) {

      db::rollBack();
      throw $th;

      return redirect()->route('jobs.listar')->with('datos', "Ocurrió un error");
    }
  }
  public function Eliminar($codJob)
  {
    try {
      $job = Job::findOrFail($codJob);
      if ($job->estaEjecutado()) {
        return redirect()->route('jobs.listar')->with('datos', "No se puede eliminar un job que ya fue ejecutado");
      }
      $job->delete();

      return redirect()->route('jobs.listar')->with('datos', "Job eliminado exitosamente.");
    } catch (\Throwable $th) {
      throw $th;
    }
  }

  public function unrun_job($codJob)
  {
    $job = Job::findOrFail($codJob);

    try {
      db::beginTransaction();
      if (!$job->estaEjecutado())
        return "ERROR, el job no ha sido ejecutado";


      $job->fechaHoraEjecucion = null;
      $job->ejecutado = 0;
      $job->save();

      db::commit();

      return redirect()->route('jobs.listar')->with('datos', "Job de-ejecutado exitosamente.");
    } catch (\Throwable $th) {
      db::rollBack();

      throw $th;
    }
  }


  public function run_job($codJob)
  {
    $job = Job::findOrFail($codJob);

    try {
      db::beginTransaction();
      if ($job->estaEjecutado())
        return "ERROR, el job ya había sido ejecutado";

      $this->ejecutarJob($job);
      $job->fechaHoraEjecucion = Carbon::now();
      $job->ejecutado = 1;
      $job->save();

      db::commit();

      return redirect()->route('jobs.listar')->with('datos', "Job ejecutado exitosamente.");
    } catch (\Throwable $th) {
      db::rollBack();

      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);

      throw $th;
    }
  }


  private function ejecutarJob(Job $job)
  {

    /* En este switch linkeamos el nombre de la funcion obtenido de la bd con la funcion de este controller */
    switch ($job->functionName) {
      case 'crearEntradasAliados':
        $this->crearEntradasAliados();
        break;

      default:
        throw new Exception("No se encontró una funcion asociada al job con el nombre " . $job->functionName);
        break;
    }
  }





  /* ************************************************** LISTA DE JOB FUNCTIONS **************************************************  */
  /* ************************************************** LISTA DE JOB FUNCTIONS **************************************************  */
  /* ************************************************** LISTA DE JOB FUNCTIONS **************************************************  */
  /* ************************************************** LISTA DE JOB FUNCTIONS **************************************************  */
  /* ************************************************** LISTA DE JOB FUNCTIONS **************************************************  */
  /* ************************************************** LISTA DE JOB FUNCTIONS **************************************************  */
  /* ************************************************** LISTA DE JOB FUNCTIONS **************************************************  */
  /* ************************************************** LISTA DE JOB FUNCTIONS **************************************************  */
  /* ************************************************** LISTA DE JOB FUNCTIONS **************************************************  */
  /* ************************************************** LISTA DE JOB FUNCTIONS **************************************************  */
  /* ************************************************** LISTA DE JOB FUNCTIONS **************************************************  */
  /* ************************************************** LISTA DE JOB FUNCTIONS **************************************************  */
  /* ************************************************** LISTA DE JOB FUNCTIONS **************************************************  */
  /* ************************************************** LISTA DE JOB FUNCTIONS **************************************************  */
  /* ************************************************** LISTA DE JOB FUNCTIONS **************************************************  */
  /* ************************************************** LISTA DE JOB FUNCTIONS **************************************************  */
  /* ************************************************** LISTA DE JOB FUNCTIONS **************************************************  */
  /* ************************************************** LISTA DE JOB FUNCTIONS **************************************************  */
  /* ************************************************** LISTA DE JOB FUNCTIONS **************************************************  */

  /*
    Crea las entradas de tipo aliado que antes estaban fijas en public/ediciones.blade.php.
    Cada logo de public/img/aliados se registra como archivo general, igual que si se subiera desde el panel.
  */
  private function crearEntradasAliados()
  {
    if (Entrada::tipo(TipoEntrada::Aliado)->exists()) {
      throw new Exception("Ya existen entradas de tipo aliado");
    }

    $aliados = [
      ['titulo' => 'MAI! Mercado de Animación Industria', 'archivo' => 'mai.png'],
      ['titulo' => 'Chilemonos', 'archivo' => 'chilemonos.png'],
      ['titulo' => 'Aufiero Informática', 'archivo' => 'aufiero.png'],
      ['titulo' => 'Maneki Workshops', 'archivo' => 'maneki.png'],
      ['titulo' => 'Ministerio de Cultura', 'archivo' => 'ministerio-de-cultura.png'],
      ['titulo' => 'Manuel-Antonio Monteagudo', 'archivo' => 'manuel-monteagudo.png'],
      ['titulo' => 'Da Crew', 'archivo' => 'da-crew.png'],
      ['titulo' => 'Punkrobot Studio', 'archivo' => 'punk-robot.png'],
      ['titulo' => 'Pachacuti Audiovisual', 'archivo' => 'pachakuti.png'],
    ];

    $usuario = Usuario::getUsuarioLogeado();

    foreach ($aliados as $i => $aliado) {
      $ruta = public_path('img/aliados/' . $aliado['archivo']);
      if (!file_exists($ruta)) {
        throw new Exception("No se encontró el logo $ruta");
      }

      $archivo = new UploadedFile($ruta, $aliado['archivo'], null, null, true);
      $archivoGen = ArchivoGeneral::GenerarArchivoGeneral($archivo, OrigenArchivoGeneral::Entrada_codArchivoFoto, $usuario);

      $entrada = new Entrada();
      $entrada->titulo = $aliado['titulo'];
      $entrada->tipo = TipoEntrada::Aliado;
      $entrada->slug = Str::slug($aliado['titulo']);
      $entrada->activo = 1;
      $entrada->orden = $i + 1;
      $entrada->codArchivoFoto = $archivoGen->codArchivo;
      $entrada->codUsuarioCreador = $usuario->codUsuario;
      $entrada->fh_creacion = date('Y-m-d');
      $entrada->save();
    }
  }
}
