<?php

namespace App\Models;

use App\Utils\AlmacenCancionero;
use App\Utils\FechaHelper;
use App\Utils\OndaAudio;
use App\Utils\TextoCancion;
use App\Exceptions\ErrorValidacion;
use Exception;
use Illuminate\Http\Request;

//START MODEL_HELPER
/**
 * @property int $codVersion int(11)     
 * @property int $codCancion int(11)     
 * @property string $nombre varchar(150)    Ej: Demo voz y guitarra 
 * @property string $descripcion varchar(500) NULLABLE   qué cambia en esta versión 
 * @property string $archivo varchar(300)    ruta relativa del MP3 dentro de public/media/cancionero 
 * @property int $duracion_seg int(11) NULLABLE    
 * @property string $onda text NULLABLE   forma de onda: JSON con ~200 picos de 0 a 100, se dibuja en el reproductor 
 * @property string $fecha_grabacion date NULLABLE    
 * @property int $es_principal tinyint(4)    la que suena al abrir la ficha 
 * @property int $visible tinyint(4)    para ocultar un demo sin borrarlo 
 * @property int $orden int(11)     
 * @method static VersionCancion findOrFail($primary_key)
 * @method static VersionCancion | null find($primary_key)
 * @method static \App\Collections\VersionCancionCollection all()
 * @method static \App\Builders\VersionCancionBuilder query()
 * @method static \App\Builders\VersionCancionBuilder where(string $column,string $operator, string $value)
 * @method static \App\Builders\VersionCancionBuilder where(string $column,string $value)
 * @method static \App\Builders\VersionCancionBuilder whereNotNull(string $column) 
 * @method static \App\Builders\VersionCancionBuilder whereNull(string $column) 
 * @method static \App\Builders\VersionCancionBuilder whereIn(string $column,array $array)
 * @method static \App\Builders\VersionCancionBuilder orderBy(string $column,array $sentido) 
 */
//END MODEL_HELPER

class VersionCancion extends MaracModel
{
  public $table = "version_cancion";
  protected $primaryKey = "codVersion";
  public $timestamps = false;

  protected $casts = [
    'es_principal' => 'integer',
    'visible' => 'integer',
    'orden' => 'integer',
    'duracion_seg' => 'integer',
  ];

  public function cancion()
  {
    return $this->belongsTo(Cancion::class, 'codCancion', 'codCancion');
  }

  public static function findOrFailByCancion($codCancion, $codVersion): VersionCancion
  {
    $version = static::query()->where('codCancion', $codCancion)->where('codVersion', $codVersion)->first();
    if (!$version) {
      throw new Exception("No se encontró la versión $codVersion de la canción $codCancion");
    }
    return $version;
  }

  public static function getSiguienteOrden($codCancion): int
  {
    return ((int) static::query()->where('codCancion', $codCancion)->max('orden')) + 1;
  }

  public function setDataFromRequest(Request $request)
  {
    $this->nombre = trim((string) $request->nombre);
    $this->descripcion = trim((string) $request->descripcion) ?: null;
    $this->fecha_grabacion = $request->fecha_grabacion ?: null;
    // "visible" choca con la propiedad $visible de Eloquent: se usa setAttribute
    $this->setAttribute('visible', $request->visible == 1 ? 1 : 0);
    $this->es_principal = $request->es_principal == 1 ? 1 : 0;
    $this->orden = (int) ($request->orden ?? 0);

    // La duración la calcula el navegador al elegir el MP3
    if ($request->filled('duracion_seg')) {
      $this->duracion_seg = max(0, (int) round((float) $request->duracion_seg)) ?: null;
    }

    if ($this->nombre === '') {
      throw new ErrorValidacion("El nombre de la versión es obligatorio.");
    }
  }

  /* Deja una sola versión principal por canción */
  public function quitarPrincipalALasDemas()
  {
    static::query()->where('codCancion', $this->codCancion)
      ->where('codVersion', '!=', $this->codVersion)
      ->update(['es_principal' => 0]);
  }

  public function getUrlAudio(): string
  {
    return AlmacenCancionero::url($this->archivo);
  }

  /* Picos de la forma de onda (0-100) para el reproductor; vacío si aún no se calculó */
  public function getPicosOnda(): array
  {
    $picos = $this->onda ? json_decode($this->onda, true) : null;
    return is_array($picos) ? $picos : [];
  }

  /* Usa la onda que calculó el navegador; si no llegó, la calcula con ffmpeg (si está instalado) */
  public function asignarOnda(?string $onda_del_navegador): void
  {
    $this->onda = OndaAudio::limpiar($onda_del_navegador)
      ?? OndaAudio::calcularConFfmpeg(AlmacenCancionero::rutaAbsoluta($this->archivo));
  }

  /* Nombre con el que se guarda al descargar: "Canto (Demo v19) - Juguito de Maracuyá.mp3" */
  public function getNombreDescarga(string $titulo_cancion): string
  {
    $nombre = $titulo_cancion . ' (' . $this->nombre . ') - ' . \App\Utils\Configuracion::nombreArtista;
    return trim(preg_replace('#[\\\\/:*?"<>|]+#u', ' ', $nombre)) . '.mp3';
  }

  /* "4,5 MB" (vacío si el archivo no está en el servidor) */
  public function getPesoTexto(): string
  {
    $ruta = public_path(AlmacenCancionero::CarpetaPublica . '/' . $this->archivo);
    if (!$this->archivo || !is_file($ruta)) {
      return '';
    }
    return number_format(filesize($ruta) / 1024 / 1024, 1, ',', '') . ' MB';
  }

  public function getDuracionTexto(): string
  {
    return TextoCancion::formatoDuracion($this->duracion_seg);
  }

  public function getFechaGrabacion(): string
  {
    return $this->fecha_grabacion ? FechaHelper::formatoParaVistas($this->fecha_grabacion) : '';
  }

  public function eliminarConArchivo()
  {
    AlmacenCancionero::eliminar($this->archivo);
    $this->delete();
  }
}
