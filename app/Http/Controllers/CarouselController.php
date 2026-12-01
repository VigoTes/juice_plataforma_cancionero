<?php

namespace App\Http\Controllers;

use App\Models\ArchivoGeneral;
use App\UI\UIFiltros;
use App\Models\Carousel;
use App\Models\FotoCarousel;
use App\Models\ErrorSistema;
use App\Models\Usuario;
use App\Utils\OrigenArchivoGeneral;
use App\Utils\Permiso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Exception;

class CarouselController extends Controller
{
  const Paginacion = 25;

  public function listar(Request $request)
  {
    Usuario::verificar_permiso_logeado(Permiso::Carousel_Gestionar);
    $carousel_query = Carousel::query();

    $filtros_usados_paginacion = UIFiltros::getFiltersCompleteArray($carousel_query, $request->getQueryString());

    $carousel_query = UIFiltros::buildQuery($carousel_query, $request->getQueryString());
    $filtros_usados = UIFiltros::getQueryValues($carousel_query, $request->getQueryString());

    $lista_carousels = $carousel_query->orderBy('codCarousel', 'DESC')->paginate(static::Paginacion);

    $comp_filtros = $this->comp_filtros($filtros_usados);

    return view('carousel.listar', compact('lista_carousels', 'filtros_usados_paginacion', 'comp_filtros'));
  }

  public function crear()
  {
    Usuario::verificar_permiso_logeado(Permiso::Carousel_Gestionar);

    $carousel = new Carousel();
    $carousel->activo = 1;
    $title = "Registrar Carousel";
    $action = route('carousel.guardar');

    return view('carousel.creareditar', compact('carousel', 'title', 'action'));
  }

  public function editar($id)
  {
    Usuario::verificar_permiso_logeado(Permiso::Carousel_Gestionar);

    $carousel = Carousel::with('fotos')->findOrFail($id);
    $title = "Editar Carousel";
    $action = route('carousel.actualizar');

    return view('carousel.creareditar', compact('carousel', 'title', 'action'));
  }

  public function guardar(Request $request)
  {
    Usuario::verificar_permiso_logeado(Permiso::Carousel_Gestionar);

    try {
      DB::beginTransaction();

      $codigoLimpio = $this->limpiarCodigoUnico($request->codigo_unico);

      // Validar que el código no exista
      if (Carousel::existeCodigoUnico($codigoLimpio)) {
        throw new Exception("El código único '$codigoLimpio' ya está en uso por otro Carousel.");
      }

      $carousel = new Carousel();
      $carousel->setDataFromRequest($request);
      $carousel->codigo_unico = $codigoLimpio;
      $carousel->save();

      DB::commit();

      return redirect()->route('carousel.editar', $carousel->codCarousel)->with('datos_ok', 'Carousel ' . $carousel->nombre . ' registrado exitosamente');
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return redirect()->route('carousel.listar')->with('datos_error', $msj);
    }
  }

  public function actualizar(Request $request)
  {
    Usuario::verificar_permiso_logeado(Permiso::Carousel_Gestionar);

    try {
      DB::beginTransaction();

      $codigoLimpio = $this->limpiarCodigoUnico($request->codigo_unico);

      // Validar que el código no exista en OTRO registro
      if (Carousel::existeCodigoUnico($codigoLimpio, $request->codCarousel)) {
        throw new Exception("El código único '$codigoLimpio' ya está en uso por otro Carousel.");
      }

      $carousel = Carousel::findOrFail($request->codCarousel);
      $carousel->setDataFromRequest($request);
      $carousel->codigo_unico = $codigoLimpio;
      $carousel->save();

      // Actualizar el orden de las fotos si se enviaron
      if ($request->has('orden_foto')) {
        foreach ($request->orden_foto as $codFoto => $orden) {
          FotoCarousel::where('codFoto', $codFoto)->where('codCarousel', $carousel->codCarousel)->update(['orden' => (int) $orden]);
        }
      }

      DB::commit();

      return redirect()->route('carousel.editar', $carousel->codCarousel)->with('datos_ok', 'Carousel ' . $carousel->nombre . ' actualizado exitosamente');
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return redirect()->route('carousel.listar')->with('datos_error', $msj);
    }
  }

  public function eliminar($codCarousel)
  {
    Usuario::verificar_permiso_logeado(Permiso::Carousel_Gestionar);

    try {
      DB::beginTransaction();

      $carousel = Carousel::findOrFail($codCarousel);
      $name = $carousel->nombre;

      // Eliminamos las fotos vinculadas antes de borrar el carousel
      foreach ($carousel->fotos as $foto) {
        $foto->delete();
      }
      $carousel->delete();

      DB::commit();

      return redirect()->route('carousel.listar')->with('datos_ok', 'Carousel ' . $name . ' eliminado exitosamente');
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return redirect()->route('carousel.listar')->with('datos_error', $msj);
    }
  }

