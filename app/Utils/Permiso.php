<?php

namespace App\Utils;

class Permiso
{
  /* Aquí definiremos los permisos
  siempre seran en formato tabla : accion
  */

  const Entrada_Gestionar = "entrada:gestionar";
  const Carousel_Gestionar = "carousel:gestionar";
  const SeccionHero_Gestionar = "seccion_hero:gestionar";
  const Usuario_Gestionar = "usuario:gestionar";
  const Rol_Gestionar = "rol:gestionar";
  const Usuario_AccesoRapido = "usuario:acceso_rapido";

  public static function getLabels()
  {
    return [
      Permiso::Entrada_Gestionar => "Gestionar entradas",
      Permiso::Carousel_Gestionar => "Gestionar carousels",
      Permiso::SeccionHero_Gestionar => "Gestionar secciones Hero",
      Permiso::Usuario_Gestionar => "Gestionar usuarios",
      Permiso::Rol_Gestionar => "Gestionar roles",
      Permiso::Usuario_AccesoRapido => "Activar acceso rápido a cuentas de usuario",
    ];
  }
}
