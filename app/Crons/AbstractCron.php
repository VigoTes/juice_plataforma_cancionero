<?php

namespace App\Crons;



use App\DTO\RespuestaCronDto;
use App\Models\EjecucionCron;
use App\Utils\Debug;
use App\Utils\MaracsoftBot;
use Carbon\Carbon;
use Exception;
use Throwable;

abstract class AbstractCron
{
  private EjecucionCron $ejecucion;

  protected array $params;

  public abstract static function getLogName(): string;
  public abstract static function getTelegramAlertGroupId(): string;

  /* 
  En esta funcioon debemos setear los parametros por defecto cuando no vienen
  */
  public function getParametros(array $params)
  {
    return $params;
  }

  public function __construct(array $received_params = [])
  {
    $this->params = $this->getParametros($received_params);

    $eje = new EjecucionCron();
    $eje->tipo = static::getLogName();
    $eje->fh_inicio = Carbon::now();
    $eje->log = "";
    $eje->params = json_encode($this->params);
    $eje->save();

    $existe = array_key_exists($eje->tipo, config('logging.channels'));
    if (!$existe) {
      throw new Exception("No se ha definido el canal de log para el cron " . $eje->tipo);
    }

    $this->ejecucion = $eje;


    //insertamos la primera linea
    $this->log("--- Inicio de ejecución de cron ");
  }


  abstract public function execute(): RespuestaCronDto;


  protected function log_and_alert($msj)
  {
    $this->log($msj);
    $this->alert_telegram($msj);
  }


  /* 
  Se agrega tanto en el log archivo como en el log de la tabla
  */
  protected function log($msg, $msj2 = null)
  {
    Debug::Logear($msg, static::getLogName(), $msj2);
    $this->ejecucion->agregar_log($msg);
  }

  //envia un mensaje al canal de telegram xd
  protected function alert_telegram(string $msj)
  {
    $id_grupo = static::getTelegramAlertGroupId();
    if ($id_grupo == "") {
      throw new Exception("No se ha definido el id de grupo de alertas");
    }
    MaracsoftBot::EnviarMensajeReutilizable($msj, $id_grupo);
  }




  /* ******************* FUNCIONES DE RESPUESTA ******************* */
  /* ******************* FUNCIONES DE RESPUESTA ******************* */
  /* ******************* FUNCIONES DE RESPUESTA ******************* */
  /* ******************* FUNCIONES DE RESPUESTA ******************* */
  /* ******************* FUNCIONES DE RESPUESTA ******************* */
  /* ******************* FUNCIONES DE RESPUESTA ******************* */
  /* ******************* FUNCIONES DE RESPUESTA ******************* */
  /* ******************* FUNCIONES DE RESPUESTA ******************* */
  /* ******************* FUNCIONES DE RESPUESTA ******************* */
  /* ******************* FUNCIONES DE RESPUESTA ******************* */
  /* ******************* FUNCIONES DE RESPUESTA ******************* */


  /* 
    Este se debe retornar cuando salió bien
  */
  protected function success_and_log($msj, bool $se_proceso_datos, bool $habia_datos_procesar): RespuestaCronDto
  {
    $estado = EjecucionCron::CalcularEstado($habia_datos_procesar, $se_proceso_datos);

    $this->log("--- Fin de ejecución de cron " . $msj);
    $this->ejecucion->finalizar($estado);
    return new RespuestaCronDto($this->ejecucion, false, $msj);
  }



  protected function excepcion_and_alert_log(Throwable $th): RespuestaCronDto
  {
    $name = static::getLogName();
    $error = "Error al ejecutar $name: " . $th->getMessage();
    $this->log($th);
    $this->log("--- Fin de ejecución de cron");
    $this->alert_telegram($error);
    $this->ejecucion->finalizar(EjecucionCron::Estado_Exception);
    return new RespuestaCronDto($this->ejecucion, true, $error);
  }


  protected function excepcion_and_log(Throwable $th): RespuestaCronDto
  {
    $name = static::getLogName();
    $err = "Error al ejecutar $name: " . $th->getMessage();
    $this->log($th);
    $this->log("--- Fin de ejecución de cron");
    $this->ejecucion->finalizar(EjecucionCron::Estado_Exception);
    return new RespuestaCronDto($this->ejecucion, true, $err);
  }
}
