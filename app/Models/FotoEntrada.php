<?php

namespace App\Models;

use App\Models\ArchivoGeneral;
use App\Models\Usuario;
use App\Utils\OrigenArchivoGeneral;
use Illuminate\Http\Request;

class FotoEntrada extends MaracModel
{
  public $table = 'foto_entrada';
  protected $primaryKey = 'codFoto';
  public $timestamps = false;

  protected $fillable = [
    'codEntrada',
    'orden',
    'nombre',
    'activo',
    'codArchivo'
  ];

  protected $casts = [
    'activo' => 'boolean',
  ];

  /**
   * Carga los datos desde un Request del formulario
   */
  public function setDataFromRequest(Request $request)
  {
    if ($request->filled('codEntrada')) {
      $this->codEntrada = $request->codEntrada;
    }
    if ($request->filled('orden')) {
      $this->orden = (int) $request->orden;
    }
    $this->nombre = $request->nombre;
    $this->activo = $request->activo_foto ?? $request->activo ?? 1;

    // Procesar imagen: codArchivo desde AsyncFile o subida de archivo directo
    if ($request->filled('codArchivo')) {
      $this->codArchivo = $request->codArchivo;
    } elseif ($request->hasFile('img_foto')) {
      $archivoGen = ArchivoGeneral::GenerarArchivoGeneral(
        $request->file('img_foto'),
        OrigenArchivoGeneral::FotoEntrada_codArchivo,
        Usuario::getUsuarioLogeado()
      );
      $this->codArchivo = $archivoGen->getId();
    }
  }

  /**
   * Relación Inversa con Entrada
   */
  public function entrada()
  {
    return $this->belongsTo(Entrada::class, 'codEntrada', 'codEntrada');
  }

  /**
   * Relación con ArchivoGeneral
   */
  public function archivo()
  {
    return $this->belongsTo(ArchivoGeneral::class, 'codArchivo', 'codArchivo');
  }

  /**
   * Devuelve la URL pública de la imagen
   */
  public function getImgUrl(): string
  {
    if (!$this->codArchivo) {
      return '';
    }
    return $this->archivo ? $this->archivo->getImgUrl() : '';
  }

  /**
   * Scope para fotos activas
   */
  public function scopeActivos($query)
  {
    return $query->where('activo', 1);
  }

  /**
   * Busca una foto perteneciente a una entrada específica o lanza 404
   */
  public static function findOrFailByEntrada($codEntrada, $codFoto): self
  {
    return static::where('codEntrada', $codEntrada)
      ->where('codFoto', $codFoto)
      ->firstOrFail();
  }

  /**
   * Alias de findOrFailByEntrada
   */
  public static function buscarDeEntrada($codEntrada, $codFoto): self
  {
    return static::findOrFailByEntrada($codEntrada, $codFoto);
  }

  /**
   * Obtiene el orden máximo de las fotos para una entrada
   */
  public static function getMaxOrden($codEntrada): int
  {
    return (int) (static::where('codEntrada', $codEntrada)->max('orden') ?? 0);
  }

  /**
   * Obtiene el siguiente orden correlativo para una nueva foto de una entrada
   */
  public static function getSiguienteOrden($codEntrada): int
  {
    return static::getMaxOrden($codEntrada) + 1;
  }

  /**
   * Actualiza el orden de una foto de la entrada
   */
  public static function actualizarOrden($codFoto, $codEntrada, $orden): void
  {
    static::where('codFoto', $codFoto)
      ->where('codEntrada', $codEntrada)
      ->update(['orden' => (int) $orden]);
  }

  /**
   * Actualiza el orden de múltiples fotos de una entrada
   */
  public static function actualizarOrdenes($codEntrada, array $ordenes): void
  {
    foreach ($ordenes as $codFoto => $orden) {
      static::actualizarOrden($codFoto, $codEntrada, $orden);
    }
  }
}
