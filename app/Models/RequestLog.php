<?php

namespace App\Models;


use App\Utils\Debug;
use App\Utils\FechaHelper;
use App\Utils\MaracUtils;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

//START MODEL_HELPER
/**
 * @property int $codRequest int(11)     
 * @property string $ip varchar(50)     
 * @property int $codUsuario int(11)     
 * @property string $fechaHora datetime     
 * @property string $url varchar(200)     
 * @property string $dispositivo varchar(50)    x 
 * @property string $sistema_operativo varchar(100) NULLABLE    
 * @property string $query longtext NULLABLE    
 * @method static RequestLog findOrFail($primary_key)
 * @method static RequestLog | null find($primary_key)
 * @method static \App\Collections\RequestLogCollection all()
 * @method static \App\Builders\RequestLogBuilder query()
 * @method static \App\Builders\RequestLogBuilder where(string $column,string $operator, string $value)
 * @method static \App\Builders\RequestLogBuilder where(string $column,string $value)
 * @method static \App\Builders\RequestLogBuilder whereNotNull(string $column) 
 * @method static \App\Builders\RequestLogBuilder whereNull(string $column) 
 * @method static \App\Builders\RequestLogBuilder whereIn(string $column,array $array)
 * @method static \App\Builders\RequestLogBuilder orderBy(string $column,array $sentido) 
 */
//END MODEL_HELPER
class RequestLog extends MaracModel
{
  public $table = "request_log";
  public $primaryKey = "codRequest";
  public $timestamps = false;  //para que no trabaje con los campos fecha 


  static function isMobile()
  {
    $regex = "/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i";
    return preg_match($regex, $_SERVER["HTTP_USER_AGENT"]);
  }

  public static function registrarVisita($url,   $sistema_operativo = null, string $query)
  {
    $haySesionIniciada = Auth::id() != null;
    $codUsuario = null;
    if ($haySesionIniciada) {
      $codUsuario = Auth::id();
    }



    $ip = MaracUtils::getIpActualRequest();
    $visita = new RequestLog();
    $visita->ip = $ip;
    $visita->codUsuario = $codUsuario;
    $visita->url = $url;
    $visita->query = $query;
    $visita->fechaHora = Carbon::now();


    if (static::isMobile()) {
      $visita->dispositivo = "mobile";
    } else {
      $visita->dispositivo = "desktop";
    }

    $visita->sistema_operativo = $sistema_operativo;
    $visita->save();
  }


  public function getUsuario()
  {
    return Usuario::findOrFail($this->codUsuario);
  }
  public function getNombreUsuarioOId()
  {

    return $this->getUsuario()->getNombreCompleto();
  }

  public function getFechaHora(): string
  {
    return FechaHelper::formatoFechaHoraParaVistas($this->fechaHora);
  }

  public function getColorPastel(): string
  {
    $semilla1_hash = hash('sha256', $this->codUsuario);

    $numbers = MaracUtils::SepararLetrasNumeros($semilla1_hash)['numbers'];
    $semilla1 = MaracUtils::recortarCadena($numbers, 3);

    return MaracUtils::generarColorFondo($semilla1, $semilla1);
  }
  public function seDebeAbreviarQuery(): bool
  {
    return strlen($this->query) > 15;
  }
}
