<?php

namespace App\Http\Controllers;


use App\Models\Usuario;
use App\Utils\FechaHelper;
use App\Http\Controllers\Controller;
use App\Models\LogeoHistorial;

use App\UI\UIFiltros;
use App\Utils\Debug;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LogeoHistorialController extends Controller
{
  const PAGINATION = 25;

  public function listar(Request $request)
  {


    $grafico_fechaInicio_defecto = FechaHelper::formatoParaVistas(FechaHelper::getFechaActualMenosXDias(30));
    $grafico_fechaFin_defecto = FechaHelper::formatoParaVistas(date("Y-m-d"));

    $listaLogeos = LogeoHistorial::query();
    $filtros_usados_paginacion = UIFiltros::getFiltersCompleteArray($listaLogeos, $request->getQueryString());
    $listaLogeos = UIFiltros::buildQuery($listaLogeos, $request->getQueryString());
    $filtros_usados = UIFiltros::getQueryValues($listaLogeos, $request->getQueryString());



    $listaLogeos = $listaLogeos->orderBy('fechaHoraLogeo', 'DESC')->paginate(static::PAGINATION);


    $listaUsuarios = Usuario::getListaUsuariosPorApellido();


    return view('logeo_historial.listar', compact('listaLogeos', 'listaUsuarios', 'filtros_usados', 'filtros_usados_paginacion', 'grafico_fechaInicio_defecto', 'grafico_fechaFin_defecto'));
  }



  function inv_operacionesDeSesion($codSesion)
  {

    $logeo = LogeoHistorial::findOrFail($codSesion);
    $listaOperacionesDuranteSesion = $logeo->getOperacionesDuranteSesion();
    $empleado = Usuario::findOrFail($logeo->codUsuario);
    return view('logeo_historial.inv_OperacionesSesion', compact('empleado', 'logeo', 'listaOperacionesDuranteSesion'));
  }
}
