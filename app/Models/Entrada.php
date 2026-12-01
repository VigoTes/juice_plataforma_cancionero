<?php

namespace App\Models;

use App\Enums\TipoEntrada;
use App\Utils\Configuracion;
use App\Utils\FechaHelper;
use Illuminate\Support\Str;

//START MODEL_HELPER
/**
 * @property int $codEntrada int(11)     
 * @property string $titulo varchar(300) NULLABLE    
 * @property int $anio int(11) NULLABLE    
 * @property int $orden int(11) NULLABLE    
 * @property string $fh_creacion date NULLABLE    
 * @property string $slug varchar(150)     
 * @property string $tipo varchar(30) NULLABLE    
 * @property int $activo tinyint(4) NULLABLE    
 * @property string $descripcion text NULLABLE    
 * @property string $datos_json longtext NULLABLE    
 * @property int $codArchivoFoto int(11) NULLABLE    
 * @property int $codUsuarioCreador int(11) NULLABLE    
 * @method static Entrada findOrFail($primary_key)
 * @method static Entrada | null find($primary_key)
 * @method static \App\Collections\EntradaCollection all()
 * @method static \App\Builders\EntradaBuilder query()
 * @method static \App\Builders\EntradaBuilder where(string $column,string $operator, string $value)
 * @method static \App\Builders\EntradaBuilder where(string $column,string $value)
 * @method static \App\Builders\EntradaBuilder whereNotNull(string $column) 
 * @method static \App\Builders\EntradaBuilder whereNull(string $column) 
 * @method static \App\Builders\EntradaBuilder whereIn(string $column,array $array)
 * @method static \App\Builders\EntradaBuilder orderBy(string $column,array $sentido) 
 */
//END MODEL_HELPER

class Entrada extends MaracModel
{
  public $table = "entrada";
  protected $primaryKey = "codEntrada";
  public $timestamps = false;

  protected $casts = [
      'activo' => 'boolean',
      'datos_json' => 'array',
      'orden' => 'integer',
  ];

  public function setDataFromRequest($request)
  {
    $this->titulo = $request->titulo;
    $this->tipo = $request->tipo;
    $this->slug = $request->slug;
    $this->activo = $request->activo ?? 1;
    $this->descripcion = $request->descripcion;
    $this->codArchivoFoto = $request->codArchivoFoto;
    $this->anio = (($this->esEdicionActual() || $this->esEdicionPasada() || $this->esConvocatoria() || $this->esSeleccionOficial()) && !empty($request->anio)) ? (int)$request->anio : null;
    $this->orden = $request->orden ?? 0;
    if ($request->has('datos_json')) {
      $this->datos_json = is_string($request->datos_json) ? json_decode($request->datos_json, true) : $request->datos_json;
    }
  }

  public function archivoFoto()
  {
    return $this->belongsTo(ArchivoGeneral::class, 'codArchivoFoto', 'codArchivo');
  }

  public function getUrlFotoAttribute()
  {
    if (!empty($this->attributes['url_foto'])) {
      return $this->attributes['url_foto'];
    }
    if (!$this->codArchivoFoto) {
      return '';
    }
    return $this->archivoFoto ? $this->archivoFoto->getImgUrl() : '';
  }

  public function fotos()
  {
    return $this->hasMany(FotoEntrada::class, 'codEntrada', 'codEntrada')
      ->orderBy('orden', 'ASC');
  }

  public function fotosActivas()
  {
    return $this->hasMany(FotoEntrada::class, 'codEntrada', 'codEntrada')
      ->where('activo', 1)
      ->orderBy('orden', 'ASC');
  }

  public function getFhCreacion()
  {
    if ($this->fh_creacion == null) return '';
    return FechaHelper::formatoParaVistas($this->fh_creacion);
  }

  public function getFhCreacionEscrita()
  {
    if ($this->fh_creacion == null) return '';
    return FechaHelper::formatoFechaParaVistasEscrita($this->fh_creacion);
  }

  public function getUsuarioCreador()
  {
    return $this->belongsTo(Usuario::class, 'codUsuarioCreador');
  }

  public function scopeTipo($query, string $tipo)
  {
    return $query->where('tipo', $tipo);
  }

  public function scopeActivos($query)
  {
    return $query->where('activo', 1);
  }

  public function getTipoNombre(): string
  {
    if (!$this->tipo) return '';
    $nombres = TipoEntrada::GetNombresAparentes();
    return $nombres[$this->tipo] ?? $this->tipo;
  }

  public function esEdicionActual(): bool
  {
    return $this->tipo === TipoEntrada::EdicionActual;
  }

  public function esEdicionPasada(): bool
  {
    return $this->tipo === TipoEntrada::EdicionPasada;
  }

  public function esConvocatoria(): bool
  {
    return $this->tipo === TipoEntrada::Convocatoria;
  }

  public function esConvocatoriaPrani(): bool
  {
    return $this->esConvocatoria();
  }

  public function esSeleccionOficial(): bool
  {
    return $this->tipo === TipoEntrada::SeleccionOficial;
  }

  public function esAsesor(): bool
  {
    return $this->tipo === TipoEntrada::Asesor;
  }

  public function esJurado(): bool
  {
    return $this->tipo === TipoEntrada::Jurado;
  }

  public function esAliado(): bool
  {
    return $this->tipo === TipoEntrada::Aliado;
  }

  public static function getEntradasActivas()
  {
    return static::where('activo', 1)
      ->orderBy('fh_creacion', 'DESC')
      ->get();
  }

  public static function buscarActivaPorSlug(string $slug): self
  {
    return static::where('slug', $slug)
      ->where('activo', 1)
      ->firstOrFail();
  }

