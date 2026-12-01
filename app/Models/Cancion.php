<?php

namespace App\Models;

use App\Enums\EstadoCancion;
use App\Utils\AlmacenCancionero;
use App\Utils\FechaHelper;
use App\Utils\TextoCancion;
use App\Exceptions\ErrorValidacion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

//START MODEL_HELPER
/**
 * @property int $codCancion int(11)
 * @property string $titulo varchar(200)
 * @property string $slug varchar(200)    para la URL: /cancion/canto
 * @property string $estado varchar(20)    inedita | publicada (si ya salió en plataformas)
 * @property int $visible tinyint(4)    si aparece en la web pública
 * @property string $descripcion_corta varchar(300) NULLABLE    texto del listado y de la vista previa al compartir
 * @property string $resena text NULLABLE    Sobre la canción. Texto plano: ## subtítulo, - viñeta, **negrita**
 * @property string $cita text NULLABLE    fragmento destacado de la letra
 * @property string $letra text NULLABLE    estrofas separadas por una línea en blanco
 * @property string $acordes text NULLABLE    acordes encima de la letra, en monoespaciado
 * @property string $tonalidad varchar(20) NULLABLE
 * @property string $creditos text NULLABLE    una línea por dato: Etiqueta: Valor
 * @property string $portada varchar(300) NULLABLE    ruta relativa dentro de public/media/cancionero
 * @property string $portada_alt varchar(500) NULLABLE    descripción de la portada para lectores de pantalla
 * @property string $fecha_lanzamiento date NULLABLE
 * @property int $orden int(11)
 * @property string $fh_creacion datetime NULLABLE
 * @property int $codUsuarioCreador int(11) NULLABLE
 * @method static Cancion findOrFail($primary_key)
 * @method static Cancion | null find($primary_key)
 * @method static \App\Collections\CancionCollection all()
 * @method static \App\Builders\CancionBuilder query()
 * @method static \App\Builders\CancionBuilder where(string $column,string $operator, string $value)
 * @method static \App\Builders\CancionBuilder where(string $column,string $value)
 * @method static \App\Builders\CancionBuilder whereNotNull(string $column)
 * @method static \App\Builders\CancionBuilder whereNull(string $column)
 * @method static \App\Builders\CancionBuilder whereIn(string $column,array $array)
 * @method static \App\Builders\CancionBuilder orderBy(string $column,array $sentido)
 */
//END MODEL_HELPER

class Cancion extends MaracModel
{
  public $table = "cancion";
  protected $primaryKey = "codCancion";
  public $timestamps = false;

  protected $casts = [
    'visible' => 'integer',
    'orden' => 'integer',
  ];

  /* ---------------------------- Relaciones ---------------------------- */

  public function versiones()
  {
    return $this->hasMany(VersionCancion::class, 'codCancion', 'codCancion')
      ->orderBy('orden', 'ASC')->orderBy('codVersion', 'ASC');
  }

  public function versionesVisibles()
  {
    return $this->hasMany(VersionCancion::class, 'codCancion', 'codCancion')
      ->where('visible', 1)
      ->orderBy('orden', 'ASC')->orderBy('codVersion', 'ASC');
  }

  public function enlaces()
  {
    return $this->hasMany(EnlaceCancion::class, 'codCancion', 'codCancion')
      ->orderBy('orden', 'ASC')->orderBy('codEnlace', 'ASC');
  }

  /* ---------------------------- Consultas del sitio público ---------------------------- */

  /* Solo canciones visibles y con al menos una versión visible */
  public static function getVisiblesParaWeb()
  {
    return static::query()
      ->where('visible', 1)
      ->whereHas('versionesVisibles')
      ->with('versionesVisibles')
      ->orderBy('orden', 'ASC')
      ->orderBy('titulo', 'ASC')
      ->get();
  }

  public static function findBySlug(string $slug): ?Cancion
  {
    return static::query()->where('slug', $slug)->first();
  }

  public function sePuedeVerEnWeb(): bool
  {
    return $this->getAttribute('visible') == 1 && $this->versionesVisibles()->exists();
  }

  /* ---------------------------- Datos desde el panel ---------------------------- */

