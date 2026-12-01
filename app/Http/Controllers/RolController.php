<?php

namespace App\Http\Controllers;

use App\UI\UIFiltros;

use App\Utils\Configuracion;
use App\Utils\Debug;
use App\Http\Controllers\Controller;
use App\Models\ErrorSistema;
use App\Models\RelacionRolPermiso;
use App\Models\Rol;
use App\Models\Usuario;
use App\Utils\MaracUtils;
use App\Utils\Permiso;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RolController extends Controller
{

  const Paginacion = 25;

  public function listar(Request $request)
  {
    Usuario::verificar_permiso_logeado(Permiso::Rol_Gestionar);
    $rol_query = Rol::query();

    $filtros_usados_paginacion = UIFiltros::getFiltersCompleteArray($rol_query, $request->getQueryString());

    $rol_query = UIFiltros::buildQuery($rol_query, $request->getQueryString());
    $filtros_usados = UIFiltros::getQueryValues($rol_query, $request->getQueryString());


    $lista_roles = $rol_query->orderBy('codRol', 'DESC')->paginate(static::Paginacion);

    return view('rol.listar', compact('lista_roles', 'filtros_usados_paginacion', 'filtros_usados'));
  }


  public function crear()
  {
    Usuario::verificar_permiso_logeado(Permiso::Rol_Gestionar);
    $rol = new Rol();
    $title = "Registrar Rol";
    $action = route('rol.guardar');

    $permisos_existentes = Permiso::getLabels();
    $permisos_otorgados = [];

    return view('rol.creareditar', compact('rol', 'title', 'action', 'permisos_existentes', 'permisos_otorgados'));
  }

  public function editar($id)
  {
    Usuario::verificar_permiso_logeado(Permiso::Rol_Gestionar);
    $rol = Rol::findOrFail($id);
    $title = "Editar Rol";
    $action = route('rol.actualizar');
    $permisos_existentes = Permiso::getLabels();
    $permisos_otorgados = $rol->getPermisosoOtorgados();

    return view('rol.creareditar', compact('rol', 'title', 'action', 'permisos_existentes', 'permisos_otorgados'));
  }

  public function guardar(Request $request)
  {
    Usuario::verificar_permiso_logeado(Permiso::Rol_Gestionar);
    $logeado = Usuario::getUsuarioLogeado();
    try {
      DB::beginTransaction();


      $rol = new Rol();
      $rol->fh_creacion = Carbon::now();
      $rol->codUsuarioCreador = $logeado->codUsuario;
      $rol->setDataFromRequest($request);
      $rol->save();

      $rol->setDetallesFromRequest($request);

      DB::commit();

      return redirect()->route('rol.editar', $rol->codRol)->with('datos_ok', 'Rol ' . $rol->nombre . ' registrado exitosamente');
    } catch (\Throwable $th) {



      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return redirect()->route('rol.listar')->with('datos_error', $msj);
    }
  }

  public function actualizar(Request $request)
  {
    Usuario::verificar_permiso_logeado(Permiso::Rol_Gestionar);
    try {
      DB::beginTransaction();

      $rol = Rol::findOrFail($request->codRol);
      $rol->setDataFromRequest($request);
      $rol->save();


      $rol->setDetallesFromRequest($request);


      DB::commit();

      return redirect()->route('rol.editar', $request->codRol)->with('datos_ok', 'Rol ' . $rol->nombre . ' actualizado exitosamente');
    } catch (\Throwable $th) {

      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);

      return redirect()->route('rol.listar')->with('datos_error', $msj);
    }
  }

  public function eliminar($codRol)
  {
    Usuario::verificar_permiso_logeado(Permiso::Rol_Gestionar);
    try {
      DB::beginTransaction();

      $rol = Rol::findOrFail($codRol);
      $name = $rol->nombre;

      if (!$rol->sePuedeEliminar()) {
        return redirect()->route('rol.listar')->with('datos_error', 'No se puede eliminar porque hay usuarios con ese rol asignado');
      }

      //aqui deberiamos eliminar las entidades que dependen de 
      $rol->delete();

      DB::commit();

      return redirect()->route('rol.listar')->with('datos_ok', 'Rol ' . $name . ' eliminado exitosamente');
    } catch (\Throwable $th) {

      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);

      return redirect()->route('rol.listar')->with('datos_error', $msj);
    }
  }

  public function exportar_excel(Request $request)
  {
    Usuario::verificar_permiso_logeado(Permiso::Rol_Gestionar);

    $filename = "Reporte de Roles.xls";
    MaracUtils::ActivarDescargaExcelSegunParametro($filename);


    $rol_query = Rol::query();
    $rol_query = UIFiltros::buildQuery($rol_query, $request->getQueryString());


    $lista_roles = $rol_query->orderBy('codRol', 'ASC')->get();
    return view('rol.excel', compact('lista_roles', 'filename'));
  }
}
