<?php

namespace App\Console\Commands;

use App\Models\VersionCancion;
use App\Utils\AlmacenCancionero;
use App\Utils\OndaAudio;
use Illuminate\Console\Command;

/*
  Calcula con ffmpeg la forma de onda de las versiones que no la tienen (para el reproductor público).
    php artisan cancionero:generar-ondas           → solo las que faltan
    php artisan cancionero:generar-ondas --todas   → recalcula todas
*/
class GenerarOndas extends Command
{
  protected $signature = 'cancionero:generar-ondas {--todas : Recalcula también las que ya tienen onda}';

  protected $description = 'Calcula con ffmpeg la forma de onda de las versiones del cancionero';

  public function handle()
  {
    $consulta = VersionCancion::query();
    if (!$this->option('todas')) {
      $consulta->whereNull('onda');
    }
    $versiones = $consulta->get();

    if ($versiones->count() == 0) {
      $this->info('Todas las versiones ya tienen su onda.');
      return 0;
    }

    $fallidas = 0;
    foreach ($versiones as $version) {
      $onda = OndaAudio::calcularConFfmpeg(AlmacenCancionero::rutaAbsoluta($version->archivo));
      if (!$onda) {
        $fallidas++;
        $this->error("No se pudo leer {$version->archivo} (¿está ffmpeg instalado y existe el archivo?)");
        continue;
      }
      $version->onda = $onda;
      $version->save();
      $this->line("✓ {$version->archivo}");
    }

    $this->info(($versiones->count() - $fallidas) . ' ondas generadas' . ($fallidas ? ", $fallidas fallaron" : '') . '.');
    return $fallidas ? 1 : 0;
  }
}
