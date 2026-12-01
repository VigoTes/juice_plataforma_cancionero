<?php

namespace App\Models;

use Illuminate\Http\Request;

class SeccionHero extends MaracModel
{
  public $table = 'seccion_hero';
  protected $primaryKey = 'codSeccionHero';
  public $timestamps = false;

  protected $fillable = [
    'codigo_unico',
    'nombre',
    'titulo',
    'descripcion',
    'datos_json',
    'codArchivoDesktop',
    'codArchivoMobile',
    'activo'
  ];

  protected $casts = [
    'activo' => 'boolean',
    'datos_json' => 'array',
  ];

  public function newEloquentBuilder($query)
  {
    return new \Illuminate\Database\Eloquent\Builder($query);
  }

  public function newCollection(array $models = [])
  {
    return new \Illuminate\Database\Eloquent\Collection($models);
  }

  public function setDataFromRequest(Request $request)
  {
    $this->descripcion = $request->descripcion;
    $this->activo = $request->has('activo') ? (int)$request->activo : 1;

    if ($request->has('codArchivoDesktop')) {
      $this->codArchivoDesktop = $request->codArchivoDesktop ?: null;
    }
    if ($request->has('codArchivoMobile')) {
      $this->codArchivoMobile = $request->codArchivoMobile ?: null;
    }

    // Procesar botones desde el request
    $datos = is_array($this->datos_json) ? $this->datos_json : [];
    
    if ($request->has('botones_texto') && is_array($request->botones_texto)) {
      $botonesLimpios = [];
      foreach ($request->botones_texto as $idx => $texto) {
        $texto = trim((string)$texto);
        $url = trim((string)($request->botones_url[$idx] ?? ''));
        $clase = trim((string)($request->botones_clase[$idx] ?? 'button button--pink'));
        if ($texto !== '') {
          $botonesLimpios[] = [
            'texto' => $texto,
            'url' => $url,
            'clase' => $clase ?: 'button button--pink'
          ];
        }
      }
      if (count($botonesLimpios) > 2) {
        throw new \Exception("Solo se permite un máximo de 2 botones para el hero.");
      }
      $datos['botones'] = $botonesLimpios;
    } elseif ($request->has('botones') && is_array($request->botones)) {
      $botonesLimpios = [];
      foreach ($request->botones as $btn) {
        $texto = trim($btn['texto'] ?? '');
        $url = trim($btn['url'] ?? '');
        if ($texto !== '') {
          $botonesLimpios[] = [
            'texto' => $texto,
            'url' => $url,
            'clase' => $btn['clase'] ?? 'button button--pink'
          ];
        }
      }
      if (count($botonesLimpios) > 2) {
        throw new \Exception("Solo se permite un máximo de 2 botones para el hero.");
      }
      $datos['botones'] = $botonesLimpios;
    } else {
      $datos['botones'] = [];
    }

    // Campos extra opcionales según el hero
    if ($request->has('etiqueta_1')) {
      $datos['etiqueta_1'] = $request->etiqueta_1;
    }
    if ($request->has('etiqueta_2')) {
      $datos['etiqueta_2'] = $request->etiqueta_2;
    }
    if ($request->has('etiqueta_3')) {
      $datos['etiqueta_3'] = $request->etiqueta_3;
    }
    if ($request->has('fecha_texto')) {
      $datos['fecha_texto'] = $request->fecha_texto;
    }

    $this->datos_json = $datos;
  }

  /**
   * Obtiene el hero activo por su código único.
   */
  public static function getByCodigo(string $codigo): ?self
  {
    static::poblarHeroesInicialesSiNoExisten();
    return static::where('codigo_unico', $codigo)
      ->where('activo', 1)
      ->first();
  }

  /**
   * Obtiene los botones configurados en datos_json.
   */
  public function getBotones(): array
  {
    if (is_array($this->datos_json) && isset($this->datos_json['botones']) && is_array($this->datos_json['botones'])) {
      return $this->datos_json['botones'];
    }
    return [];
  }

