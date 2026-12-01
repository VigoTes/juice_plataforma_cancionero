<?php

namespace App\Utils;

use App\Models\Usuario;
use Illuminate\Support\Fluent;
use ArrayAccess;
use Exception;
use ReflectionClass;

/*
  Esta clase sirve para establecer los origenes de archivos generales,
*/

class OrigenArchivoGeneral extends Fluent implements ArrayAccess
{
  public string $tabla;
  public string $columna;

  public function __construct(string $codigo_origen)
  {
    $pos_separador = strpos($codigo_origen, "_");
    $tabla = substr($codigo_origen, 0, $pos_separador);
    $columna = substr($codigo_origen, $pos_separador + 1);
    $this->tabla = $tabla;
    $this->columna = $columna;
  }

  public function getCodigo(): string
  {
    return $this->tabla . "_" . $this->columna;
  }

  /*
  SOLO LOS DEFINIMOS AQUI, abajo se jala de forma automatica gracias a ReflectionClass
  Muy importante: no definir otras constantes  que no sean origenes
  */
  const Usuario_codArchivoFoto         = "usuario__codArchivoFoto";
  const FotoCarousel_codArchivoDesktop = "foto_carousel__codArchivoDesktop";
  const FotoEntrada_codArchivo         = "foto_entrada__codArchivo";
  const Entrada_codArchivoFoto         = "entrada__codArchivoFoto";
  const Entrada_codArchivoDoc          = "entrada__codArchivoDoc";

  const SeccionHero_codArchivoDesktop  = "seccion_hero__codArchivoDesktop";
  const SeccionHero_codArchivoMobile   = "seccion_hero__codArchivoMobile";



  // retorna un array de los posibles origenes de archivos generales (que tienen relacion con un archivo general)
  public static function GetOrigenes(): array
  {
    $reflection = new ReflectionClass(OrigenArchivoGeneral::class);
    $codigos = $reflection->getConstants(); // Obtener todas las constantes (sin importar visibilidad)

    $origenes = [];
    foreach ($codigos as $codigo) {

      $origenes[] = new OrigenArchivoGeneral($codigo);
    }

    return $origenes;
  }

  /* retornamos un array asociativo que javascript leerá como un objeto para ser utilizado en el front de forma sencilla */
  public static function GetOrigenesParaFront(): array
  {
    $arr = [];
    foreach (static::GetOrigenes() as $origen) {
      $code = $origen->getCodigo();
      $arr[$code] = $code;
    }
    return $arr;
  }

  public static function FindOrigenObjectByCodigo(string $codigo_origen): OrigenArchivoGeneral
  {
    foreach (static::GetOrigenes() as $origen_existente) {
      if ($origen_existente->getCodigo() == $codigo_origen) {
        return $origen_existente;
      }
    }
    throw new Exception("No se encontro el origen con el codigo $codigo_origen");
  }
}
