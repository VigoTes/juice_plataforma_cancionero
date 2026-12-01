<?php

namespace App\Models;

use App\Models\MaracModel;
use App\Models\Usuario;
use App\Utils\FechaHelper;
use Carbon\Carbon;


//START MODEL_HELPER
/**
 * @property int $codNotificacion int(11)     
 * @property string $descripcion varchar(100)     
 * @property int $visto tinyint(4)     
 * @property string $link varchar(200)     
 * @property string $tipo varchar(50)     
 * @property int $codUsuario int(11)     
 * @property string $fechaHoraCreacion datetime     
 * @property string $fechaHoraVisto datetime NULLABLE    
 * @method static Notificacion findOrFail($primary_key)
 * @method static Notificacion | null find($primary_key)
 * @method static \App\Collections\NotificacionCollection all()
 * @method static \App\Builders\NotificacionBuilder query()
 * @method static \App\Builders\NotificacionBuilder where(string $column,string $operator, string $value)
 * @method static \App\Builders\NotificacionBuilder where(string $column,string $value)
 * @method static \App\Builders\NotificacionBuilder whereNotNull(string $column) 
 * @method static \App\Builders\NotificacionBuilder whereNull(string $column) 
 * @method static \App\Builders\NotificacionBuilder whereIn(string $column,array $array)
 * @method static \App\Builders\NotificacionBuilder orderBy(string $column,array $sentido) 
 */
//END MODEL_HELPER
class Notificacion extends MaracModel
{
  public $timestamps = false;

  public $table = 'notificacion';

  protected $primaryKey = 'codNotificacion';

  protected $fillable = [];


  const Tipo_Ejemplo = "ejemplo";

  public function getUsuario()
  {
    return Usuario::findOrFail($this->codUsuario);
  }

  public function estaVisto()
  {
    return $this->visto == '1';
  }

  public function getClaseVista()
  {
    if ($this->estaVisto())
      return "NotificacionVista";
    return "";
  }

  public static function CrearNotificacion($codUsuario, $descripcion, $link)
  {

    $notificacion = new Notificacion();
    $notificacion->codTipoNotificacion = static::Tipo_Ejemplo;
    $notificacion->codUsuario = $codUsuario;
    $notificacion->descripcion = $descripcion;
    $notificacion->visto = 0;
    $notificacion->link = $link;
    $notificacion->fechaHoraCreacion = Carbon::now();
    $notificacion->save();
  }

  public function getFechaHoraLinda()
  {
    return FechaHelper::fechaHoraLinda($this->fechaHoraCreacion);
  }

  public function render()
  {
    $notificacion = $this;
    return view('perfil.item_notificacion', compact('notificacion'));
  }
}
