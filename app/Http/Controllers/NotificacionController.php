<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\ActividadPrincipal;
use App\Utils\Configuracion;
use App\Debug;
use App\Models\Usuario;
use App\MaracUtils;

use App\ErrorSistema;
use App\Models\Notificacion;
use App\UI\UIFiltros;
use App\Utils\RespuestaAPI;
use Illuminate\Support\Facades\DB;

class NotificacionController extends Controller
{

  public function revisar($codNotificacion)
  {
    $notificacion = Notificacion::findOrFail($codNotificacion);

    $notificacion->visto = 1;
    $notificacion->save();

    return redirect()->to($notificacion->link);
  }

  const Pagination = 20;
  public function ver_mis_notificaciones_pendientes(Request $request)
  {
    $usuario = Usuario::getUsuarioLogeado();

    $query_notificaciones = Notificacion::where('codUsuario', $usuario->codUsuario)->where('visto', '=', 0);

    $filtros_usados_paginacion = UIFiltros::getFiltersCompleteArray($query_notificaciones, $request->getQueryString());

    $query_notificaciones = UIFiltros::buildQuery($query_notificaciones, $request->getQueryString());
    $filtros_usados = UIFiltros::getQueryValues($query_notificaciones, $request->getQueryString());

    $listaNotificaciones = $query_notificaciones->paginate(self::Pagination);

    $url = 'pendientes';
    return view('usuario.Notificaciones', compact('usuario', 'listaNotificaciones', 'url'));
  }


  public function ver_mis_notificaciones_vistas(Request $request)
  {
    $usuario = Usuario::getUsuarioLogeado();

    $query_notificaciones = Notificacion::where('codUsuario', $usuario->codUsuario)->where('visto', '=', 1);

    $filtros_usados_paginacion = UIFiltros::getFiltersCompleteArray($query_notificaciones, $request->getQueryString());

    $query_notificaciones = UIFiltros::buildQuery($query_notificaciones, $request->getQueryString());
    $filtros_usados = UIFiltros::getQueryValues($query_notificaciones, $request->getQueryString());

    $listaNotificaciones = $query_notificaciones->paginate(self::Pagination);

    $url = 'vistas';
    return view('usuario.Notificaciones', compact('usuario', 'listaNotificaciones', 'url'));
  }

  public function inv_listar_mis_notificaciones()
  {
    $usuario = Usuario::getUsuarioLogeado();

    return view('perfil.inv_notificaciones', compact('usuario'));
  }





  public function marcar_como_vistas(Request $request)
  {
    $codsNotificaciones = explode(",", $request->codsNotificacionesSeleccionadas);

    $notificaciones = Notificacion::whereIn('codNotificacion', $codsNotificaciones)->get();

    foreach ($notificaciones as $notificacion) {
      $notificacion->visto = 1;
      $notificacion->save();
    }

    return redirect()->route('notificaciones.pendientes')->with('datos_ok', 'Se marcaron las notificaciones como vistas');
  }

  public function marcar_como_pendientes(Request $request)
  {
    $codsNotificaciones = explode(",", $request->codsNotificacionesSeleccionadas);

    $notificaciones = Notificacion::whereIn('codNotificacion', $codsNotificaciones)->get();

    foreach ($notificaciones as $notificacion) {
      $notificacion->visto = 0;
      $notificacion->save();
    }

    return redirect()->route('notificaciones.pendientes')->with('datos_ok', 'Se marcaron las notificaciones como pendientes');
  }
}
