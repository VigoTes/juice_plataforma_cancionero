<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotificacionMail extends Mailable
{
  use Queueable, SerializesModels;



  public $contenido;
  public $asunto;

  public function __construct(string $contenido, string $asunto)
  {
    $this->contenido = $contenido;
    $this->asunto = $asunto;
  }

  /**
   * Build the message.
   *
   * @return $this
   */
  public function build()
  {

    $contenido = $this->contenido;

    $view = $this->text('correo_encolado.texto_plano', compact('contenido'));
    $view = $view->subject($this->asunto);
    return $view;
  }
}
