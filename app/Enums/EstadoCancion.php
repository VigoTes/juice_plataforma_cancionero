<?php

namespace App\Enums;

/*
  Inédita: aún no sale en plataformas; se muestra con la etiqueta "Inédita" y sin reseña ni enlaces.
  Publicada: ya salió; muestra "Sobre la canción" y los enlaces a plataformas.
*/
class EstadoCancion
{
  const Inedita   = 'inedita';
  const Publicada = 'publicada';

  public static function GetNombresAparentes(): array
  {
    return [
      self::Inedita   => 'Inédita',
      self::Publicada => 'Publicada',
    ];
  }

  public static function paraSelect(): array
  {
    return self::GetNombresAparentes();
  }

  public static function paraFiltros(): array
  {
    $filtros = [];
    foreach (self::GetNombresAparentes() as $value => $label) {
      $filtros[] = ['label' => $label, 'value' => $value];
    }
    return $filtros;
  }
}
