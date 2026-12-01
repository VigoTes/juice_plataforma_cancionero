<?php

namespace App\Models;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FotoCarousel extends MaracModel
{
  public $table = 'foto_carousel';
  protected $primaryKey = 'codFoto';
  public $timestamps = false;

  protected $fillable = [
    'codCarousel',
    'orden',
    'nombre',
    'url',
    'activo',
    'codArchivoDesktop'
  ];

  /**
   * Carga los datos desde un Request del formulario
   */
  public function setDataFromRequest(Request $request)
  {
    if ($request->has('codCarousel')) {
      $this->codCarousel = $request->codCarousel;
    }
    if ($request->has('orden')) {
      $this->orden = $request->orden;
    }
    $this->nombre = $request->nombre;
    $this->url = $request->url;
    $this->activo = $request->activo ?? 1;
    $this->codArchivoDesktop = $request->codArchivoDesktop ?? null;
  }

  /**
   * Relación Inversa con Carousel
   */
  public function carousel()
  {
    return $this->belongsTo(Carousel::class, 'codCarousel', 'codCarousel');
  }

  public function archivoDesktop()
  {
    return $this->belongsTo(ArchivoGeneral::class, 'codArchivoDesktop', 'codArchivo');
  }

  /**
   * Devuelve la URL pública completa para la imagen Desktop
   */
  public function getImgUrl(): string
  {
    if (!$this->codArchivoDesktop) {
      return '';
    }
    return $this->archivoDesktop->getImgUrl();
  }
}
