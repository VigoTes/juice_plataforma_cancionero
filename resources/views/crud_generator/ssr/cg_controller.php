<?php

namespace App\Http\Controllers;

use App\UI\UIFiltros;

use App\Utils\Configuracion;
use App\Utils\Debug;
use App\Http\Controllers\Controller;
use App\Models\ErrorSistema;
use App\Utils\RespuestaAPI;
use App\Utils\FechaHelper;
use App\Models\modelname;
use App\Models\Usuario;
use App\Utils\Permiso;
use App\Utils\MaracUtils;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class controllername extends Controller
{

  const Paginacion = 25;

  public function listar(Request $request)
  {
    Usuario::verificar_permiso_logeado(Permiso::modelname_Gestionar);
    $objectname_query = modelname::query();

    $filtros_usados_paginacion = UIFiltros::getFiltersCompleteArray($objectname_query, $request->getQueryString());

    $objectname_query = UIFiltros::buildQuery($objectname_query, $request->getQueryString());
    $filtros_usados = UIFiltros::getQueryValues($objectname_query, $request->getQueryString());


    $listmodelsname = $objectname_query->orderBy('primarykeyname', 'DESC')->paginate(static::Paginacion);

    $comp_filtros = $this->comp_filtros($filtros_usados);

    return view('viewfoldername.listar', compact('listmodelsname', 'filtros_usados_paginacion', 'comp_filtros'));
  }


  public function crear()
  {
    Usuario::verificar_permiso_logeado(Permiso::modelname_Gestionar);

    $objectname = new modelname();
    $title = "Registrar labelsingular";
    $action = route('routename.guardar');

    return view('viewfoldername.creareditar', compact('objectname', 'title', 'action'));
  }

  public function editar($id)
  {
    Usuario::verificar_permiso_logeado(Permiso::modelname_Gestionar);

    $objectname = modelname::findOrFail($id);
    $title = "Editar labelsingular";
    $action = route('routename.actualizar');

    return view('viewfoldername.creareditar', compact('objectname', 'title', 'action'));
  }

  public function guardar(Request $request)
  {
    Usuario::verificar_permiso_logeado(Permiso::modelname_Gestionar);

    try {
      DB::beginTransaction();

      $objectname = new modelname();
      $objectname->setDataFromRequest($request);
      $objectname->save();

      DB::commit();

      return redirect()->route('routename.editar', $objectname->primarykeyname)->with('datos_ok', 'labelsingular ' . $objectname->nombre . ' registrado exitosamente');
    } catch (\Throwable $th) {



      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return redirect()->route('routename.listar')->with('datos_error', $msj);
    }
  }

  public function actualizar(Request $request)
  {
    Usuario::verificar_permiso_logeado(Permiso::modelname_Gestionar);

    try {
      DB::beginTransaction();

      $objectname = modelname::findOrFail($request->primarykeyname);
      $objectname->setDataFromRequest($request);
      $objectname->save();

      DB::commit();

      return redirect()->route('routename.editar', $request->primarykeyname)->with('datos_ok', 'labelsingular ' . $objectname->nombre . ' actualizado exitosamente');
    } catch (\Throwable $th) {

      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);

      return redirect()->route('routename.listar')->with('datos_error', $msj);
    }
  }

  public function eliminar($primarykeyname)
  {
    Usuario::verificar_permiso_logeado(Permiso::modelname_Gestionar);
    
    try {
      DB::beginTransaction();

      $objectname = modelname::findOrFail($primarykeyname);
      $name = $objectname->nombre;

      //aqui deberiamos eliminar las entidades que dependen de 
      $objectname->delete();

      DB::commit();

      return redirect()->route('routename.listar')->with('datos_ok', 'labelsingular ' . $name . ' eliminado exitosamente');
    } catch (\Throwable $th) {

      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);

      return redirect()->route('routename.listar')->with('datos_error', $msj);
    }
  }

  public function exportar_excel(Request $request)
  {
    Usuario::verificar_permiso_logeado(Permiso::modelname_Gestionar);

    $filename = "Reporte de labelplural.xls";
    MaracUtils::ActivarDescargaExcelSegunParametro($filename);


    $objectname_query = modelname::query();
    $objectname_query = UIFiltros::buildQuery($objectname_query, $request->getQueryString());


    $listmodelsname = $objectname_query->orderBy('primarykeyname', 'ASC')->get();
    return view('viewfoldername.excel', compact('listmodelsname', 'filename'));
  }

  {metodo_importar_generado}

  private function comp_filtros(array $filtros_usados): UIFiltros
  {
    $comp_filtros = new UIFiltros(false, $filtros_usados);
    $comp_filtros->activarBotonDescarga(route('routename.exportar_excel'));
    
    // Filtros generados
    {filtros_controller_generado}

    return $comp_filtros;
  }
}