  private function comp_filtros(array $filtros_usados): UIFiltros
  {
    $comp_filtros = new UIFiltros(false, $filtros_usados);

    $comp_filtros->añadirFiltro([
      'name' => 'codigo_unico',
      'label' => 'Código Único:',
      'show_label' => true,
      'placeholder' => 'Ej: home_principal',
      'type' => 'text',
      'function' => 'contains',
      'options' => [],
      'options_label_field' => '',
      'options_id_field' => null,
      'size' => 'sm',
      'max_width' => '250px',
    ]);

    $comp_filtros->añadirFiltro([
      'name' => 'nombre',
      'label' => 'Nombre:',
      'show_label' => true,
      'placeholder' => 'Nombre del Carousel',
      'type' => 'text',
      'function' => 'contains',
      'options' => [],
      'options_label_field' => '',
      'options_id_field' => null,
      'size' => 'sm',
      'max_width' => '250px',
    ]);

    return $comp_filtros;
  }

  /**
   * Fuerza el código a minúsculas, sin tildes, solo letras y números
   */
  private function limpiarCodigoUnico($cadena)
  {
    $limpio = Str::ascii($cadena); // Quita tildes y caracteres especiales UTF-8
    $limpio = strtolower($limpio);
    $limpio = preg_replace('/[^a-z0-9_]/', '', $limpio); // Deja solo alfanuméricos
    return $limpio;
  }

  public function inv_form_foto($codCarousel, $codFoto)
  {
    Usuario::verificar_permiso_logeado(Permiso::Carousel_Gestionar);

    $carousel = Carousel::findOrFail($codCarousel);
    if ($codFoto == 0) {
      $foto = new FotoCarousel();
      $titulo_modal = "Agregar Nueva Foto al Carousel";
    } else {
      $foto = FotoCarousel::where('codCarousel', $codCarousel)->where('codFoto', $codFoto)->firstOrFail();
      $titulo_modal = "Editar Foto del Carousel";
    }
    return view('carousel.inv_modal_foto', compact('carousel', 'foto', 'titulo_modal'));
  }

  public function guardarFoto(Request $request, $codCarousel)
  {
    Usuario::verificar_permiso_logeado(Permiso::Carousel_Gestionar);

    try {
      DB::beginTransaction();

      $carousel = Carousel::findOrFail($codCarousel);

      if ($request->filled('codFoto')) {
          $foto = FotoCarousel::where('codCarousel', $carousel->codCarousel)->where('codFoto', $request->codFoto)->firstOrFail();
          $mensaje = 'Foto actualizada exitosamente.';
      } else {
          $foto = new FotoCarousel();
          $foto->codCarousel = $carousel->codCarousel;
          // Obtener el orden máximo + 1
          $maxOrden = FotoCarousel::where('codCarousel', $carousel->codCarousel)->max('orden') ?? 0;
          $foto->orden = $maxOrden + 1;
          $mensaje = 'Foto guardada exitosamente.';
      }

      $foto->nombre = $request->nombre;
      $foto->url = $request->url;
      $foto->activo = $request->activo_foto ?? 1;

      // Procesar imágenes
      if ($request->hasFile('img_desktop')) {
        $archivoGen = ArchivoGeneral::GenerarArchivoGeneral($request->file('img_desktop'), OrigenArchivoGeneral::FotoCarousel_codArchivoDesktop, Usuario::getUsuarioLogeado());
        $foto->codArchivoDesktop = $archivoGen->getId();
      }



      $foto->save();

      DB::commit();

      return redirect()->route('carousel.editar', $carousel->codCarousel)->with('datos_ok', $mensaje);
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return redirect()->route('carousel.editar', $codCarousel)->with('datos_error', $msj);
    }
  }

  public function eliminarFoto($codCarousel, $codFoto)
  {
    Usuario::verificar_permiso_logeado(Permiso::Carousel_Gestionar);

    try {
      DB::beginTransaction();

      $foto = FotoCarousel::where('codCarousel', $codCarousel)->where('codFoto', $codFoto)->firstOrFail();

      $foto->delete();

      DB::commit();

      return redirect()->route('carousel.editar', $codCarousel)->with('datos_ok', 'Foto eliminada exitosamente.');
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return redirect()->route('carousel.editar', $codCarousel)->with('datos_error', $msj);
    }
  }


}
