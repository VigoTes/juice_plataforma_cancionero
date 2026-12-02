<?php

namespace App\Http\Controllers;

use App\Enums\EstadoCancion;
use App\Enums\PlataformaEnlace;
use App\Exceptions\ErrorValidacion;
use App\Models\Cancion;
use App\Models\EnlaceCancion;
use App\Models\Usuario;
use App\Models\VersionCancion;
use App\Utils\AlmacenCancionero;
use App\Utils\Permiso;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CancionController extends Controller
{

  public function listar()
  {
    Usuario::verificar_permiso_logeado(Permiso::Cancion_Gestionar);

    $lista_canciones = Cancion::query()
      ->withCount(['versiones', 'versionesVisibles', 'enlaces'])
      ->orderBy('orden', 'ASC')
      ->orderBy('titulo', 'ASC')
      ->get();

    return view('cancion.listar', compact('lista_canciones'));
  }

  public function crear()
  {
    Usuario::verificar_permiso_logeado(Permiso::Cancion_Gestionar);

    $cancion = new Cancion();
    $cancion->estado = EstadoCancion::Inedita;
    $cancion->visible = 0;
    $cancion->orden = ((int) Cancion::query()->max('orden')) + 1;

    $title = "Registrar canción";
    $action = route('cancion.guardar');
    $enlaces = [];

    return view('cancion.creareditar', $this->datosFormulario(compact('cancion', 'title', 'action', 'enlaces')));
  }

  public function editar($id)
  {
    Usuario::verificar_permiso_logeado(Permiso::Cancion_Gestionar);

    $cancion = Cancion::with(['versiones', 'enlaces'])->findOrFail($id);
    $title = "Editar canción";
    $action = route('cancion.actualizar');
    $enlaces = $cancion->enlaces;

    return view('cancion.creareditar', $this->datosFormulario(compact('cancion', 'title', 'action', 'enlaces')));
  }

  private function datosFormulario(array $datos): array
  {
    $datos['estados'] = EstadoCancion::paraSelect();
    $datos['plataformas'] = PlataformaEnlace::paraSelect();
    $datos['acciones_por_defecto'] = PlataformaEnlace::GetAccionesPorDefecto();
    $datos['peso_maximo_portada_mb'] = AlmacenCancionero::PesoMaximoPortadaMB;
    return $datos;
  }

  public function guardar(Request $request)
  {
    Usuario::verificar_permiso_logeado(Permiso::Cancion_Gestionar);

    $portada_guardada = null;
    try {
      DB::beginTransaction();

      $cancion = new Cancion();
      $cancion->setDataFromRequest($request);
      $cancion->verificarSlugUnico();
      $cancion->fh_creacion = date('Y-m-d H:i:s');
      $cancion->codUsuarioCreador = Usuario::getUsuarioLogeado()->codUsuario;

      if ($request->hasFile('portada')) {
        $portada_guardada = AlmacenCancionero::guardarPortada($request->file('portada'), $cancion->slug);
        $cancion->portada = $portada_guardada;
      }
      $cancion->save();

      $this->sincronizarEnlaces($cancion, $request);

      DB::commit();

      return redirect()->route('cancion.editar', $cancion->codCancion)
        ->with('datos_ok', 'Canción ' . $cancion->titulo . ' registrada. Ahora sube sus versiones en MP3.');
    } catch (\Throwable $th) {
      DB::rollBack();
      AlmacenCancionero::eliminar($portada_guardada);
      $msj = ErrorValidacion::mensajeParaUsuario($th);
      return redirect()->route('cancion.crear')->withInput()->with('datos_error', $msj);
    }
  }

  public function actualizar(Request $request)
  {
    Usuario::verificar_permiso_logeado(Permiso::Cancion_Gestionar);

    $portada_guardada = null;
    try {
      DB::beginTransaction();

      $cancion = Cancion::findOrFail($request->codCancion);
      $cancion->setDataFromRequest($request);
      $cancion->verificarSlugUnico();

      $portada_anterior = null;
      if ($request->hasFile('portada')) {
        $portada_guardada = AlmacenCancionero::guardarPortada($request->file('portada'), $cancion->slug);
        $portada_anterior = $cancion->portada;
        $cancion->portada = $portada_guardada;
      }
      $cancion->save();

      $this->sincronizarEnlaces($cancion, $request);

      DB::commit();

      // Se borra la portada vieja solo cuando la BD ya apunta a la nueva
      AlmacenCancionero::eliminar($portada_anterior);

      $msj = 'Canción ' . $cancion->titulo . ' actualizada.';
      if ($cancion->visible == 1 && !$cancion->sePuedeVerEnWeb()) {
        $msj .= ' Ojo: aún no aparece en la web porque no tiene ninguna versión visible.';
      }
      return redirect()->route('cancion.editar', $cancion->codCancion)->with('datos_ok', $msj);
    } catch (\Throwable $th) {
      DB::rollBack();
      AlmacenCancionero::eliminar($portada_guardada);
      $msj = ErrorValidacion::mensajeParaUsuario($th);
      return redirect()->route('cancion.editar', $request->codCancion)->withInput()->with('datos_error', $msj);
    }
  }

  private function sincronizarEnlaces(Cancion $cancion, Request $request)
  {
    EnlaceCancion::sincronizarDesdeFormulario(
      $cancion,
      (array) $request->input('enlace_plataforma', []),
      (array) $request->input('enlace_nombre', []),
      (array) $request->input('enlace_accion', []),
      (array) $request->input('enlace_url', [])
    );
  }

  public function quitar_portada($codCancion)
  {
    Usuario::verificar_permiso_logeado(Permiso::Cancion_Gestionar);

    try {
      $cancion = Cancion::findOrFail($codCancion);
      $portada = $cancion->portada;
      $cancion->portada = null;
      $cancion->save();
      AlmacenCancionero::eliminar($portada);

      return redirect()->route('cancion.editar', $codCancion)->with('datos_ok', 'Portada eliminada.');
    } catch (\Throwable $th) {
      $msj = ErrorValidacion::mensajeParaUsuario($th);
      return redirect()->route('cancion.editar', $codCancion)->with('datos_error', $msj);
    }
  }

  public function eliminar($codCancion)
  {
    Usuario::verificar_permiso_logeado(Permiso::Cancion_Gestionar);

    try {
      DB::beginTransaction();

      $cancion = Cancion::findOrFail($codCancion);
      $titulo = $cancion->titulo;
      $cancion->eliminarConTodo();

      DB::commit();

      return redirect()->route('cancion.listar')->with('datos_ok', 'Canción ' . $titulo . ' eliminada junto con sus versiones.');
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorValidacion::mensajeParaUsuario($th);
      return redirect()->route('cancion.listar')->with('datos_error', $msj);
    }
  }


  /* ************************************ VERSIONES ************************************ */

  public function crear_version($codCancion)
  {
    Usuario::verificar_permiso_logeado(Permiso::Cancion_Gestionar);

    $cancion = Cancion::findOrFail($codCancion);
    $version = new VersionCancion();
    $version->visible = 1;
    $version->es_principal = $cancion->versiones()->count() == 0 ? 1 : 0;
    $version->orden = VersionCancion::getSiguienteOrden($codCancion);

    $title = "Nueva versión de " . $cancion->titulo;
    $action = route('cancion.version.guardar', $codCancion);

    return view('cancion.version_creareditar', $this->datosFormularioVersion(compact('cancion', 'version', 'title', 'action')));
  }

  public function editar_version($codCancion, $codVersion)
  {
    Usuario::verificar_permiso_logeado(Permiso::Cancion_Gestionar);

    $cancion = Cancion::findOrFail($codCancion);
    $version = VersionCancion::findOrFailByCancion($codCancion, $codVersion);

    $title = "Editar versión de " . $cancion->titulo;
    $action = route('cancion.version.actualizar', $codCancion);

    return view('cancion.version_creareditar', $this->datosFormularioVersion(compact('cancion', 'version', 'title', 'action')));
  }

  private function datosFormularioVersion(array $datos): array
  {
    $datos['peso_maximo_audio_mb'] = AlmacenCancionero::PesoMaximoAudioMB;
    $datos['limite_php_mb'] = static::getLimiteSubidaPhpMB();
    return $datos;
  }

  public function guardar_version(Request $request, $codCancion)
  {
    Usuario::verificar_permiso_logeado(Permiso::Cancion_Gestionar);

    $audio_guardado = null;
    try {
      DB::beginTransaction();

      $cancion = Cancion::findOrFail($codCancion);
      if (!$request->hasFile('archivo')) {
        throw new ErrorValidacion(static::mensajeSinArchivo());
      }

      $version = new VersionCancion();
      $version->codCancion = $cancion->codCancion;
      $version->setDataFromRequest($request);

      $audio_guardado = AlmacenCancionero::guardarAudio($request->file('archivo'), $cancion->slug);
      $version->archivo = $audio_guardado;
      $version->asignarOnda($request->onda);

      // La primera versión de la canción siempre queda como principal
      if (!$cancion->versiones()->exists()) {
        $version->es_principal = 1;
      }
      $version->save();

      if ($version->es_principal == 1) {
        $version->quitarPrincipalALasDemas();
      }

      DB::commit();

      return redirect()->route('cancion.editar', $codCancion)->with('datos_ok', 'Versión ' . $version->nombre . ' subida.');
    } catch (\Throwable $th) {
      DB::rollBack();
      AlmacenCancionero::eliminar($audio_guardado);
      $msj = ErrorValidacion::mensajeParaUsuario($th);
      return redirect()->route('cancion.version.crear', $codCancion)->withInput()->with('datos_error', $msj);
    }
  }

  public function actualizar_version(Request $request, $codCancion)
  {
    Usuario::verificar_permiso_logeado(Permiso::Cancion_Gestionar);

    $audio_guardado = null;
    try {
      DB::beginTransaction();

      $cancion = Cancion::findOrFail($codCancion);
      $version = VersionCancion::findOrFailByCancion($codCancion, $request->codVersion);
      $version->setDataFromRequest($request);

      $audio_anterior = null;
      if ($request->hasFile('archivo')) {
        $audio_guardado = AlmacenCancionero::guardarAudio($request->file('archivo'), $cancion->slug);
        $audio_anterior = $version->archivo;
        $version->archivo = $audio_guardado;
        $version->asignarOnda($request->onda);
      }
      $version->save();

      if ($version->es_principal == 1) {
        $version->quitarPrincipalALasDemas();
      }

      DB::commit();

      AlmacenCancionero::eliminar($audio_anterior);

      return redirect()->route('cancion.editar', $codCancion)->with('datos_ok', 'Versión ' . $version->nombre . ' actualizada.');
    } catch (\Throwable $th) {
      DB::rollBack();
      AlmacenCancionero::eliminar($audio_guardado);
      $msj = ErrorValidacion::mensajeParaUsuario($th);
      return redirect()->route('cancion.version.editar', [$codCancion, $request->codVersion])->withInput()->with('datos_error', $msj);
    }
  }

  public function marcar_principal_version($codCancion, $codVersion)
  {
    Usuario::verificar_permiso_logeado(Permiso::Cancion_Gestionar);

    try {
      DB::beginTransaction();

      $version = VersionCancion::findOrFailByCancion($codCancion, $codVersion);
      $version->es_principal = 1;
      $version->save();
      $version->quitarPrincipalALasDemas();

      DB::commit();
      return redirect()->route('cancion.editar', $codCancion)->with('datos_ok', 'Ahora ' . $version->nombre . ' es la versión principal.');
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorValidacion::mensajeParaUsuario($th);
      return redirect()->route('cancion.editar', $codCancion)->with('datos_error', $msj);
    }
  }

  public function cambiar_visible_version($codCancion, $codVersion)
  {
    Usuario::verificar_permiso_logeado(Permiso::Cancion_Gestionar);

    try {
      $version = VersionCancion::findOrFailByCancion($codCancion, $codVersion);
      $version->visible = $version->visible == 1 ? 0 : 1;
      $version->save();

      $texto = $version->visible == 1 ? 'visible en la web' : 'oculta (no se borró)';
      return redirect()->route('cancion.editar', $codCancion)->with('datos_ok', 'Versión ' . $version->nombre . ' ' . $texto . '.');
    } catch (\Throwable $th) {
      $msj = ErrorValidacion::mensajeParaUsuario($th);
      return redirect()->route('cancion.editar', $codCancion)->with('datos_error', $msj);
    }
  }

  public function eliminar_version($codCancion, $codVersion)
  {
    Usuario::verificar_permiso_logeado(Permiso::Cancion_Gestionar);

    try {
      DB::beginTransaction();

      $version = VersionCancion::findOrFailByCancion($codCancion, $codVersion);
      $nombre = $version->nombre;
      $version->eliminarConArchivo();

      DB::commit();
      return redirect()->route('cancion.editar', $codCancion)->with('datos_ok', 'Versión ' . $nombre . ' eliminada.');
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorValidacion::mensajeParaUsuario($th);
      return redirect()->route('cancion.editar', $codCancion)->with('datos_error', $msj);
    }
  }

  /* Si el MP3 supera post_max_size, PHP descarta todo el formulario y no llega ningún archivo */
  private static function mensajeSinArchivo(): string
  {
    return "No llegó ningún MP3. Si elegiste uno, probablemente supera el límite de subida del servidor (" .
      static::getLimiteSubidaPhpMB() . " MB): sube upload_max_filesize y post_max_size en php.ini.";
  }

  public static function getLimiteSubidaPhpMB(): int
  {
    $aBytes = function ($valor) {
      $valor = trim((string) $valor);
      $numero = (float) $valor;
      return match (strtolower(substr($valor, -1))) {
        'g' => $numero * 1024 * 1024 * 1024,
        'm' => $numero * 1024 * 1024,
        'k' => $numero * 1024,
        default => $numero,
      };
    };
    $limite = min($aBytes(ini_get('upload_max_filesize')), $aBytes(ini_get('post_max_size')));
    return (int) floor($limite / 1024 / 1024);
  }
}
