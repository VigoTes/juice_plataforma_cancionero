<?php

namespace App\Models;

use Illuminate\Http\Request;

class Carousel extends MaracModel
{
  public $table = 'carousel';
  protected $primaryKey = 'codCarousel';
  public $timestamps = false;

  protected $fillable = [
    'codigo_unico',
    'nombre',
    'activo'
  ];

  public function setDataFromRequest(Request $request)
  {
    $this->codigo_unico = $request->codigo_unico;
    $this->nombre = $request->nombre;
    $this->activo = $request->activo ?? 1;
  }

  // Relación Uno a Muchos con FotoCarousel
  public function fotos()
  {
    return $this->hasMany(FotoCarousel::class, 'codCarousel', 'codCarousel')
      ->orderBy('orden', 'ASC');
  }

  // Retorna un carrusel activo por su código único con sus fotos activas
  public static function getByCodigoUnico($codigo_unico)
  {
    return static::with(['fotos' => function ($query) {
      $query->where('activo', 1)->with(['archivoDesktop']);
    }])
      ->where('codigo_unico', $codigo_unico)
      ->where('activo', 1)
      ->first();
  }

  public static function getCarouselActivos()
  {
    return static::where('activo', 1)
      ->orderBy('nombre', 'ASC')
      ->get();
  }

  // Verifica si un código único ya está registrado.
  // Retorna true si existe, false si está libre.
  public static function existeCodigoUnico(string $codigo, $codCarouselExcluido = null): bool
  {
    $query = static::where('codigo_unico', $codigo);

    // Si pasamos un ID, lo excluimos (para actualizar)
    if ($codCarouselExcluido) {
      $query->where('codCarousel', '!=', $codCarouselExcluido);
    }

    return $query->exists();
  }
}
