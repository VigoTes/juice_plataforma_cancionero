<?php

namespace App\Utils;

use App\Models\ParametroSistema;
use Illuminate\Database\Eloquent\Model;
use League\CommonMark\Util\Configuration;

class Configuracion
{
  const estamosEnMantenimiento = false;


  const pesoMaximoArchivoMB = 10;

  // Datos del artista para el sitio público (pie de página, Open Graph y datos estructurados)
  const nombreArtista = 'Juguito de Maracuyá';
  const correoArtista = 'juguito.maracuya.music@gmail.com';
  const responsableArtista = 'Diego Vigo';
  const instagramArtista = 'https://www.instagram.com/juguito.maracuya/';

  /** URL canónica de la página actual, sin query string. Toma el dominio de APP_URL. */
  public static function urlCanonica(): string
  {
    return url()->current();
  }

  /** Datos estructurados schema.org del artista (JSON-LD para Google) */
  public static function datosEstructuradosArtista(): array
  {
    return [
      '@context' => 'https://schema.org',
      '@type' => 'MusicGroup',
      'name' => self::nombreArtista,
      'url' => url('/'),
      'email' => self::correoArtista,
      'sameAs' => [self::instagramArtista],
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
