<?php

namespace App\Http\Controllers;

use App\UI\UIFiltros;

use App\Http\Controllers\Controller;
use App\Models\Entrada;
use App\Models\ErrorSistema;
use App\Models\Usuario;
use App\Models\ArchivoGeneral;
use App\Models\FotoEntrada;
use App\Utils\OrigenArchivoGeneral;
use App\Utils\MaracUtils;
use App\Utils\Permiso;
use Illuminate\Http\Request;
use App\Enums\TipoEntrada;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EntradaController extends Controller
{

  const Paginacion = 25;

  public function listar(Request $request)
  {
    Usuario::verificar_permiso_logeado(Permiso::Entrada_Gestionar);
    $entrada_query = Entrada::query();

    $filtros_usados_paginacion = UIFiltros::getFiltersCompleteArray($entrada_query, $request->getQueryString());

    $entrada_query = UIFiltros::buildQuery($entrada_query, $request->getQueryString());
    $filtros_usados = UIFiltros::getQueryValues($entrada_query, $request->getQueryString());

    $lista_entradas = $entrada_query->orderBy('codEntrada', 'DESC')->paginate(static::Paginacion);

    $comp_filtros = $this->comp_filtros($filtros_usados);

    return view('entrada.listar', compact('lista_entradas', 'filtros_usados_paginacion', 'comp_filtros'));
  }


  public function crear()
  {
    Usuario::verificar_permiso_logeado(Permiso::Entrada_Gestionar);

    $entrada = new Entrada();
    $entrada->activo = 1;
    $title = "Registrar Entrada";
    $action = route('entrada.guardar');

    $tipos_entrada = TipoEntrada::paraSelect();
    $datos = [];
    $categorias = old('categorias', []);

    return view('entrada.creareditar', compact('entrada', 'title', 'action', 'tipos_entrada', 'datos', 'categorias'));
  }

  public function editar($id)
  {
    Usuario::verificar_permiso_logeado(Permiso::Entrada_Gestionar);

    $entrada = Entrada::with('fotos.archivo')->findOrFail($id);
    foreach ($entrada->fotos as $foto) {
      $foto->nombre_mostrar = trim((string) $foto->nombre) ?: ($entrada->anio ? "Edición {$entrada->anio}" : "");
    }

    $title = "Editar Entrada";
    $action = route('entrada.actualizar');

    $tipos_entrada = TipoEntrada::paraSelect();
    $datos = $entrada->getEstadisticas();
    $categorias = old('categorias', $entrada->getCategorias());

    return view('entrada.creareditar', compact('entrada', 'title', 'action', 'tipos_entrada', 'datos', 'categorias'));
  }

  public function guardar(Request $request)
  {
    Usuario::verificar_permiso_logeado(Permiso::Entrada_Gestionar);

    try {
      DB::beginTransaction();

      $entrada = new Entrada();
      $entrada->setDataFromRequest($request);
      if ($entrada->esSeleccionOficial()) {
        $entrada->descripcion = $this->formatearCategorias($request);
      }
      $entrada->datos_json = $this->armarDatosJson($request, $entrada);
      $entrada->codUsuarioCreador = Usuario::getUsuarioLogeado()->codUsuario;
      $entrada->fh_creacion = date('Y-m-d');
      $entrada->slug = Str::slug($request->titulo ?? '');

      $entrada->save();

      DB::commit();

      return redirect()->route('entrada.editar', $entrada->codEntrada)->with('datos_ok', 'Entrada ' . $entrada->titulo . ' registrada exitosamente');
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return redirect()->route('entrada.listar')->with('datos_error', $msj);
    }
  }

  public function actualizar(Request $request)
  {
    Usuario::verificar_permiso_logeado(Permiso::Entrada_Gestionar);

    try {
      DB::beginTransaction();

      $entrada = Entrada::findOrFail($request->codEntrada);
      $entrada->setDataFromRequest($request);
      if ($entrada->esSeleccionOficial()) {
        $entrada->descripcion = $this->formatearCategorias($request);
      }
      $entrada->slug = Str::slug($request->titulo ?? '');
      $entrada->datos_json = $this->armarDatosJson($request, $entrada);

      $entrada->save();

      // Actualizar el orden de las fotos si se enviaron
      if ($request->has('orden_foto')) {
        FotoEntrada::actualizarOrdenes($entrada->codEntrada, $request->orden_foto);
      }

      DB::commit();

      return redirect()->route('entrada.editar', $request->codEntrada)->with('datos_ok', 'Entrada ' . $entrada->titulo . ' actualizada exitosamente');
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);

      return redirect()->route('entrada.listar')->with('datos_error', $msj);
    }
  }

  private function armarDatosJson(Request $request, Entrada $entrada): ?array
  {
    if ($entrada->esEdicionActual()) {
      if ($request->has('burbuja_ubicacion') || $request->has('burbuja_fechas') || $request->has('burbuja_lugar')) {
        return [
          'ubicacion' => $request->burbuja_ubicacion ?? '',
          'fechas' => $request->burbuja_fechas ?? '',
          'lugar' => $request->burbuja_lugar ?? '',
          'fecha_inicio' => $request->fecha_inicio ?? '',
          'fecha_fin' => $request->fecha_fin ?? '',
        ];
      }
    }

    if ($entrada->esEdicionPasada()) {
      if ($request->has('stats_valor') && is_array($request->stats_valor)) {
        $stats = [];
        foreach ($request->stats_valor as $idx => $val) {
          $etiqueta = $request->stats_etiqueta[$idx] ?? '';
          $orden = isset($request->stats_orden[$idx]) && is_numeric($request->stats_orden[$idx])
            ? (int)$request->stats_orden[$idx]
            : ($idx + 1);

          if (trim((string)$val) !== '' || trim((string)$etiqueta) !== '') {
            $stats[] = [
              'orden' => $orden,
              'valor' => trim((string)$val),
              'etiqueta' => trim((string)$etiqueta),
            ];
          }
        }

        if (count($stats) > 4) {
          throw new \Exception("Solo se permite un máximo de 4 estadísticas.");
        }

        usort($stats, fn($a, $b) => ($a['orden'] ?? 0) <=> ($b['orden'] ?? 0));
        return $stats;
      }
      return [];
    }

    if ($entrada->esConvocatoria()) {
      if ($request->has('url_bases') || $request->has('url_postulacion')) {
        return [
          'url_bases' => $request->url_bases ?? '',
          'url_postulacion' => $request->url_postulacion ?? '',
        ];
      }
    }

    if ($entrada->esSeleccionOficial()) {
      $stats = [];
      if ($request->has('stats_valor') && is_array($request->stats_valor)) {
        foreach ($request->stats_valor as $idx => $val) {
          $etiqueta = $request->stats_etiqueta[$idx] ?? '';
          $orden = isset($request->stats_orden[$idx]) && is_numeric($request->stats_orden[$idx])
            ? (int)$request->stats_orden[$idx]
            : ($idx + 1);

          if (trim((string)$val) !== '' || trim((string)$etiqueta) !== '') {
            $stats[] = [
              'orden' => $orden,
              'valor' => trim((string)$val),
              'etiqueta' => trim((string)$etiqueta),
            ];
          }
        }
        if (count($stats) > 4) {
          throw new \Exception("Solo se permite un máximo de 4 estadísticas.");
        }

        usort($stats, fn($a, $b) => ($a['orden'] ?? 0) <=> ($b['orden'] ?? 0));
      }

      return [
        'url_formulario' => $request->url_formulario ?? '',
        'url_filmfreeway' => $request->url_filmfreeway ?? '',
        'estadisticas' => $stats,
      ];
    }

    if ($request->has('datos_json') && !empty($request->datos_json)) {
      return is_string($request->datos_json) ? json_decode($request->datos_json, true) : $request->datos_json;
    }

    return null;
  }

  private function formatearCategorias(Request $request): string
  {
    if (!$request->has('categorias') || !is_array($request->categorias)) {
      return '';
    }

    $items = [];
    foreach ($request->categorias as $idx => $cat) {
      $texto = trim(preg_replace('/\r\n|\r|\n/', ' ', (string)$cat));
      if ($texto !== '') {
        $orden = isset($request->categorias_orden[$idx]) && is_numeric($request->categorias_orden[$idx])
          ? (int)$request->categorias_orden[$idx]
          : ($idx + 1);

        $items[] = [
          'orden' => $orden,
          'texto' => $texto,
        ];
      }
    }

    usort($items, fn($a, $b) => ($a['orden'] ?? 0) <=> ($b['orden'] ?? 0));

    $textos = array_column($items, 'texto');
    return implode("\n", $textos);
  }

  public function eliminar($codEntrada)
  {
    Usuario::verificar_permiso_logeado(Permiso::Entrada_Gestionar);

    try {
      DB::beginTransaction();

      $entrada = Entrada::findOrFail($codEntrada);
      $name = $entrada->titulo;

      // Eliminamos las fotos vinculadas antes de borrar la entrada
      foreach ($entrada->fotos as $foto) {
        $foto->delete();
      }

      $entrada->delete();

      DB::commit();

      return redirect()->route('entrada.listar')->with('datos_ok', 'Entrada ' . $name . ' eliminada exitosamente');
    } catch (\Throwable $th) {

      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);

      return redirect()->route('entrada.listar')->with('datos_error', $msj);
    }
  }



  public function exportar_excel(Request $request)
  {
    $filename = "Reporte de Entradas.xls";
    MaracUtils::ActivarDescargaExcelSegunParametro($filename);

    $lista_entradas = Entrada::getEntradasActivas();
    return view('entrada.excel', compact('lista_entradas', 'filename'));
  }

  private function comp_filtros(array $filtros_usados): UIFiltros
  {
    $comp_filtros = new UIFiltros(false, $filtros_usados);
    $comp_filtros->activarBotonDescarga(route('entrada.exportar_excel'));

    // Filtros generados
    $comp_filtros->añadirFiltro([
      'name' => 'codEntrada',
      'label' => 'COD:',
      'show_label' => true,
      'placeholder' => 'COD',
      'type' => 'text',
      'function' => 'contains',
      'options' => [],
      'options_label_field' => '',
      'options_id_field' => null,
      'size' => 'sm',
      'max_width' => '250px',
    ]);

    $comp_filtros->añadirFiltro([
      'name' => 'titulo',
      'label' => 'Título:',
      'show_label' => true,
      'placeholder' => 'Título',
      'type' => 'text',
      'function' => 'contains',
      'options' => [],
      'options_label_field' => '',
      'options_id_field' => null,
      'size' => 'sm',
      'max_width' => '250px',
    ]);

    $comp_filtros->añadirFiltro([
      'name' => 'anio',
      'label' => 'Año:',
      'show_label' => true,
      'placeholder' => 'Año',
      'type' => 'text',
      'function' => 'equals',
      'options' => [],
      'options_label_field' => '',
      'options_id_field' => null,
      'size' => 'sm',
      'max_width' => '120px',
    ]);

    $comp_filtros->añadirFiltro([
      'name' => 'tipo',
      'label' => 'Tipo de Entrada:',
      'show_label' => true,
      'placeholder' => 'Buscar por tipo',
      'type' => 'multiple_select',
      'function' => 'in',
      'options' => TipoEntrada::paraFiltros(),
      'options_label_field' => 'label',
      'options_id_field' => 'value',
      'size' => 'sm',
      'max_width' => '250px',
    ]);

    return $comp_filtros;
  }



  public function mostrar_entradas_public(Request $request)
  {
    $entradas = Entrada::getEntradasActivas();

    $entradaPrincipal = $entradas->shift();
    $otrasEntradas = $entradas;

    $ruta_seleccionada = 'home';

    return view('public.index', compact('entradaPrincipal', 'otrasEntradas', 'ruta_seleccionada'));
  }

  public function inv_form_foto($codEntrada, $codFoto)
  {
    Usuario::verificar_permiso_logeado(Permiso::Entrada_Gestionar);

    $entrada = Entrada::findOrFail($codEntrada);
    if ($codFoto == 0) {
      $foto = new FotoEntrada();
      $titulo_modal = "Agregar Nueva Foto a la Galería";
    } else {
      $foto = FotoEntrada::findOrFailByEntrada($codEntrada, $codFoto);
      $titulo_modal = "Editar Foto de la Galería";
    }
    return view('entrada.inv_modal_foto', compact('entrada', 'foto', 'titulo_modal'));
  }

  public function guardarFoto(Request $request, $codEntrada)
  {
    Usuario::verificar_permiso_logeado(Permiso::Entrada_Gestionar);

    try {
      DB::beginTransaction();

      $entrada = Entrada::findOrFail($codEntrada);

      if ($request->filled('codFoto')) {
        $foto = FotoEntrada::findOrFailByEntrada($entrada->codEntrada, $request->codFoto);
        $mensaje = 'Foto actualizada exitosamente.';
      } else {
        $foto = new FotoEntrada();
        $foto->codEntrada = $entrada->codEntrada;
        $foto->orden = FotoEntrada::getSiguienteOrden($entrada->codEntrada);
        $mensaje = 'Foto guardada exitosamente.';
      }

      $foto->setDataFromRequest($request);
      $foto->save();

      DB::commit();

      return redirect()->route('entrada.editar', $entrada->codEntrada)->with('datos_ok', $mensaje);
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return redirect()->route('entrada.editar', $codEntrada)->with('datos_error', $msj);
    }
  }

  public function eliminarFoto($codEntrada, $codFoto)
  {
    Usuario::verificar_permiso_logeado(Permiso::Entrada_Gestionar);

    try {
      DB::beginTransaction();

      $foto = FotoEntrada::findOrFailByEntrada($codEntrada, $codFoto);
      $foto->delete();

      DB::commit();

      return redirect()->route('entrada.editar', $codEntrada)->with('datos_ok', 'Foto eliminada exitosamente.');
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return redirect()->route('entrada.editar', $codEntrada)->with('datos_error', $msj);
    }
  }
}
