<?php

namespace App\Utils;

class Permiso
{
  /* Aquí definiremos los permisos
  siempre seran en formato tabla : accion
  */

  const Cancion_Gestionar = "cancion:gestionar";
  const Usuario_Gestionar = "usuario:gestionar";
  const Rol_Gestionar = "rol:gestionar";
  const Usuario_AccesoRapido = "usuario:acceso_rapido";

  public static function getLabels()
  {
    return [
      Permiso::Cancion_Gestionar => "Gestionar canciones, versiones y enlaces",
      Permiso::Usuario_Gestionar => "Gestionar usuarios",
      Permiso::Rol_Gestionar => "Gestionar roles",
      Permiso::Usuario_AccesoRapido => "Activar acceso rápido a cuentas de usuario",
    ];
  }
}
