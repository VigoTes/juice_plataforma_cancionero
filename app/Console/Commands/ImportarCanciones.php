<?php

namespace App\Console\Commands;

use App\Enums\EstadoCancion;
use App\Models\Cancion;
use App\Models\VersionCancion;
use App\Utils\AlmacenCancionero;
use App\Utils\OndaAudio;
use Illuminate\Console\Command;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/*
  Importa una carpeta de MP3 al cancionero: cada archivo es una versión.
  Del nombre del archivo se saca la canción y la versión:
    "Pastizal v6.mp3"               → canción "Pastizal", versión "Demo v6"
    "Una vez más v8 (funki) .mp3"   → canción "Una vez más", versión "Demo v8 (funki)"
    "Z10. cansado v4.mp3"           → canción "Cansado" (se quita el prefijo de orden "Z10. ")
  Si ya existe una canción con ese slug, la versión se agrega a ella.
  Los títulos o versiones que no salen bien se corrigen con --titulo y --nombre-version:
    php artisan cancionero:importar documentacion --titulo="Cantoo v19.mp3=Canto"
*/
class ImportarCanciones extends Command
{
  protected $signature = 'cancionero:importar
    {carpeta : Carpeta con los MP3}
    {--titulo=* : Corrige el título: "archivo.mp3=Título"}
    {--nombre-version=* : Corrige el nombre de la versión: "archivo.mp3=Nombre"}
    {--portada=* : Asigna una portada: "slug=ruta/imagen.jpg"}
    {--visible : Deja visibles en la web las canciones que reciben versiones}
    {--simular : Solo muestra lo que haría, sin guardar nada}';

  protected $description = 'Importa una carpeta de MP3 como canciones y versiones del cancionero';

  public function handle()
  {
    $carpeta = rtrim($this->argument('carpeta'), '/');
    if (!is_dir($carpeta)) {
      $this->error("No existe la carpeta $carpeta");
      return 1;
    }

    $titulos = $this->leerPares($this->option('titulo'));
    $nombres_version = $this->leerPares($this->option('nombre-version'));
    $simular = $this->option('simular');

    $archivos = glob($carpeta . '/*.[mM][pP]3');
    natcasesort($archivos);
    if (count($archivos) == 0) {
      $this->warn("No hay MP3 en $carpeta");
      return 0;
    }

    $filas = [];
    foreach ($archivos as $ruta) {
      $archivo = basename($ruta);
      [$titulo, $nombre_version] = static::interpretarNombre($archivo);
      $titulo = $titulos[$archivo] ?? $titulo;
      $nombre_version = $nombres_version[$archivo] ?? $nombre_version;
      $slug = Str::slug($titulo);
      $existente = Cancion::findBySlug($slug);

      $accion = 'nueva canción';
      if ($existente) {
        $repetida = VersionCancion::query()->where('codCancion', $existente->codCancion)->where('nombre', $nombre_version)->exists();
        $accion = $repetida ? 'OMITIDA: ya existe esa versión' : 'versión de canción existente';
      }

      $filas[] = [$archivo, $titulo, $nombre_version, static::duracionSegundos($ruta), $accion];

      if ($simular || str_starts_with($accion, 'OMITIDA')) {
        continue;
      }
      $this->importar($ruta, $titulo, $slug, $nombre_version, $existente);
    }

    $this->table(['Archivo', 'Canción', 'Versión', 'Seg.', 'Acción'], $filas);

    if (!$simular) {
      foreach ($this->leerPares($this->option('portada')) as $slug => $ruta_imagen) {
        $this->asignarPortada($slug, $ruta_imagen);
      }
    }

    $this->info($simular ? 'Simulación: no se guardó nada.' : 'Importación terminada.');
    return 0;
  }

  private function importar(string $ruta, string $titulo, string $slug, string $nombre_version, ?Cancion $cancion)
  {
    $audio_guardado = null;
    try {
      DB::beginTransaction();

      if (!$cancion) {
        $cancion = new Cancion();
        $cancion->titulo = $titulo;
        $cancion->slug = $slug;
        $cancion->estado = EstadoCancion::Inedita;
        $cancion->visible = 0;
        $cancion->orden = ((int) Cancion::query()->max('orden')) + 1;
        $cancion->fh_creacion = date('Y-m-d H:i:s');
        $cancion->save();
      }
      if ($this->option('visible')) {
        $cancion->visible = 1;
        $cancion->save();
      }

      $archivo = new UploadedFile($ruta, basename($ruta), 'audio/mpeg', null, true);
      $audio_guardado = AlmacenCancionero::guardarAudio($archivo, $cancion->slug);

      $es_primera = !VersionCancion::query()->where('codCancion', $cancion->codCancion)->exists();

      $version = new VersionCancion();
      $version->codCancion = $cancion->codCancion;
      $version->nombre = $nombre_version;
      $version->archivo = $audio_guardado;
      $version->duracion_seg = static::duracionSegundos($ruta);
      $version->onda = OndaAudio::calcularConFfmpeg($ruta);
      $version->es_principal = $es_primera ? 1 : 0;
      $version->visible = 1;
      $version->orden = VersionCancion::getSiguienteOrden($cancion->codCancion);
      $version->save();

      DB::commit();
    } catch (\Throwable $th) {
      DB::rollBack();
      AlmacenCancionero::eliminar($audio_guardado);
      $this->error(basename($ruta) . ': ' . $th->getMessage());
    }
  }

  private function asignarPortada(string $slug, string $ruta_imagen)
  {
    $cancion = Cancion::findBySlug($slug);
    if (!$cancion || !is_file($ruta_imagen)) {
      $this->error("Portada: no se encontró la canción '$slug' o la imagen '$ruta_imagen'");
      return;
    }
    $mime = mime_content_type($ruta_imagen);
    $imagen = new UploadedFile($ruta_imagen, basename($ruta_imagen), $mime, null, true);
    $anterior = $cancion->portada;
    $cancion->portada = AlmacenCancionero::guardarPortada($imagen, $cancion->slug);
    $cancion->save();
    AlmacenCancionero::eliminar($anterior);
    $this->info("Portada asignada a {$cancion->titulo}");
  }

  /* "Una vez más v8 (funki) .mp3" → ["Una vez más", "Demo v8 (funki)"] */
  public static function interpretarNombre(string $archivo): array
  {
    $base = trim(preg_replace('/\.mp3$/i', '', $archivo));
    $base = preg_replace('/^z?\d+\.?\s+/i', '', $base); // prefijos de orden: "1 ", "Z10. "

    $nombre_version = 'Demo';
    if (preg_match('/^(.*?)\s+v(\d+)\b\s*(.*)$/iu', $base, $m)) {
      $base = $m[1];
      $nombre_version = trim('Demo v' . $m[2] . ' ' . trim($m[3]));
    }

    $titulo = trim(preg_replace('/\s+/', ' ', $base));
    return [Str::ucfirst($titulo), $nombre_version];
  }

  /* Duración real del MP3 con ffprobe (si está instalado) */
  public static function duracionSegundos(string $ruta): ?int
  {
    $salida = @shell_exec('ffprobe -v error -show_entries format=duration -of csv=p=0 ' . escapeshellarg($ruta) . ' 2>/dev/null');
    $segundos = (float) trim((string) $salida);
    return $segundos > 0 ? (int) round($segundos) : null;
  }

  private function leerPares(array $pares): array
  {
    $resultado = [];
    foreach ($pares as $par) {
      $pos = strpos($par, '=');
      if ($pos === false) continue;
      $resultado[trim(substr($par, 0, $pos))] = trim(substr($par, $pos + 1));
    }
    return $resultado;
  }
}
