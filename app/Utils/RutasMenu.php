<?php

namespace App\Utils;

class RutasMenu
{
  public static function getRutasExistentes()
  {
    return [
      (object) [
        'permiso' => Permiso::Cancion_Gestionar,
        'url' => 'cancion.listar',
        'label' => 'Canciones',
        'icon_class' => 'fas fa-music',
        'module' => 'Cancionero',
      ],
      (object) [
        'permiso' => Permiso::Usuario_Gestionar,
        'url' => 'usuario.listar',
        'label' => 'Usuarios',
        'icon_class' => 'fas fa-user',
        'module' => 'Administración',
      ],
      (object) [
        'permiso' => Permiso::Rol_Gestionar,
        'url' => 'rol.listar',
        'label' => 'Config Roles',
        'icon_class' => 'fas fa-user-cog',
        'module' => 'Administración',
      ],
    ];
  }
}
