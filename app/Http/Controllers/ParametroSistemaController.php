<?php

namespace App\Http\Controllers;

use App\Utils\Configuracion;

use App\Http\Controllers\Controller;
use App\Models\ErrorSistema;
use App\Models\ParametroSistema;
use App\Utils\Debug;
use App\Utils\RespuestaAPI;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ParametroSistemaController extends Controller
{


  public function listar()
  {
    $tipos = ParametroSistema::getTipos();
    $lista = ParametroSistema::All();
    $modulos = ParametroSistema::getModulosConParametros();

    return view('parametro_sistema.listar', compact('modulos', 'tipos'));
  }

  public function inv_listado()
  {
    $modulos = ParametroSistema::getModulosConParametros();
    return view('parametro_sistema.inv_listar', compact('modulos'));
  }

  public function inv_form($codigo)
  {
    $buscar = ParametroSistema::where('codigo', $codigo)->get();
    if (count($buscar) == 0) {
      $title = "Nuevo parametro";
      $parametro = new ParametroSistema();
    } else {
      $title = "Editar parametro";
      $parametro = $buscar[0];
    }


    return view('parametro_sistema.inv_form', compact('parametro', 'title'));
  }



  public function guardar_y_actualizar(Request $request)
  {
    try {
      DB::beginTransaction();

      $existe = ParametroSistema::where('codigo', $request->codigo)->get();

      if (count($existe) == 0) {
        $parametro = new ParametroSistema();
        $parametro->fecha_hora_creacion = Carbon::now();
        $msj = "creado";
      } else { //EXISTENTE
        $parametro = $existe[0];
        $msj = "actualizado";
        if ($parametro->valor != $request->valor) {
          $parametro->fecha_hora_actualizacion = Carbon::now();
        }
      }

      $parametro->valor = $request->valor;
      $parametro->save();

      db::commit();
      return RespuestaAPI::respuestaOk("Se ha $msj el parámetro " . $parametro->codigo . " exitosamente");
    } catch (\Throwable $th) {
      DB::rollBack();
      $codError = ErrorSistema::registrarError(
        $th,
        app('request')->route()->getAction(),
        json_encode($request->toArray())
      );
      return RespuestaAPI::respuestaError($msj);
    }
  }

  public function eliminar($codigo)
  {
    try {
      DB::beginTransaction();

      $parametro = ParametroSistema::findOrFail($codigo);

      $parametro->delete();

      db::commit();
      return RespuestaAPI::respuestaOk("Se ha eliminado de baja el parámetro " . $parametro->nombre . " exitosamente");
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return RespuestaAPI::respuestaError($msj);
    }
  }

  public function generar_faltantes()
  {
    try {
      DB::beginTransaction();
      $faltantes_db = ParametroSistema::getParametrosFaltantesEnDB();

      $nombres = [];
      foreach ($faltantes_db as $codigo) {

        $parametro_existente = ParametroSistema::GetParametroSegunDefinicion($codigo);

        $parametro = new ParametroSistema();
        $parametro->fecha_hora_creacion = Carbon::now();
        $parametro->codigo = $codigo;
        $parametro->valor = $parametro_existente->valor_por_defecto;
        $parametro->modulo = $parametro_existente->modulo;
        $parametro->save();
        $nombres[] = $parametro->codigo;
      }

      if (count($nombres) == 0)
        return RespuestaAPI::respuestaOk("No se han generado parametros faltantes");

      $str = implode(",", $nombres);

      db::commit();
      return RespuestaAPI::respuestaOk("Se ha creado los parametros " . $str . " exitosamente");
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return RespuestaAPI::respuestaError($msj);
    }
  }
}
