<?php

namespace App\Utils;

use App\Models\ParametroSistema;
use Illuminate\Database\Eloquent\Model;
use League\CommonMark\Util\Configuration;

class Configuracion
{
  const estamosEnMantenimiento = false;


  const pesoMaximoArchivoMB = 10;

  // Dominio definitivo del sitio público: base de las URLs canónicas, el sitemap y robots.txt.
  const dominioPublico = 'https://aynimation.com';

  /** URL canónica (siempre https://aynimation.com, sin query string) de la página actual. */
  public static function urlCanonica(): string
  {
    $ruta = trim(request()->path(), '/');
    return self::dominioPublico . ($ruta === '' ? '/' : '/' . $ruta);
  }

  /** Datos estructurados schema.org de la organización (JSON-LD para Google): nombre, logo y redes. */
  public static function datosEstructuradosOrganizacion(): array
  {
    return [
      '@context' => 'https://schema.org',
      '@type' => 'Organization',
      'name' => 'Aynimation',
      'alternateName' => 'Aynimation — Festival de Animación',
      'url' => self::dominioPublico . '/',
      'logo' => self::dominioPublico . '/img/icon-512.png',
      'email' => 'aynimationfest@gmail.com',
      'sameAs' => [
        'https://www.facebook.com/aynimationfest',
        'https://www.instagram.com/aynimationfest/',
        'https://www.youtube.com/@aynimationfest',
        'https://www.tiktok.com/@aynimationfest',
      ],
    ];
  }

  //https://dniruc.apisperu.com/api/v1/ruc/
  public static function getTokenParaAPISunat()
  {
    return env('TOKEN_API_SUNAT');
  }

  public static function BuildErrorMessage($codError): string
  {
    return "Hubo un error inesperado, contáctese con el administrador del sistema brindándole el código " . $codError;
  }


  public static function enProduccion()
  {
    return ParametroSistema::getEntorno() == 'produccion';
  }


  //campo necesario en true para correr tests
  //define si se muestran o no algunos inputs que usamos como Hidden para almacenar variables

  public static function mostrarInputsEscondidos()
  {
    $valor = ParametroSistema::getParametroSistema("mostrar_inputs_escondidos")->valor;
    return $valor == 'true';
  }







  public static function getRutaLogo()
  {
    $logo_url = ParametroSistema::getParametroSistema('ruta_logo_pdf')->valor;
    return $logo_url;
  }


  public static function estaEnProduccionTexto()
  {

    return Configuracion::enProduccion() ? "SI " : "NO";
  }



  public static function getInputTextOHidden()
  {
    if (!Configuracion::mostrarInputsEscondidos())
      return "hidden";

    return "text";
  }

  public static function getDisplayNone()
  {
    if (!Configuracion::mostrarInputsEscondidos())
      return "display: none;";
  }



  public static function getRutaFondoMembretadoConstanciaInscripcion()
  {
    $ruta_proyecto = env('PROYECT_FOLDER');
    return $ruta_proyecto . "/public/img/marca_agua_constancia.png";
  }


  const mensajeErrorEstandar = "Ha ocurrido un error inesperado. Contacte con el administrador del sistema brindándole el Código de error ";
  public static function getMensajeError($codError)
  {

    //pasamos el error a formato con 4 cifras
    $formateado = $codError;
    return Configuracion::mensajeErrorEstandar . $formateado . " .";
  }
}
