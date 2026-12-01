<?php

namespace App\Http\Controllers;

use App\Models\ArchivoGeneral;
use App\Models\ErrorSistema;
use App\Models\LogeoHistorial;
use App\Models\ParametroSistema;
use App\Models\Rol;
use App\UI\UIFiltros;
use App\Models\User;
use App\Models\Usuario;

use App\Utils\Configuracion;
use App\Utils\Debug;
use App\Utils\MaracUtils;
use App\Utils\OrigenArchivoGeneral;
use App\Utils\Permiso;
use App\Utils\RespuestaAPI;
use Carbon\Carbon;
use Exception;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UsuarioController extends Controller
{
  const PAGINATION = 25;

  public function listar(Request $request)
  {
    Usuario::verificar_permiso_logeado(Permiso::Usuario_Gestionar);
    $logeado = Usuario::getUsuarioLogeado();
    $usuarios = Usuario::query();



    $filtros_usados_paginacion = UIFiltros::getFiltersCompleteArray($usuarios, $request->getQueryString());

    $usuarios = UIFiltros::buildQuery($usuarios, $request->getQueryString());
    $filtros_usados = UIFiltros::getQueryValues($usuarios, $request->getQueryString());



    $usuarios = $usuarios->orderBy('codUsuario', 'DESC')->paginate($this::PAGINATION);

    $listaRoles = Rol::All();


    $comp_filtros = $this->comp_filtros($filtros_usados, $listaRoles);

    return view('usuario.listar', compact('usuarios', 'filtros_usados_paginacion', 'filtros_usados', 'listaRoles', 'logeado', 'comp_filtros'));
  }

  public function crear()
  {
    Usuario::verificar_permiso_logeado(Permiso::Usuario_Gestionar);

    $roles = Rol::All();

    $arr_selectmultiple = [];
    foreach ($roles as $rol) {
      $arr_selectmultiple[] = [
        "value" => $rol->codigo,
        "text" => $rol->label
      ];
    }


    $tiposMenus = Usuario::getTipoMenuLateralOptions();


    return view('usuario.crear', compact('arr_selectmultiple', 'tiposMenus', 'roles'));
  }

  public function editar($id)
  {
    Usuario::verificar_permiso_logeado(Permiso::Usuario_Gestionar);

    $usuario = Usuario::findOrFail($id);
    $roles = Rol::All();

    $tiposMenus = Usuario::getTipoMenuLateralOptions();


    return view('usuario.editar', compact('usuario', 'roles', 'tiposMenus'));
  }

  public function eliminar($id)
  {
    Usuario::verificar_permiso_logeado(Permiso::Usuario_Gestionar);

    $usuario = Usuario::findOrFail($id);
    $usuario->delete();
    return redirect()->route('usuario.listar')
      ->with('datos', 'Usuario ' . $usuario->getNombreCompleto() . ' eliminado exitosamente');
  }



  public function guardar(Request $request)
  {
    Usuario::verificar_permiso_logeado(Permiso::Usuario_Gestionar);

    if (Usuario::where('dni', $request->dni)->exists()) {
      return redirect()->back()->with('datos_error', "Ya existe un usuario registrado con el DNI $request->dni.")->withInput();
    }

    try {
      DB::beginTransaction();

      $usuario = new Usuario();

      $usuario->dni = $request->dni;
      $usuario->nombres = $request->nombres;
      $usuario->apellidos = $request->apellidos;
      $usuario->mostrarEnListas = $request->mostrarEnListas;
      $usuario->email = $request->email;
      $usuario->activar_modo_oscuro = 0;
      $usuario->activo = 1;
      $usuario->isAdmin = 0;

      $usuario->tipo_menu_lateral =  $request->tipo_menu_lateral;
      $usuario->codRol = $request->codRol;


      $usuario->fechaHoraRegistro = Carbon::now();
      $usuario->password = hash::make($request->password);
      $usuario->save();



      db::commit();
      return redirect()->route('usuario.editar', $usuario->codUsuario)->with('datos', 'Usuario ' . $usuario->getNombreCompleto() . ' registrado exitosamente');
    } catch (\Throwable $th) {

      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return redirect()->route('usuario.listar')->with('datos_error', $msj);
    }
  }
  public function actualizar(Request $request)
  {
    Usuario::verificar_permiso_logeado(Permiso::Usuario_Gestionar);

    if (Usuario::where('dni', $request->dni)->where('codUsuario', '!=', $request->codUsuario)->exists()) {
      return redirect()->route('usuario.editar', $request->codUsuario)->with('datos_error', "Ya existe otro usuario registrado con el DNI $request->dni.");
    }

    try {
      DB::beginTransaction();

      $usuario = Usuario::findOrFail($request->codUsuario);

      $usuario->dni = $request->dni;
      $usuario->nombres = $request->nombres;
      $usuario->apellidos = $request->apellidos;
      $usuario->email = $request->email;
      $usuario->codRol = $request->codRol;


      $usuario->mostrarEnListas = $request->mostrarEnListas;
      $usuario->tipo_menu_lateral =  $request->tipo_menu_lateral;

      if ($request->is_active_update_password) {
        $usuario->password = hash::make($request->new_password);
      }

      $usuario->save();

      db::commit();
      return redirect()->route('usuario.editar', $request->codUsuario)->with('datos_ok', 'Usuario ' . $usuario->getNombreCompleto() . ' editado exitosamente');
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return redirect()->route('usuario.listar')->with('datos_error', $msj);
    }
  }


  public function cesar($id)
  {
    Usuario::verificar_permiso_logeado(Permiso::Usuario_Gestionar);

    try {
      db::beginTransaction();
      $usuario = Usuario::find($id);
      $usuario->fechaDeBaja = Carbon::now();
      $usuario->activo = 0;
      $usuario->save();
      $nombres = $usuario->getNombreCompleto();

      db::commit();

      return redirect()->route('usuario.listar')->with('datos_ok', "Se ha desactivado al usuario $nombres.");
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return redirect()->route('usuario.listar')->with('datos_error', $msj);
    }
  }


  public function reactivar($id)
  {
    Usuario::verificar_permiso_logeado(Permiso::Usuario_Gestionar);

    try {
      db::beginTransaction();
      $usuario = Usuario::find($id);
      $usuario->fechaDeBaja = null;
      $usuario->activo = 1;
      $usuario->save();
      $nombres = $usuario->getNombreCompleto();

      db::commit();

      return redirect()->route('usuario.listar')->with('datos_ok', "Se ha reactivado al usuario $nombres.");
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return redirect()->route('usuario.listar')->with('datos_error', $msj);
    }
  }





  public function ver_mis_datos()
  {

    $usuario = Usuario::getUsuarioLogeado();
    $labels_permisos = Permiso::getLabels();

    return view('usuario.mis_datos', compact('usuario', 'labels_permisos'));
  }





  public function actualizar_mis_datos(Request $request)
  {


    try {
      DB::beginTransaction();

      $usuario = Usuario::getUsuarioLogeado();

      if ($request->is_active_update_password == 1) {

        if (!password_verify($request->password_actual, $usuario->password)) {
          return redirect()->route('perfil.ver_mis_datos')->with('datos_error', 'La contraseña actual que ingresó no es correcta.');
        }

        $usuario->password = hash::make($request->new_password);
        $usuario->save();
      }

      DB::commit();
      return redirect()->route('perfil.ver_mis_datos')->with('datos_ok', 'Se han actualizado sus datos exitosamente.');
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return redirect()->route('perfil.ver_mis_datos')->with('datos_error', $msj);
    }
  }








  public function actualizar_foto_perfil(Request $request)
  {
    try {
      DB::beginTransaction();

      $usuario = Usuario::getUsuarioLogeado(false);

      $archivo = $request->file('foto_recortada');
      if (!$archivo) {
        return redirect()->route('perfil.ver_mis_datos')->with('datos_error', 'No ha cargado ningún archivo');
      }

      $archivoGen = ArchivoGeneral::GenerarArchivoGeneral($archivo, OrigenArchivoGeneral::Usuario_codArchivoFoto, $usuario);

      $usuario->codArchivoFoto = $archivoGen->getId();
      $usuario->save();


      DB::commit();
      return redirect()->route('perfil.ver_mis_datos')->with('datos_ok', 'Se ha actualizado su foto perfil.');
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return redirect()->route('perfil.ver_mis_datos')->with('datos_error', $msj);
    }
  }

  function ver(Request $request)
  {
    $msj = $request->msj;
    return view('ERROR', compact('msj'));
  }


  /* retorna como imagen el archivo de la foto de perfil */
  public function ver_foto_perfil($codUsuario)
  {
    $usuario = Usuario::findOrFail($codUsuario);
    $archivo_foto = $usuario->getArchivoFotoPerfil();

    return ArchivoGeneralController::get_image_file($archivo_foto->secret_code);
  }


  public function ver_preferencias()
  {

    $usuario = Usuario::getUsuarioLogeado();
    $tiposMenus = Usuario::getTipoMenuLateralOptions();


    return view('usuario.mis_preferencias', compact('usuario', 'tiposMenus'));
  }
  public function actualizar_preferencias(Request $request)
  {
    try {
      DB::beginTransaction();

      $usuario = Usuario::getUsuarioLogeado();
      $usuario->tipo_menu_lateral = $request->tipo_menu_lateral;
      $usuario->activar_modo_oscuro = $request->activar_modo_oscuro;

      unset($usuario->permisos); //quitamos el objeto de permisos para que sql no arroje error pq no existe la col
      $usuario->save();

      DB::commit();
      return redirect()->route('perfil.preferencias.ver')->with('datos_ok', 'Se han actualizado sus preferencias exitosamente.');
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return redirect()->route('perfil.preferencias.ver')->with('datos_error', $msj);
    }
  }


  public function actualizar_estado_menu(Request $request)
  {

    $usuario = Usuario::getUsuarioLogeado();
    $rol = $request->rol;
    $estado = $request->estado;

    $menus = $usuario->getMenusAbiertosArray();
    if ($estado == 'open') {
      if (!in_array($rol, $menus)) {
        $menus[] = $rol;
      }
    }
    if ($estado == 'closed') {
      //eliminamos el rol del array
      $menus = array_diff($menus, [$rol]);
    }

    $usuario->menus_abiertos = json_encode($menus);
    unset($usuario->permisos); //quitamos el objeto de permisos para que sql no arroje error pq no existe la col
    $usuario->save();

    return RespuestaAPI::respuestaOk("Se ha actualizado el estado del menú $rol a $estado");
  }

  public function actualizar_estado_sidebar(Request $request)
  {
    $usuario = Usuario::getUsuarioLogeado();
    $estado = $request->estado;

    $usuario->menu_lateral_abierto = ($estado === 'open') ? 1 : 0;

    unset($usuario->permisos);
    $usuario->save();

    return RespuestaAPI::respuestaOk("Se ha actualizado el estado del sidebar a $estado");
  }


  public function activar_acceso_rapido($codUsuario)
  {
    Usuario::verificar_permiso_logeado(Permiso::Usuario_AccesoRapido);

    try {
      DB::beginTransaction();
      $usuario = Usuario::findOrFail($codUsuario);
      $usuario->saved_password = $usuario->password;
      $usuario->password = hash::make("123456");
      $usuario->save();

      DB::commit();
      return redirect()->route('usuario.listar')->with('datos_ok', 'Se ha activado el acceso administrativo a la cuenta');
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return redirect()->route('usuario.listar')->with('datos_error', $msj);
    }
  }

  public function desactivar_acceso_rapido($codUsuario)
  {
    Usuario::verificar_permiso_logeado(Permiso::Usuario_AccesoRapido);

    try {
      DB::beginTransaction();
      $usuario = Usuario::findOrFail($codUsuario);
      $usuario->password = $usuario->saved_password;
      $usuario->saved_password = null;
      $usuario->save();

      DB::commit();
      return redirect()->route('usuario.listar')->with('datos_ok', 'Se ha desactivado el acceso administrativo a la cuenta');
    } catch (\Throwable $th) {
      DB::rollBack();
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return redirect()->route('usuario.listar')->with('datos_error', $msj);
    }
  }

  private function comp_filtros(array $filtros_usados, $listaRoles): UIFiltros
  {
    $comp_filtros = new UIFiltros(false, $filtros_usados);

    $comp_filtros->añadirFiltro([
      'name' => 'email',
      'label' => 'Email:',
      'show_label' => true,
      'placeholder' => 'Buscar por email',
      'type' => 'text',
      'function' => 'contains',
      'options' => [],
      'options_label_field' => '',
      'options_id_field' => null,
      'size' => 'sm',
      'max_width' => '250px',
    ]);

    $comp_filtros->añadirFiltro([
      'name' => 'nombres',
      'label' => 'Nombres:',
      'show_label' => true,
      'placeholder' => 'Nombres',
      'type' => 'text',
      'function' => 'contains',
      'options' => [],
      'options_label_field' => '',
      'options_id_field' => null,
      'size' => 'sm',
      'max_width' => '250px',
    ]);

    $comp_filtros->añadirFiltro([
      'name' => 'apellidos',
      'label' => 'Apellidos:',
      'show_label' => true,
      'placeholder' => 'Apellidos',
      'type' => 'text',
      'function' => 'contains',
      'options' => [],
      'options_label_field' => '',
      'options_id_field' => null,
      'size' => 'sm',
      'max_width' => '250px',
    ]);

    $comp_filtros->añadirFiltro([
      'name' => 'dni',
      'label' => 'DNI:',
      'show_label' => true,
      'placeholder' => 'DNI:',
      'type' => 'text',
      'function' => 'contains',
      'options' => [],
      'options_label_field' => '',
      'options_id_field' => null,
      'size' => 'sm',
      'max_width' => '250px',
    ]);

    $comp_filtros->añadirFiltro([
      'name' => 'codRol',
      'label' => 'Roles:',
      'show_label' => true,
      'placeholder' => 'Buscar por rol',
      'type' => 'multiple_select',
      'function' => 'in',
      'options' => $listaRoles,
      'options_label_field' => 'nombre',
      'options_id_field' => 'codRol',
      'size' => 'sm',
      'max_width' => '250px',
    ]);

    return $comp_filtros;
  }
}
