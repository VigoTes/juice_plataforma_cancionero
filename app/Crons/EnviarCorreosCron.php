<?php

namespace App\Crons;

use App\DTO\RespuestaCronDto;
use App\Models\CorreoEncolado;

class EnviarCorreosCron extends AbstractCron
{
  public static function getLogName(): string
  {
    return "enviar_correos";
  }
  public static function getTelegramAlertGroupId(): string
  {
    return env('TELEGRAM_ERRORLOG_CHANNEL_ID');
  }



  /* 
   
  */
  public function execute(): RespuestaCronDto
  {
    try {
      $pendientes = CorreoEncolado::where('enviado', 0)->get();
      if (count($pendientes) == 0) {
        return $this->success_and_log("No hay correos pendientes de enviar", false, false);
      }

      $cods_correos = [];
      foreach ($pendientes as $correo) {
        $this->log("Enviando correo " . $correo->codCorreo);
        $correo->ejecutarEnvio();
        $cods_correos[] = $correo->codCorreo;
      }

      $str = implode(",", $cods_correos);

      return $this->success_and_log("Se enviaron los correos $str", true, true);
    } catch (\Throwable $th) {
      return $this->excepcion_and_alert_log($th);
    }
  }
}
