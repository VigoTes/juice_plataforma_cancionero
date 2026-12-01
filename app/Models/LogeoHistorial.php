<?php

namespace App\Models;

use App\Utils\FechaHelper;
use Carbon\Carbon;

class LogeoHistorial extends MaracModel
{
  public $table = 'logeo_historial';
  protected $primaryKey = 'codLogeoHistorial';

  public $timestamps = false;
  protected $fillable = [];

  public static function registrarLogeo()
  {
    $usuario = Usuario::getUsuarioLogeado();

    if (!$usuario) {
      return redirect()->route('user.ver_login');
    }

    $logeo = new static();
    $logeo->codUsuario = $usuario->codUsuario;
    $logeo->fechaHoraLogeo = Carbon::now();
    $logeo->ipLogeo = request()->ip();
    $logeo->save();

    return redirect()->route('user.home');
  }

  public function getUsuario(): Usuario
  {
    return Usuario::findOrFail($this->codUsuario);
  }

  public function getNombreUsuario(): string
  {
    return $this->getUsuario()->getNombreCompleto();
  }

  public function getFechaHora(): string
  {
    return FechaHelper::formatoFechaHoraParaVistas($this->fechaHoraLogeo);
  }

  public function getOperacionesDuranteSesion()
  {
    return OperacionLog::where('codLogeoHistorial', $this->codLogeoHistorial)->orderBy('fecha_hora', 'DESC')->get();
  }
}
