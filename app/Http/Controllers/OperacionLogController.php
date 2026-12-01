<?php

namespace App\Http\Controllers;

use App\Estados\EstadoPago;
use App\Models\ArchivoGeneral;
use App\Models\ErrorSistema;
use App\Models\OperacionLog;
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

class OperacionLogController extends Controller
{
  public function inv_listar(string $table, string $entity_id)
  {
    $operaciones = OperacionLog::where('tablename', $table)->where('entity_id', $entity_id)->get();

    return view('operacion_log.inv_listar', compact('operaciones'));
  }
}
