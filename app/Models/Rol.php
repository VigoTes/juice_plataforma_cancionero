<?php

namespace App\Models;


use Illuminate\Support\Facades\Auth;


use Illuminate\Database\Eloquent\Collection;
use App\Models\User;
use App\Utils\Debug;
use App\Utils\FechaHelper;
use Exception;
use Illuminate\Http\Request;

//START MODEL_HELPER
/**
 * @property int $codRol int(11)     
 * @property string $nombre varchar(100)     
 * @property string $fh_creacion datetime     
 * @property int $codUsuarioCreador int(11)     
 * @method static Rol findOrFail($primary_key)
 * @method static Rol | null find($primary_key)
 * @method static \App\Collections\RolCollection all()
 * @method static \App\Builders\RolBuilder query()
 * @method static \App\Builders\RolBuilder where(string $column,string $operator, string $value)
 * @method static \App\Builders\RolBuilder where(string $column,string $value)
 * @method static \App\Builders\RolBuilder whereNotNull(string $column) 
 * @method static \App\Builders\RolBuilder whereNull(string $column) 
 * @method static \App\Builders\RolBuilder whereIn(string $column,array $array)
 * @method static \App\Builders\RolBuilder orderBy(string $column,array $sentido) 
 */
//END MODEL_HELPER

class Rol extends MaracModel
{
  public $table = "rol";
  protected $primaryKey = "codRol";

  public $timestamps = false;  //para que no trabaje con los campos fecha


  public function setDataFromRequest($request)
  {
    $this->nombre = $request->nombre;
  }

  public function setDetallesFromRequest(Request $request)
  {
    RelacionRolPermiso::where('codRol', $this->codRol)->delete();
    $json_array_permisos = $request->json_array_permisos;
    $permisos = json_decode($json_array_permisos, true);
    foreach ($permisos as $permiso) {
      $rela = new RelacionRolPermiso();
      $rela->codRol = $this->codRol;
      $rela->codigo_permiso = $permiso;
      $rela->save();
    }
  }

  public function getPermisosoOtorgados(): array
  {
    return RelacionRolPermiso::where('codRol', $this->codRol)->pluck('codigo_permiso')->toArray();
  }

  public function sePuedeEliminar(): bool
  {
    return $this->getCantidadUsuarios() == 0;
  }

  public function getCantidadUsuarios(): int
  {
    return Usuario::where('codRol', $this->codRol)->count();
  }
}
