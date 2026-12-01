<?php

namespace App\Providers;

use App\Utils\Permiso;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AppServiceProvider extends ServiceProvider
{
  /**
   * Register any application services.
   *
   * @return void
   */
  public function register()
  {
    //
  }

  /**
   * Bootstrap any application services.
   *
   * @return void
   */
  public function boot()
  {
    if (!class_exists('Permiso', false)) {
      class_alias(Permiso::class, 'Permiso');
    }

    $this->activarLogSql();
    Paginator::defaultView('paginator.bootstrap-5');
  }
  public function activarLogSql()
  {
    DB::listen(function ($query) {
      Log::info(
        $query->sql,
        [
          'bindings' => $query->bindings,
          'time' => $query->time
        ]
      );
    });
  }
}
