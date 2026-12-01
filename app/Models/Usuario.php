<?php

namespace App\Models;

use App\Builders\UsuarioBuilder;
use App\Collections\UsuarioCollection;
use Illuminate\Support\Facades\Auth;


use Illuminate\Database\Eloquent\Collection;
use App\Models\User;
use App\Utils\Debug;
use App\Utils\FechaHelper;
use App\Utils\MaracUtils;
use App\Utils\Permiso;
use App\Utils\RespuestaAPI;
use App\Utils\RutasMenu;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\DB;


//START MODEL_HELPER
/**
 * @property int $codUsuario int(11)     
 * @property string $password varchar(250)     
 * @property string $nombres varchar(300)     
 * @property string $apellidos varchar(300)     
 * @property string $dni char(8) NULLABLE    
 * @property int $activo int(11)     
 * @property string $fechaHoraRegistro datetime NULLABLE    
 * @property string $fechaDeBaja date NULLABLE    
 * @property int $mostrarEnListas tinyint(4)     
 * @property int $isAdmin tinyint(4)     
 * @property string $tipo_menu_lateral varchar(100)    determina si el menu lateral se renderiza por modulos o por roles, valores posibles modulos/roles 
 * @property int $codArchivoFoto int(11) NULLABLE    
 * @property string $menus_abiertos text NULLABLE    
 * @property string $email varchar(500)     
 * @property string $saved_password varchar(500) NULLABLE   campo momentaneo para guardar la contraseña real mientras se tiene acceso sencillo al usuario 
 * @property int $activar_modo_oscuro tinyint(4)     
 * @property int $menu_lateral_abierto tinyint(1) NULLABLE    
 * @property int $codRol int(11)     
 * @property string $personal_token varchar(300) NULLABLE    
 * @method static Usuario findOrFail($primary_key)
 * @method static Usuario | null find($primary_key)
 * @method static \App\Collections\UsuarioCollection all()
 * @method static \App\Builders\UsuarioBuilder query()
 * @method static \App\Builders\UsuarioBuilder where(string $column,string $operator, string $value)
 * @method static \App\Builders\UsuarioBuilder where(string $column,string $value)
 * @method static \App\Builders\UsuarioBuilder whereNotNull(string $column) 
 * @method static \App\Builders\UsuarioBuilder whereNull(string $column) 
 * @method static \App\Builders\UsuarioBuilder whereIn(string $column,array $array)
 * @method static \App\Builders\UsuarioBuilder orderBy(string $column,array $sentido) 
 */
//END MODEL_HELPER

class Usuario extends MaracModel
{
  public $table = "usuario";
  protected $primaryKey = "codUsuario";

  public $timestamps = false;  //para que no trabaje con los campos fecha




  const ColumnasPublicas = [
    "codUsuario",
    "nombres",
    "apellidos",
    "codSede",
    "dni",
    "codArea"
  ];


  const TipoMenuLateral_Modulos = "modulos";
  const TipoMenuLateral_NoAgrupar = "no_agrupar";


  public static function getTipoMenuLateralOptions()
  {
    return [

      static::TipoMenuLateral_Modulos => "Agrupar por módulos",
      static::TipoMenuLateral_NoAgrupar => "No agrupar menú"
    ];
  }


  public static function AñadirACollectionDatosFront(UsuarioCollection $lista)
  {
    foreach ($lista as $emp) {
      $emp['nombreCompleto'] = $emp->getNombreCompleto();
    }
    return $lista;
  }



  /* busca un empleado, si encuentra uno retorna el objeto empleado. si no retorna "" */
  public static function buscarPorDNI($DNI)
  {
    $lista = Usuario::where('dni', '=', $DNI)->get();

    if (count($lista) == 0)
      return "";

    return $lista[0];
  }


  public static function getUsuariosParaFront()
  {
    $listaUsuarios = Usuario::All();
    $listaUsuariosFront = [];

    foreach ($listaUsuarios as $user) {
      $listaUsuariosFront[] = [
        "codUsuario" => $user->codUsuario,
        "getNombreCompleto" => $user->getNombreCompleto(),
        "nombre_completo" => $user->getNombreCompleto()

      ];
    }

    return $listaUsuariosFront;
  }

  public function getFechaHoraRegistro()
  {
    return FechaHelper::formatoParaVistas($this->fechaHoraRegistro);
  }









  public function esAdminSistema()
  {
    return $this->isAdmin == '1';
  }








  public function estaActivo()
  {
    return $this->activo == '1';
  }





  public static function hayUsuarioLogeado(): bool
  {
    if (is_null(Auth::id())) {

      return false;
    }



    return true;
  }


  public static function getUsuarioLogeado($agregar_permisos = true): Usuario
  {
    $codUsuario = Auth::id();

    if (is_null($codUsuario)) {
      throw new Exception("No hay ningún usuario logeado");
    }
    
    $usuario = Usuario::find($codUsuario);
    if (!$usuario) //si no encontró el empleado de este user
    {
      throw new Exception("El usuario logeado no tienen ningun empleado");
    }

    $usuario->permisos = $usuario->getPermisosArray();

    if (!$agregar_permisos) {
      $usuario->permisos = null;
    }

    return $usuario;
  }

  public function getRol(): Rol
  {
    return Rol::find($this->codRol);
  }


  /* 
  cada elemento del array retornado es una de las const de Permiso
  */
  public function getPermisosArray(): array
  {
    return RelacionRolPermiso::where('codRol', $this->codRol)->pluck('codigo_permiso')->toArray();
  }

