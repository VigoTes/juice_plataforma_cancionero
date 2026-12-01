<?php

namespace App\Http\Controllers;

use App\Models\Entrada;
use App\Models\SeccionHero;
use App\Utils\Configuracion;

class PublicController extends Controller
{
  public function home()
  {
    $hero = SeccionHero::getByCodigo('home');
    $seleccion = Entrada::getSeleccionOficialActiva();
    $anio = ($seleccion && !empty($seleccion->anio)) ? (string) $seleccion->anio : '';
    $edicionActual = Entrada::getEdicionActual();
    $datosEvento = $edicionActual ? $edicionActual->getDatosEstructuradosEvento() : null;

    return view('public.index', compact('hero', 'anio', 'datosEvento'));
  }

  public function prani()
  {
    $hero = SeccionHero::getByCodigo('prani');
    $convocatoria = Entrada::getConvocatoriaActiva();
    $asesores = Entrada::getAsesores();

    return view('public.prani', compact('hero', 'convocatoria', 'asesores'));
  }

  public function seleccionOficial()
  {
    $hero = SeccionHero::getByCodigo('seleccion_oficial');
    $seleccion = Entrada::getSeleccionOficialActiva();
    $jurados = Entrada::getJurados();

    return view('public.seleccion_oficial', compact('hero', 'seleccion', 'jurados'));
  }

  public function ediciones()
  {
    $hero = SeccionHero::getByCodigo('ediciones');
    $edicionActual = Entrada::getEdicionActual();
    $edicionesPasadas = Entrada::getEdicionesPasadas();
    $aliados = Entrada::getAliados();
    $datosEvento = $edicionActual ? $edicionActual->getDatosEstructuradosEvento() : null;

    return view('public.ediciones', compact('hero', 'edicionActual', 'edicionesPasadas', 'aliados', 'datosEvento'));
  }

  public function sitemap()
  {
    $urls = array_map(fn($ruta) => Configuracion::dominioPublico . $ruta, [
      '/',
      '/prani',
      '/seleccion-oficial',
      '/ediciones',
    ]);

    return response()->view('public.sitemap', compact('urls'))->header('Content-Type', 'application/xml');
  }
}
