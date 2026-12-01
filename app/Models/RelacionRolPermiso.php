<?php

namespace App\Models;

use App\Utils\FluentArray;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Fluent;
//START MODEL_HELPER
/**
 * @property int $codRelacion int(11)     
 * @property string $codigo_permiso varchar(100)     
 * @property int $codRol int(11)     
 * @method static RelacionRolPermiso findOrFail($primary_key)
 * @method static RelacionRolPermiso | null find($primary_key)
 * @method static \App\Collections\RelacionRolPermisoCollection all()
 * @method static \App\Builders\RelacionRolPermisoBuilder query()
 * @method static \App\Builders\RelacionRolPermisoBuilder where(string $column,string $operator, string $value)
 * @method static \App\Builders\RelacionRolPermisoBuilder where(string $column,string $value)
 * @method static \App\Builders\RelacionRolPermisoBuilder whereNotNull(string $column) 
 * @method static \App\Builders\RelacionRolPermisoBuilder whereNull(string $column) 
 * @method static \App\Builders\RelacionRolPermisoBuilder whereIn(string $column,array $array)
 * @method static \App\Builders\RelacionRolPermisoBuilder orderBy(string $column,array $sentido) 
 */
//END MODEL_HELPER
class RelacionRolPermiso extends MaracModel
{
  public $table = "relacion_rol_permiso";
  protected $primaryKey = "codRelacion";

  public $timestamps = false;  //para que no trabaje con los campos fecha





}