  /**
   * Obtiene un valor específico de datos_json o un default.
   */
  public function getDato(string $clave, $default = '')
  {
    if (is_array($this->datos_json) && isset($this->datos_json[$clave])) {
      return $this->datos_json[$clave];
    }
    return $default;
  }

  /**
   * Relación con ArchivoGeneral para imagen de fondo Desktop
   */
  public function archivoDesktop()
  {
    return $this->belongsTo(ArchivoGeneral::class, 'codArchivoDesktop', 'codArchivo');
  }

  /**
   * Relación con ArchivoGeneral para imagen de fondo Mobile
   */
  public function archivoMobile()
  {
    return $this->belongsTo(ArchivoGeneral::class, 'codArchivoMobile', 'codArchivo');
  }

  /**
   * Devuelve la URL de la imagen de fondo para Desktop
   */
  public function getImgDesktopUrl(): string
  {
    if (!$this->codArchivoDesktop) {
      return '';
    }
    return $this->archivoDesktop ? $this->archivoDesktop->getImgUrl() : '';
  }

  /**
   * Devuelve la URL de la imagen de fondo para Mobile
   */
  public function getImgMobileUrl(): string
  {
    if (!$this->codArchivoMobile) {
      return '';
    }
    return $this->archivoMobile ? $this->archivoMobile->getImgUrl() : '';
  }

  /**
   * Si la tabla está vacía, inserta los 4 heroes por defecto con sus datos actuales.
   */
  public static function poblarHeroesInicialesSiNoExisten()
  {
    if (static::count() > 0) {
      return;
    }

    $heroes = [
      [
        'codigo_unico' => 'home',
        'nombre' => 'Hero - Inicio (Home)',
        'titulo' => 'aynimation',
        'descripcion' => '<p>El punto de encuentro de la animación en Perú. Descubre proyecciones, charlas y espacios de formación. Acompáñanos del 4 al 8 de noviembre en Trujillo.</p>',
        'datos_json' => [
          'botones' => [
            ['texto' => 'Ver programa', 'url' => '/seleccion_oficial', 'clase' => 'button button--pink']
          ]
        ],
        'activo' => 1
      ],
      [
        'codigo_unico' => 'seleccion_oficial',
        'nombre' => 'Hero - Selección Oficial',
        'titulo' => 'Selección<br>Oficial',
        'descripcion' => '<p class="selection-hero__announcement">¡Abrimos convocatoria!</p><p>Postula tu cortometraje de animación en nuestras categorías oficiales.</p>',
        'datos_json' => [
          'etiqueta_1' => 'iv Edición',
          'etiqueta_2' => '2026',
          'botones' => [
            ['texto' => 'Conoce nuestras bases', 'url' => '#convocatoria', 'clase' => 'button button--pink']
          ]
        ],
        'activo' => 1
      ],
      [
        'codigo_unico' => 'prani',
        'nombre' => 'Hero - Prani',
        'titulo' => 'prani',
        'descripcion' => '<p><strong style="color:#f00faf;">Programa de Asesorías de Animación</strong> de forma presencial para proyectos de <strong>cortometraje en etapa de desarrollo.</strong></p>',
        'datos_json' => [
          'etiqueta_1' => 'V Edición',
          'etiqueta_2' => '2026',
          'fecha_texto' => '04 al 06<br>Noviembre',
          'botones' => []
        ],
        'activo' => 1
      ],
      [
        'codigo_unico' => 'ediciones',
        'nombre' => 'Hero - Ediciones',
        'titulo' => 'aynimation',
        'descripcion' => null,
        'datos_json' => [
          'etiqueta_1' => 'IV Edición',
          'etiqueta_2' => 'Noviembre',
          'etiqueta_3' => '2026',
          'botones' => []
        ],
        'activo' => 1
      ]
    ];

    foreach ($heroes as $h) {
      static::create($h);
    }
  }
}
