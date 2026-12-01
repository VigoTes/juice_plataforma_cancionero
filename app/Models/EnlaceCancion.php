<?php

namespace App\Models;

use App\Enums\PlataformaEnlace;
use App\Exceptions\ErrorValidacion;

//START MODEL_HELPER
/**
 * @property int $codEnlace int(11)
 * @property int $codCancion int(11)
 * @property string $plataforma varchar(30)    youtube | spotify | apple_music | instagram | otro
 * @property string $nombre varchar(100) NULLABLE    texto del botón si es otro; si no, el de la plataforma
 * @property string $texto_accion varchar(50) NULLABLE    Ej: Ver videolyric, Escuchar
 * @property string $url varchar(500)
 * @property int $orden int(11)
 * @method static EnlaceCancion findOrFail($primary_key)
 * @method static EnlaceCancion | null find($primary_key)
 * @method static \App\Collections\EnlaceCancionCollection all()
 * @method static \App\Builders\EnlaceCancionBuilder query()
 * @method static \App\Builders\EnlaceCancionBuilder where(string $column,string $operator, string $value)
 * @method static \App\Builders\EnlaceCancionBuilder where(string $column,string $value)
 * @method static \App\Builders\EnlaceCancionBuilder whereNotNull(string $column)
 * @method static \App\Builders\EnlaceCancionBuilder whereNull(string $column)
 * @method static \App\Builders\EnlaceCancionBuilder whereIn(string $column,array $array)
 * @method static \App\Builders\EnlaceCancionBuilder orderBy(string $column,array $sentido)
 */
//END MODEL_HELPER

class EnlaceCancion extends MaracModel
{
  public $table = "enlace_cancion";
  protected $primaryKey = "codEnlace";
  public $timestamps = false;

  protected $casts = [
    'orden' => 'integer',
  ];

  /*
    Reemplaza los enlaces de la canción por las filas enviadas desde el formulario
    (arrays paralelos enlace_plataforma[], enlace_nombre[], enlace_accion[], enlace_url[]).
    Las filas sin URL se ignoran.
  */
  public static function sincronizarDesdeFormulario(Cancion $cancion, array $plataformas, array $nombres, array $acciones, array $urls)
  {
    static::query()->where('codCancion', $cancion->codCancion)->delete();

    $orden = 1;
    foreach ($urls as $i => $url) {
      $url = trim((string) $url);
      if ($url === '') continue;

      if (!preg_match('#^https?://#i', $url)) {
        throw new ErrorValidacion("El enlace \"$url\" debe empezar con http:// o https://");
      }

      $plataforma = $plataformas[$i] ?? PlataformaEnlace::Otro;
      if (!PlataformaEnlace::existe($plataforma)) {
        $plataforma = PlataformaEnlace::Otro;
      }

      $enlace = new EnlaceCancion();
      $enlace->codCancion = $cancion->codCancion;
      $enlace->plataforma = $plataforma;
      $enlace->nombre = trim((string) ($nombres[$i] ?? '')) ?: null;
      $enlace->texto_accion = trim((string) ($acciones[$i] ?? '')) ?: null;
      $enlace->url = mb_substr($url, 0, 500);
      $enlace->orden = $orden++;
      $enlace->save();
    }
  }

  public function getNombreBoton(): string
  {
    if ($this->nombre) {
      return $this->nombre;
    }
    return PlataformaEnlace::GetNombresAparentes()[$this->plataforma] ?? 'Enlace';
  }

  public function getTextoAccion(): string
  {
    if ($this->texto_accion) {
      return $this->texto_accion;
    }
    return PlataformaEnlace::GetAccionesPorDefecto()[$this->plataforma] ?? 'Abrir';
  }
}
