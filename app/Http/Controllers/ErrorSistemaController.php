<?php

namespace App\Http\Controllers;


use App\Models\ErrorSistema;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Utils\Configuracion;
use App\Utils\Debug;
use Carbon\Carbon;

class ErrorSistemaController extends Controller
{
  const PAGINATION = 25;

  public function listar(Request $request)
  {

    $errores = ErrorSistema::orderBy('codError', 'DESC')->paginate($this::PAGINATION);


    return view('error_sistema.listar', compact('errores'));
  }



  public function guardar_razon_solucion(Request $request)
  {
    try {
      db::beginTransaction();
      $error = ErrorSistema::findOrFail($request->codError);
      $error->razon = $request->razon;
      $error->solucion = $request->solucion;
      $error->save();

      db::commit();
      return redirect()->route('error_sistema.listar')->with('datos', 'Razón del error guardada');
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return redirect()->route('error_sistema.listar')->with('datos', $msj);
    }
  }

  /* SE EJECUTA DESDE JS */
  public function cambiar_estado($codError)
  {

    try {
      $error = ErrorSistema::findOrFail($codError);
      if ($error->estadoError == 0) {
        $error->estadoError = 1;
        $error->fechaHoraSolucion = Carbon::now();
      } else {
        $error->estadoError = 0;
      }
      $error->save();
      return 1;
    } catch (\Throwable $th) {
      Debug::LogMessage($th);
      DB::rollBack();
      $codError = ErrorSistema::registrarError($th, app('request')->route()->getAction(), $codError);
      return 0;
    }
  }


  public function ver($codError)
  {
    $error = ErrorSistema::findOrFail($codError);

    return view('error_sistema.ver', compact('error'));
  }
}
