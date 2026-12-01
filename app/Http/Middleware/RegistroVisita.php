<?php

namespace App\Http\Middleware;

use App\Models\RequestLog;
use App\Utils\Debug;
use Closure;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class RegistroVisita
{
  /**
   * Handle an incoming request.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  \Closure  $next
   * @return mixed
   */
  public function handle($request, Closure $next)
  {
    $query = json_encode($request->except(['_token', 'password']));
    if ($query == '[]') {
      $query = "";
    }


    $userAgent = $request->header('User-Agent');

    if (stripos($userAgent, 'Android') !== false) {
      $sistema_operativo = 'Android';
    } elseif (stripos($userAgent, 'iPhone') !== false || stripos($userAgent, 'iPad') !== false) {
      $sistema_operativo = 'iOS';
    } else {
      $sistema_operativo = 'Desconocido';
    }




    RequestLog::registrarVisita($request->path(), $sistema_operativo, $query);

    return $next($request);
  }
}
