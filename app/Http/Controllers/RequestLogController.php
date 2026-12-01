<?php

namespace App\Http\Controllers;

use App\Estados\EstadoPago;
use App\Models\ArchivoGeneral;
use App\Models\ErrorSistema;
use App\Models\Pago;
use App\Models\ParametroSistema;
use App\Models\Plan;
use App\Models\Producto;
use App\Models\Usuario;
use App\Models\RequestLog;
use App\UI\UIFiltros;
use App\Utils\Debug;
use App\Utils\FechaHelper;
use App\Utils\MaracUtils;
use App\Utils\RespuestaAPI;
use App\Utils\ViewFormatter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class RequestLogController extends Controller
{

  const PAGINATION = 40;

  public function Listar(Request $request)
  {


    $query_requests = RequestLog::query();



    $filtros_usados_paginacion = UIFiltros::getFiltersCompleteArray($query_requests, $request->getQueryString());


    $query_requests = UIFiltros::buildQuery($query_requests, $request->getQueryString());
    $filtros_usados = UIFiltros::getQueryValues($query_requests, $request->getQueryString());

    $query_requests = $query_requests->orderBy('codRequest', 'DESC');
    $listaVisitas = $query_requests->paginate($this::PAGINATION);

    $listaUsuarios = Usuario::getUsuariosParaFront();



    return view('visitapagina.listar', compact('listaVisitas', 'filtros_usados', 'filtros_usados_paginacion', 'listaUsuarios'));
  }

  public function Eliminar($codRequest)
  {
    try {
      DB::beginTransaction();
      $visita = RequestLog::find($codRequest);

      $visita->delete();

      DB::commit();

      return RespuestaAPI::respuestaOk("Visita $codRequest eliminada");
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);

      return RespuestaAPI::respuestaError($msj);
    }
  }
}