  /* 
    Retorna un booleano indicando si el usuario tiene el permiso
    La idea de esta funcion es que se pueda llamar sencillamente desde las vistas para renderizar codigo
  */
  public function puede(string $codigo_permiso): bool
  {

    if ($this->permisos == null) {
      if (gettype($this->permisos) != 'array') {
        throw new Exception("Error: llamado a la función 'puede' sin haber definido sus permisos antes");
      }
    }

    return in_array($codigo_permiso, $this->permisos);
  }

  /* 
    Verifica si el usuario tiene el permiso y si no lo tiene, redirije a una ruta 403 no autorizado
  */
  public function verificar_permiso(string $codigo_permiso, bool $responder_como_api = false)
  {
    $puede = $this->puede($codigo_permiso);
    if (!$puede) {

      if ($responder_como_api) {
        echo RespuestaAPI::respuestaError("No tienes permisos suficientes");
        exit;
      } else {
        throw new HttpResponseException(redirect()->route('no_autorizado'));
      }
    }
  }


  public static function verificar_permiso_logeado(string $codigo_permiso, bool $responder_como_api = false): Usuario
  {
    $usuario_logeado = static::getUsuarioLogeado();
    $usuario_logeado->verificar_permiso($codigo_permiso, $responder_como_api);
    return $usuario_logeado;
  }


  public function getColorSegunActivo()
  {
    return $this->estaActivo() ? '' : 'rgb(250,200,200)';
  }




  public function getNombreCompleto()
  {
    return $this->apellidos . ' ' . $this->nombres;
  }

  public static function getUsuariosActivos(): Collection
  {
    return Usuario::where('activo', '=', '1')->get();
  }




  public function seDebeMostrarEnListas(): bool
  {
    return $this->mostrarEnListas == 1;
  }

  public function getMostrarListasString(): string
  {
    return $this->seDebeMostrarEnListas() ? "SI" : "NO";
  }



  public static function getListaUsuariosPorApellido(): Collection
  {

    $lista = Usuario::where('mostrarEnListas', '=', "1")->orderBy('apellidos')->get();
    foreach ($lista as $emp) {
      $emp['nombreCompleto'] = $emp->getNombreCompleto();
    }
    return $lista;
  }








  public function seDebeAgruparMenu(): bool
  {
    return $this->tipo_menu_lateral == Usuario::TipoMenuLateral_Modulos;
  }

  public function getRoutesAgrupadosSegunConfiguracion()
  {
    if ($this->tipo_menu_lateral == Usuario::TipoMenuLateral_Modulos) {
      return $this->getModulesWithRoutes();
    }

    throw new Exception("Se está llamando a getRoutesAgrupadosSegunConfiguracion cuando tipo_menu_lateral no está en un tipo de agrupación");
  }

  public function getModulesWithRoutes()
  {
    $routes = $this->getAccesibleRoutes();

    $modules = [];

    foreach ($routes as $route) {
      $module_name = $route->module;
      $modules[$module_name][] = $route;
    }

    return $modules;
  }


  public function getAccesibleRoutes()
  {
    $existentes = RutasMenu::getRutasExistentes($this);
    $accesibles = [];
    foreach ($existentes as $existente) {
      if ($this->puede($existente->permiso)) {
        $accesibles[] = $existente;
      }
    }

    return $accesibles;
  }



  public function tieneFotoPerfil(): bool
  {
    return $this->codArchivoFoto != null;
  }

  public function getArchivoFotoPerfil(): ArchivoGeneral
  {
    return ArchivoGeneral::findOrFail($this->codArchivoFoto);
  }

  public function getUrlFotoPerfil(): string
  {
    if (!$this->tieneFotoPerfil()) {
      return "/img/usuario.png";
    }
    return route('perfil.ver_foto_perfil', $this->getId());
  }


  public function getMenusAbiertosArray(): array
  {
    if ($this->menus_abiertos == null)
      return [];
    return json_decode($this->menus_abiertos, true);
  }


  public function tieneMenuAbierto(string $role_name): bool
  {
    return in_array($role_name, $this->getMenusAbiertosArray());
  }


  public function getCantidadNotificacionesNoVistas()
  {
    return Notificacion::where('codUsuario', $this->codUsuario)->where('visto', '=', 0)->count();
  }
  public function getCantidadNotificacionesVistas()
  {
    return Notificacion::where('codUsuario', $this->codUsuario)->where('visto', '=', 1)->count();
  }

  // cantidad que se muestra en el menu de notificaciones
  const CantidadMostrarNotificaciones = 5;

  public function getNotificacionesNoVistasLimitadas()
  {
    return Notificacion::where('codUsuario', $this->codUsuario)->where('visto', '=', 0)->limit(static::CantidadMostrarNotificaciones)->get();
  }



  public function getNotificacionesNoVistas()
  {
    $notificaciones = Notificacion::where('codUsuario', $this->codUsuario)->where('visto', '=', 0)->get();
    return $notificaciones;
  }

  public function getNotificacionesVistas()
  {
    $notificaciones = Notificacion::where('codUsuario', $this->codUsuario)->where('visto', '=', 1)->get();
    return $notificaciones;
  }

  public function accesoRapidoActivado(): bool
  {
    return $this->saved_password != null;
  }

  public static function getUsuariosConPermiso(string $codigo_permiso, bool $incluir_inactivos = false)
  {
    $roles_con_permiso = RelacionRolPermiso::where('codigo_permiso', $codigo_permiso)->pluck('codRol')->toArray();
    $query = Usuario::whereIn('codRol', $roles_con_permiso);
    if (!$incluir_inactivos) {
      $query->where('activo', 1);
    }
    return $query->get();
  }



}
