<?php

namespace App\Models;

use App\Utils\FechaHelper;

//START MODEL_HELPER
/**
 * @property int $codOperacion int(11)     
 * @property int $codUsuario int(11)     
 * @property string $fecha_hora datetime     
 * @property string $entity_id varchar(200)    PK de la tabla con la que se relacion 
 * @property string $tablename varchar(500)    nombre de la tabla en mysql con la que se relaciona 
 * @property string $codigo_operacion varchar(200)    lo jalare de una tabla definida en php, sera por ejemplo 'crear','actualizar','subsanar' 
 * @property string $codigo_rol varchar(100)     
 * @property string $descripcion text NULLABLE    
 * @method static OperacionLog findOrFail($primary_key)
 * @method static OperacionLog | null find($primary_key)
 * @method static \App\Collections\OperacionLogCollection all()
 * @method static \App\Builders\OperacionLogBuilder query()
 * @method static \App\Builders\OperacionLogBuilder where(string $column,string $operator, string $value)
 * @method static \App\Builders\OperacionLogBuilder where(string $column,string $value)
 * @method static \App\Builders\OperacionLogBuilder whereNotNull(string $column) 
 * @method static \App\Builders\OperacionLogBuilder whereNull(string $column) 
 * @method static \App\Builders\OperacionLogBuilder whereIn(string $column,array $array)
 * @method static \App\Builders\OperacionLogBuilder orderBy(string $column,array $sentido) 
 */
//END MODEL_HELPER
class OperacionLog extends MaracModel
{

  public $table = "operacion_log";
  protected $primaryKey = "codOperacion";

  public $timestamps = false;  //para que no trabaje con los campos fecha 

  public function getUsuario(): Usuario
  {
    return Usuario::findOrFail($this->codUsuario);
  }

  public function getFechaHora(): string
  {
    return FechaHelper::formatoFechaHoraParaVistas($this->fecha_hora);
  }

  public function getFechaHoraEscrita(): string
  {
    return FechaHelper::formatoFechaHoraMinutosPm($this->fecha_hora);
  }

  public function getNombreRol(): string
  {
    return Rol::GetLabelSegunCodigo($this->codigo_rol);
  }
}