  // ----- Consultas Estáticas por Tipo -----

  public static function getEdicionActual()
  {
    return static::tipo(TipoEntrada::EdicionActual)
      ->activos()
      ->with(['fotos' => function ($query) {
        $query->where('activo', 1)->with('archivo');
      }])
      ->first();
  }

  public static function getEdicionesPasadas()
  {
    return static::tipo(TipoEntrada::EdicionPasada)
      ->activos()
      ->with(['fotos' => function ($query) {
        $query->where('activo', 1)->with('archivo');
      }])
      ->orderBy('orden', 'ASC')
      ->orderBy('anio', 'DESC')
      ->orderBy('fh_creacion', 'DESC')
      ->get();
  }

  public static function getConvocatoriaActiva(): ?self
  {
    return static::tipo(TipoEntrada::Convocatoria)
      ->activos()
      ->orderBy('anio', 'DESC')
      ->orderBy('fh_creacion', 'DESC')
      ->first();
  }

  public static function getSeleccionOficialActiva(): ?self
  {
    return static::tipo(TipoEntrada::SeleccionOficial)
      ->activos()
      ->orderBy('anio', 'DESC')
      ->orderBy('fh_creacion', 'DESC')
      ->first();
  }

  public static function getAsesores()
  {
    return static::tipo(TipoEntrada::Asesor)
      ->activos()
      ->orderBy('orden', 'ASC')
      ->orderBy('fh_creacion', 'DESC')
      ->get();
  }

  public static function getJurados()
  {
    return static::tipo(TipoEntrada::Jurado)
      ->activos()
      ->orderBy('orden', 'ASC')
      ->orderBy('fh_creacion', 'DESC')
      ->get();
  }

  public static function getAliados()
  {
    return static::tipo(TipoEntrada::Aliado)
      ->activos()
      ->with('archivoFoto')
      ->orderBy('orden', 'ASC')
      ->orderBy('codEntrada', 'ASC')
      ->get();
  }

  // ----- Helpers para datos_json -----

  public function getBurbujaUbicacion(): string
  {
    return $this->datos_json['ubicacion'] ?? '';
  }

  public function getBurbujaFechas(): string
  {
    return $this->datos_json['fechas'] ?? '';
  }

  public function getBurbujaLugar(): string
  {
    return $this->datos_json['lugar'] ?? '';
  }

  /** Fecha exacta (Y-m-d) de inicio del festival, usada por Google para mostrar el evento. */
  public function getFechaInicio(): string
  {
    return $this->datos_json['fecha_inicio'] ?? '';
  }

  /** Fecha exacta (Y-m-d) de fin del festival. */
  public function getFechaFin(): string
  {
    return $this->datos_json['fecha_fin'] ?? '';
  }

  /**
   * Datos estructurados schema.org/Event de la edición actual (JSON-LD para Google).
   * Devuelve null si no hay fecha de inicio, porque Google la exige.
   */
  public function getDatosEstructuradosEvento(): ?array
  {
    if (!$this->esEdicionActual() || $this->getFechaInicio() === '') {
      return null;
    }

    $evento = [
      '@context' => 'https://schema.org',
      '@type' => 'Event',
      'name' => trim('Aynimation ' . ($this->anio ?? '')),
      'description' => trim(strip_tags((string) $this->descripcion)) ?: 'Festival de Animación Aynimation.',
      'startDate' => $this->getFechaInicio(),
      'endDate' => $this->getFechaFin() ?: $this->getFechaInicio(),
      'eventStatus' => 'https://schema.org/EventScheduled',
      'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
      'image' => [Configuracion::dominioPublico . '/img/og-aynimation.jpg'],
      'url' => Configuracion::dominioPublico . '/ediciones',
      'organizer' => [
        '@type' => 'Organization',
        'name' => 'Aynimation',
        'url' => Configuracion::dominioPublico . '/',
      ],
    ];

    if ($this->getBurbujaLugar() !== '' || $this->getBurbujaUbicacion() !== '') {
      $evento['location'] = [
        '@type' => 'Place',
        'name' => $this->getBurbujaLugar() ?: $this->getBurbujaUbicacion(),
        'address' => [
          '@type' => 'PostalAddress',
          'addressLocality' => $this->getBurbujaUbicacion(),
          'addressCountry' => 'PE',
        ],
      ];
    }

    return $evento;
  }

  public function getEstadisticas(): array
  {
    if ($this->esEdicionPasada() && is_array($this->datos_json)) {
      // Validar que sea una lista indexada de estadísticas
      if (array_is_list($this->datos_json)) {
        return $this->datos_json;
      }
    }
    if ($this->esSeleccionOficial() && is_array($this->datos_json)) {
      return $this->datos_json['estadisticas'] ?? [];
    }
    return [];
  }

  public function getUrlBases(): string
  {
    return is_array($this->datos_json) ? ($this->datos_json['url_bases'] ?? '') : '';
  }

  public function getUrlPostulacion(): string
  {
    return is_array($this->datos_json) ? ($this->datos_json['url_postulacion'] ?? '') : '';
  }

  public function getUrlFormulario(): string
  {
    return is_array($this->datos_json) ? ($this->datos_json['url_formulario'] ?? '') : '';
  }

  public function getUrlFilmfreeway(): string
  {
    return is_array($this->datos_json) ? ($this->datos_json['url_filmfreeway'] ?? '') : '';
  }

  public function getCategorias(): array
  {
    if (!$this->esSeleccionOficial() || empty($this->descripcion)) {
      return [];
    }
    return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $this->descripcion))));
  }
}
