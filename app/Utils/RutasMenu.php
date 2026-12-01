<?php

namespace App\Utils;

class RutasMenu
{
  public static function getRutasExistentes()
  {
    return [
      (object) [
        'permiso' => Permiso::Entrada_Gestionar,
        'url' => 'entrada.listar',
        'label' => 'Entradas',
        'icon_class' => 'fas fa-list',
        'module' => 'Entrada',
      ],
      (object) [
        'permiso' => Permiso::Carousel_Gestionar,
        'url' => 'carousel.listar',
        'label' => 'Carousel',
        'icon_class' => 'fas fa-map',
        'module' => 'Carousel',
      ],
      (object) [
        'permiso' => Permiso::SeccionHero_Gestionar,
        'url' => 'seccion_hero.listar',
        'label' => 'Heros',
        'icon_class' => 'fas fa-image',
        'module' => 'Entrada',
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
