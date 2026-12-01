<?php

namespace App\Models;

use App\Utils\Configuracion;
use App\Utils\Debug;
use App\Utils\FechaHelper;
use App\Utils\MaracsoftBot;
use App\Utils\MaracUtils;
use Carbon\Carbon;
use DateTime;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

//START MODEL_HELPER
/**
 * @property int $codError int(11)     
 * @property int $codUsuario int(11) NULLABLE    
 * @property string $controller text     
 * @property string $fechaHora datetime     
 * @property string $ip varchar(40)     
 * @property string $descripcionError mediumtext     
 * @property int $estadoError tinyint(4)     
 * @property string $razon varchar(200) NULLABLE    
 * @property string $solucion varchar(500) NULLABLE    
 * @property string $formulario varchar(3000)     
 * @property string $fechaHoraSolucion datetime NULLABLE    
 * @method static ErrorSistema findOrFail($primary_key)
 * @method static ErrorSistema | null find($primary_key)
 * @method static \App\Collections\ErrorSistemaCollection all()
 * @method static \App\Builders\ErrorSistemaBuilder query()
 * @method static \App\Builders\ErrorSistemaBuilder where(string $column,string $operator, string $value)
 * @method static \App\Builders\ErrorSistemaBuilder where(string $column,string $value)
 * @method static \App\Builders\ErrorSistemaBuilder whereNotNull(string $column) 
 * @method static \App\Builders\ErrorSistemaBuilder whereNull(string $column) 
 * @method static \App\Builders\ErrorSistemaBuilder whereIn(string $column,array $array)
 * @method static \App\Builders\ErrorSistemaBuilder orderBy(string $column,array $sentido) 
 */
//END MODEL_HELPER

class ErrorSistema extends MaracModel
{
  public $table = "error_sistema";
  protected $primaryKey = "codError";

  public $timestamps = false;
  protected $fillable = [];

  public function getChecked()
  {
    if ($this->estadoError == 1)
      return "checked";

    return "";
  }
  public function getFechaHora()
  {
    return FechaHelper::formatoFechaHoraParaVistas($this->fechaHora);
  }
  public function getFechaHoraSolucion()
  {
    return FechaHelper::formatoFechaHoraParaVistas($this->fechaHoraSolucion);
  }

  public function getErrorAbreviado()
  {
    // Si la longitud es mayor que el límite...
    $limiteCaracteres = 100;
    $cadena = $this->descripcionError;
    if (strlen($cadena) > $limiteCaracteres) {
      // Entonces corta la cadena y ponle el sufijo
      return substr($cadena, 0, $limiteCaracteres) . '...';
    }

    // Si no, entonces devuelve la cadena normal
    return $cadena;
  }

  public function getUsuario()
  {
    return Usuario::findOrFail($this->codUsuario);
  }

  public function getNombreUsuario()
  {
    if ($this->codUsuario) {
      return $this->getUsuario()->getNombreCompleto();
    }

    return "ANONIMO";
  }

  public static function RegistrarErrorObtenerMensaje($th)
  {
    Debug::LogMessage($th);
    $codError = static::RegistrarError2($th);
    return Configuracion::BuildErrorMessage($codError);
  }


  /* retorna el codigo de error */
  public static function RegistrarError2($th): string
  {
    try {
      DB::rollBack();

      $controller = app('request')->route()->getAction()['controller'];
      $formulario_enviado = json_encode(app('request')->all());
      $controller = str_replace("App\\Http\\Controllers\\", '', $controller);

      $codUsuario = null;
      $info_logeado_string = "SIN LOGEAR";
      if (Usuario::hayUsuarioLogeado()) {
        $codUsuario = Usuario::getUsuarioLogeado()->codUsuario;
        $logeado = Usuario::getUsuarioLogeado();
        $info_logeado_string = $logeado->getNombreCompleto() . " (" . $logeado->getRol()->nombre . " )";
      }

      $error = new ErrorSistema();
      $error->controller = $controller;
      $error->fechaHora = Carbon::now();
      $error->ip = MaracUtils::getIpActualRequest();
      $error->estadoError = 0;
      $error->codUsuario = $codUsuario;
      $error->descripcionError = ErrorSistema::acortarError($th);
      $error->formulario = $formulario_enviado;
      $error->save();


      $codError = $error->codError;
      $entorno = ParametroSistema::getEntorno();
      $error_acortado = ErrorSistema::acortarParaTelegram($error->descripcionError);

      $mensaje = "CodError #$codError Entorno: $entorno  Usuario " . $info_logeado_string .
        " generó el error en $controller <b>DESCRIPCION DEL ERROR </b> : $error_acortado";

      try {
        MaracsoftBot::enviarMensaje($mensaje);
      } catch (\Throwable $th) {
        Debug::LogMessage($th);
      }


      return $error->codError;
    } catch (\Throwable $new_th) {


      Debug::LogMessage("ERROR EN EL GUARDADO DEL ERROR");
      Debug::LogMessage($new_th);


      $info_logeado_string = "SIN LOGEAR";
      if (Usuario::hayUsuarioLogeado()) {
        $logeado = Usuario::getUsuarioLogeado();
        $info_logeado_string = $logeado->getNombreCompleto();
      }

      MaracsoftBot::enviarMensaje("ERROR NO LISTADO, Ocurrió una excepción en el guardado de un error generado por $info_logeado_string . Revise el error_log");
      return "E-NLST";
    }
  }






  const tamañoMaximoError = 5000;

  public static function acortarError($descripcionError)
  {

    // Si la longitud es mayor que el límite...
    $limiteCaracteres = ErrorSistema::tamañoMaximoError;

    if (mb_strlen($descripcionError) > $limiteCaracteres) {
      // Entonces corta la cadena y ponle el sufijo
      return mb_substr($descripcionError, 0, $limiteCaracteres) . '... error acortado';
    }

    // Si no, entonces devuelve la cadena normal
    return $descripcionError;
  }

  const tamañoParaTelegram = 1000;
  //telegram permite maximo 4096 asi que lo limitaremos a 3500
  public static function acortarParaTelegram($descripcionError)
  {

    // Si la longitud es mayor que el límite...
    $limiteCaracteres = ErrorSistema::tamañoParaTelegram;

    if (mb_strlen($descripcionError) > $limiteCaracteres) {
      // Entonces corta la cadena y ponle el sufijo
      return mb_substr($descripcionError, 0, $limiteCaracteres) . '... error acortado';
    }

    // Si no, entonces devuelve la cadena normal
    return $descripcionError;
  }
}
