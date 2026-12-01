<?php

namespace App\Utils;

use Exception;

class MaracsoftBot
{

  private static function getTokenBot()
  {
    return env("TELEGRAM_BOT_TOKEN");
  }
  private static function getTelegramErrorChannelId()
  {
    return env("TELEGRAM_ERRORLOG_CHANNEL_ID");
  }

  private static function getURLBase()
  {
    return "https://api.telegram.org/bot" . MaracsoftBot::getTokenBot();
  }

  public static function getURLArchivos()
  {
    return MaracsoftBot::getURLBase() . "/sendDocument";
  }

  public static function getURLMensajes()
  {
    return MaracsoftBot::getURLBase() . "/sendMessage";
  }

  /* Envia un mensaje al canal de maracsoft */
  public static function enviarMensaje($msg)
  {

    $idDestino = MaracsoftBot::getTelegramErrorChannelId();

    self::EnviarMensajeReutilizable($msg, $idDestino);
  }

  public static function EnviarMensajeReutilizable($msg, $id_canal)
  {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, MaracsoftBot::getURLMensajes());
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, "chat_id={$id_canal}&parse_mode=HTML&text=$msg");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $server_output = curl_exec($ch);
    $response = json_decode($server_output);
    if ($response->ok == false) {
      throw new Exception("Error enviando mensaje al canal de telegram: " . $server_output);
    }
    curl_close($ch);
  }
}