  public function setDataFromRequest(Request $request)
  {
    $this->titulo = trim((string) $request->titulo);
    $this->estado = $request->estado;
    // "visible" choca con la propiedad $visible de Eloquent: se usa setAttribute
    $this->setAttribute('visible', $request->visible == 1 ? 1 : 0);
    $this->descripcion_corta = static::textoONulo($request->descripcion_corta);
    $this->resena = static::textoONulo($request->resena);
    $this->cita = static::textoONulo($request->cita);
    $this->letra = static::textoONulo($request->letra);
    $this->acordes = static::textoONulo($request->acordes, false);
    $this->tonalidad = static::textoONulo($request->tonalidad);
    $this->creditos = static::textoONulo($request->creditos);
    $this->portada_alt = static::textoONulo($request->portada_alt);
    $this->fecha_lanzamiento = $request->fecha_lanzamiento ?: null;
    $this->orden = (int) ($request->orden ?? 0);

    $slug = Str::slug($request->slug ?: $this->titulo);
    if ($slug === '') {
      throw new ErrorValidacion("No se pudo generar la dirección (slug) de la canción a partir del título.");
    }
    $this->slug = $slug;

    if (!array_key_exists($this->estado, EstadoCancion::GetNombresAparentes())) {
      throw new ErrorValidacion("Estado de canción no válido.");
    }
    if ($this->titulo === '') {
      throw new ErrorValidacion("El título es obligatorio.");
    }
  }

  public function verificarSlugUnico()
  {
    $repetido = static::query()->where('slug', $this->slug)
      ->where('codCancion', '!=', $this->codCancion ?? 0)
      ->exists();
    if ($repetido) {
      throw new ErrorValidacion("Ya existe otra canción con la dirección \"{$this->slug}\". Cambia el título o el slug.");
    }
  }

  /* Los acordes conservan los espacios iniciales: alinean el acorde sobre la sílaba */
  private static function textoONulo($valor, bool $recortar = true): ?string
  {
    $texto = str_replace(["\r\n", "\r"], "\n", (string) $valor);
    $texto = $recortar ? trim($texto) : rtrim($texto);
    if (trim($texto) === '') {
      return null;
    }
    return $recortar ? $texto : ltrim($texto, "\n");
  }

  /* ---------------------------- Getters para vistas ---------------------------- */

  public function esPublicada(): bool
  {
    return $this->estado === EstadoCancion::Publicada;
  }

  public function esInedita(): bool
  {
    return $this->estado === EstadoCancion::Inedita;
  }

  public function getEstadoNombre(): string
  {
    return EstadoCancion::GetNombresAparentes()[$this->estado] ?? $this->estado;
  }

  public function getUrlPortada(): string
  {
    return AlmacenCancionero::url($this->portada);
  }

  public function getUrlPublica(): string
  {
    return route('public.cancion', $this->slug);
  }

  public function getFechaLanzamiento(): string
  {
    return $this->fecha_lanzamiento ? FechaHelper::formatoParaVistas($this->fecha_lanzamiento) : '';
  }

  public function getAnioLanzamiento(): string
  {
    return $this->fecha_lanzamiento ? date('Y', strtotime($this->fecha_lanzamiento)) : '';
  }

  /* La versión que suena al abrir la ficha: la marcada como principal, o la primera por orden */
  public function getVersionPrincipal(): ?VersionCancion
  {
    $visibles = $this->versionesVisibles;
    return $visibles->firstWhere('es_principal', 1) ?? $visibles->first();
  }

  public function getResenaHtml(): string
  {
    return TextoCancion::resenaAHtml($this->resena);
  }

  public function getEstrofas(): array
  {
    return TextoCancion::aEstrofas($this->letra);
  }

  public function getLineasCita(): array
  {
    $texto = TextoCancion::normalizarSaltos($this->cita);
    return $texto === '' ? [] : explode("\n", $texto);
  }

  public function getCreditos(): array
  {
    return TextoCancion::aCreditos($this->creditos);
  }

  /* Texto para buscadores y para la vista previa al compartir */
  public function getDescripcionParaCompartir(): string
  {
    if ($this->descripcion_corta) {
      return $this->descripcion_corta;
    }
    $estado = $this->esInedita() ? 'canción inédita' : 'canción';
    return "Escucha {$this->titulo}, $estado de Juguito de Maracuyá: versiones, letra y acordes.";
  }

  /* ---------------------------- Eliminación ---------------------------- */

  public function eliminarConTodo()
  {
    foreach ($this->versiones as $version) {
      $version->eliminarConArchivo();
    }
    EnlaceCancion::query()->where('codCancion', $this->codCancion)->delete();
    AlmacenCancionero::eliminar($this->portada);
    $this->delete();
  }
}
