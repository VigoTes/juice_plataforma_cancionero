<?php

namespace App\Http\Controllers;

use App\Models\Cancion;
use App\Models\Usuario;
use App\Utils\Configuracion;
use App\Utils\Permiso;

class PublicController extends Controller
{
  /* Listado del cancionero: solo canciones visibles con al menos una versión visible */
  public function listado()
  {
    $canciones = Cancion::getVisiblesParaWeb();
    return view('public.listado', compact('canciones'));
  }

  /*
    Ficha de una canción. Una canción oculta solo la puede ver quien gestiona canciones
    en el panel (botón "Ver en la web"), con un aviso de vista previa.
  */
  public function cancion(string $slug)
  {
    $cancion = Cancion::findBySlug($slug);
    if (!$cancion) {
      abort(404);
    }

    $es_vista_previa = false;
    if (!$cancion->sePuedeVerEnWeb()) {
      if (!static::puedeGestionarCanciones()) {
        abort(404);
      }
      $es_vista_previa = true;
    }

    $cancion->load(['versionesVisibles', 'enlaces']);
    $version_principal = $cancion->getVersionPrincipal();

    $respuesta = response()->view('public.cancion', compact('cancion', 'version_principal', 'es_vista_previa'));
    if ($es_vista_previa) {
      $respuesta->header('Cache-Control', 'no-store, private')->header('X-Robots-Tag', 'noindex, nofollow');
    }
    return $respuesta;
  }

  private static function puedeGestionarCanciones(): bool
  {
    try {
      return Usuario::hayUsuarioLogeado() && Usuario::getUsuarioLogeado()->puede(Permiso::Cancion_Gestionar);
    } catch (\Throwable $th) {
      return false;
    }
  }

  public function sitemap()
  {
    $urls = [route('public.listado')];
    foreach (Cancion::getVisiblesParaWeb() as $cancion) {
      $urls[] = $cancion->getUrlPublica();
    }

    return response()->view('public.sitemap', compact('urls'))->header('Content-Type', 'application/xml');
  }

  public function robots()
  {
    $texto = "User-agent: *\nDisallow: /admin\n\nSitemap: " . url('/sitemap.xml') . "\n";
    return response($texto)->header('Content-Type', 'text/plain');
  }
}
