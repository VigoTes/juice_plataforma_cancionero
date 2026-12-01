<?php

namespace App\Utils;

use App\Debug;
use App\ParametroSistema;
use Exception;

class MaracColors
{

  const ColoresPaleta1 = [
    "#ff0000", //rojo
    "#00ff00", //verde
    "#0000ff", //azul
    "#ffff00", //amarillo
    "#ff00ff", //violeta
    "#00ffff", //cyan
  ];

  const ColoresPastel1 = [
    "#76a900",
    "#b4c300",
    "#ece060",
    "#ffffa4",
    "#ffffe4",

    "#08e8ff",
    "#ffa2f4",
    "#ffc399",
    "#fffa89",
    "#93fff5",
  ];


  /* 
  retorna un color unico no escogido de la paleta indicada,
  */
  public static function GetColorUnico(array $paleta, array $colores_usados)
  {



    $pos_rand = rand(0, count($paleta) - 1);
    $color_rand = $paleta[$pos_rand];


    //si los colores uados ya ocuparon toda la paleta, reiniciamos colores_usados
    if (count($colores_usados) == count($paleta)) {
      return static::GetColorUnico($paleta, []);
    }

    //si el color ya está en los usados, buscamos otro
    if (in_array($color_rand, $colores_usados)) {
      return static::GetColorUnico($paleta, $colores_usados);
    }


    return $color_rand;
  }
}
