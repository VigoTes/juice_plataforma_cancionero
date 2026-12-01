<?php

namespace App\Http\Controllers;


use App\Models\ErrorSistema;
use App\Http\Controllers\Controller;

use namespacemodel\modelname;
use App\Utils\Configuracion;
use App\Utils\Debug;
use App\Utils\RespuestaAPI;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class controllername extends Controller
{

  public function Listar()
  {

    $listmodelsname = modelname::orderBy('primarykeyname', 'DESC')->get();

    return view('viewfoldername.listar', compact('listmodelsname'));
  }

  public function Inv_Listar()
  {
    $listmodelsname = modelname::orderBy('primarykeyname', 'DESC')->get();

    return view('viewfoldername.inv_listar', compact('listmodelsname'));
  }

  public function inv_form($primarykeyname)
  {

    $objectname = modelname::find($primarykeyname);

    if ($objectname) {
      $titulo_modal = "Editar labelsingular";
    } else {
      $objectname = new modelname();
      $titulo_modal = "adjectivegenero labelsingular";
    }

    return view('viewfoldername.Inv_FormInvocable', compact('objectname', 'titulo_modal'));
  }


  public function GuardarActualizar(Request $request)
  {
    try {
      DB::beginTransaction();
      $primarykeyname = $request->primarykeyname;

      if ($primarykeyname == 0) { //nueva
        $objectname = new modelname();

        $msj = "guardó";
      } else {
        $objectname = modelname::findOrFail($primarykeyname);
        $msj = "actualizó";
      }

      $objectname->nombre = $request->nombre;
      $objectname->save();


      DB::commit();
      return RespuestaAPI::respuestaOk("Se $msj exitosamente articlegenero labelsingular");
    } catch (\Throwable $th) {
      Debug::LogMessage($th);

      $codError = ErrorSistema::registrarError($th, app('request')->route()->getAction(), json_encode($request));
      $msj_error = $msj;

      return RespuestaAPI::respuestaError($msj_error);
    }
  }

  public function Eliminar($primarykeyname)
  {
    try {
      DB::beginTransaction();

      $objectname = modelname::findOrFail($primarykeyname);
      if (!$objectname->sePuedeEliminar()) {
        return RespuestaAPI::respuestaError("No se puede eliminar articlegenero labelsingular");
      }

      $nombre = $objectname->nombre;

      $objectname->delete();

      DB::commit();
      return RespuestaAPI::respuestaOk("Se eliminó exitosamente articlegenero labelsingular  \"" . $nombre . "\"");
    } catch (\Throwable $th) {
      Debug::LogMessage($th);
      $codError = ErrorSistema::registrarError($th, app('request')->route()->getAction(), $primarykeyname);
      $msj_error = $msj;

      return RespuestaAPI::respuestaError($msj_error);
    }
  }
}
