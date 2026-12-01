<?php

namespace App\Enums;

class TipoEntrada
{
  public $codigo;
  public $nombre;
  public $descripcion;

  public function __construct($codigo)
  {
    $this->codigo = $codigo;
    $nombres = static::GetNombresAparentes();
    $this->nombre = $nombres[$codigo] ?? $codigo;
    $descripciones = static::getDescripciones();
    $this->descripcion = $descripciones[$codigo] ?? '';
  }

  const EdicionActual          = 'edicion_actual';
  const EdicionPasada          = 'edicion_pasada';
  const Convocatoria           = 'convocatoria_prani';
  const SeleccionOficial       = 'seleccion_oficial';
  const Asesor                 = 'asesor';
  const Jurado                 = 'jurado';
  const Aliado                 = 'aliado';

  public static function GetNombresAparentes()
  {
    return [
      self::EdicionActual         => 'Edición Actual',
      self::EdicionPasada         => 'Edición Pasada',
      self::Convocatoria          => 'Convocatoria Prani',
      self::SeleccionOficial      => 'Selección Oficial',
      self::Asesor                => 'Asesor',
      self::Jurado                => 'Jurado',
      self::Aliado                => 'Aliado',
    ];
  }

  /* 
  retorna un array en el que cada elemento tiene un label y value
   */
  public static function GetNombresParaFiltros(): array
  {
    $array = [];
    foreach (static::GetNombresAparentes() as $key => $value) {
      $array[] = [
        'label' => $value,
        'value' => $key,
      ];
    }
    return $array;
  }

  public static function getDescripciones()
  {
    return [
      self::EdicionActual         => 'Información y configuración de la edición actual del festival.',
      self::EdicionPasada         => 'Ediciones anteriores del festival.',
      self::Convocatoria          => 'Convocatoria del programa Prani (asesorías de animación).',
      self::SeleccionOficial      => 'Configuración de la convocatoria y categorías de Selección Oficial.',
      self::Asesor                => 'Asesores de la convocatoria Prani.',
      self::Jurado                => 'Jurados de la selección final.',
      self::Aliado                => 'Aliados del festival (logos de la página Ediciones).',
    ];
  }

  public static function paraSelect(): array
  {
    $filtros = [];
    foreach (self::GetNombresAparentes() as $value => $label) {
      $filtros[$value] = $label;
    }
    return $filtros;
  }

  /** Para poblar filtros en el frontend */
  public static function paraFiltros(): array
  {
    $filtros = [];
    foreach (self::GetNombresAparentes() as $value => $label) {
      $filtros[] = [
        'label' => $label,
        'value' => $value
      ];
    }
    return $filtros;
  }
}
