<?php

namespace App\Enums;

/*
  Ciclo de vida de una entrada:
  - Para editar una entrada publicada se crea una copia (SoloEnBorrador) y el original queda en OcultarEnBorrador.
  - Al publicar la copia, esta pasa a Publicado y el original a Inhabilitado.
  - Al descartarla, se borra la copia y el original vuelve a Publicado.
*/
class EstadoEntrada
{
  const Publicado           = 'publicado';
  const SoloEnBorrador      = 'solo_en_borrador';
  const OcultarEnBorrador   = 'ocultar_en_borrador';
  const Inhabilitado        = 'inhabilitado';

  public static function GetNombresAparentes()
  {
    return [
      self::Publicado         => 'PUBLICADO',
      self::SoloEnBorrador    => 'BORRADOR',
      self::OcultarEnBorrador => 'PUBLICADO (EN EDICIÓN)',
      self::Inhabilitado      => 'INHABILITADO',
    ];
  }

  /** Estados que el usuario puede elegir a mano en el formulario de una entrada */
  public static function paraSelect(): array
  {
    return [
      self::Publicado       => 'Publicado',
      self::SoloEnBorrador  => 'Borrador (solo en vista previa)',
      self::Inhabilitado    => 'Inhabilitado',
    ];
  }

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
