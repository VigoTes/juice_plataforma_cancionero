<?php

namespace App\Builders;

use Illuminate\Database\Eloquent\Builder;
use App\Collections\CancionCollection;
use App\Models\Cancion;

/**
 * @method static CancionBuilder query()
 * @method static CancionBuilder where(string $column,string $operator, string $value)
 * @method static CancionBuilder where(string $column,string $value)
 * @method static CancionBuilder whereNotNull(string $column) 
 * @method static CancionBuilder whereNull(string $column) 
 * @method static CancionBuilder whereIn(string $column,array $array)
 * @method static CancionBuilder orderBy(string $column,array $sentido) 
 * @method static CancionBuilder select(array|string $columns)
 * @method static CancionBuilder distinct()
 * @method static CancionBuilder orWhere(string $column, string $operator = null, mixed $value = null)
 * @method static CancionBuilder whereBetween(string $column, array $values)
 * @method static CancionBuilder whereNotBetween(string $column, array $values)
 * @method static CancionBuilder whereNotIn(string $column, array $values)
 * @method static CancionBuilder whereDate(string $column, string $operator, string|\DateTimeInterface $value)
 * @method static CancionBuilder whereMonth(string $column, string $operator, int $value)
 * @method static CancionBuilder whereYear(string $column, string $operator, int $value)
 * @method static CancionBuilder whereColumn(string $first, string $operator, string $second)
 * @method static CancionBuilder orWhereColumn(string $first, string $operator, string $second)
 * @method static CancionBuilder groupBy(string ...$groups)
 * @method static CancionBuilder limit(int $value)
 * @method static int count()
 * @method static CancionCollection get(array|string $columns = ["*"])
 * @method static Cancion|null first()
 */
/** @phpstan-type CancionColumna "codCancion"|"titulo"|"slug"|"estado"|"visible"|"descripcion_corta"|"resena"|"cita"|"letra"|"acordes"|"tonalidad"|"creditos"|"portada"|"portada_alt"|"fecha_lanzamiento"|"orden"|"fh_creacion"|"codUsuarioCreador" */

class CancionBuilder extends Builder {

/**
   * @param CancionColumna $column
   */
  public function where($column, $operator = null, $value = null, $boolean = " and "): static
  {
    return parent::where($column, $operator, $value, $boolean);
  }

  /**
   * @param CancionColumna $column
   */
  public function whereNull($column, $boolean = " and ", $not = false): static
  {
    return parent::whereNull($column, $boolean, $not);
  }

  /**
   * @param CancionColumna $column
   */
  public function whereNotNull($column, $boolean = " and "): static
  {
    return parent::whereNotNull($column, $boolean);
  }

  /**
   * @param CancionColumna $column
   */
  public function whereIn($column, $values, $boolean = " and ", $not = false): static
  {
    return parent::whereIn($column, $values, $boolean, $not);
  }

  /**
   * @param CancionColumna $column
   */
  public function whereNotIn($column, $values, $boolean = " and "): static
  {
    return parent::whereNotIn($column, $values, $boolean);
  }

  /**
   * @param CancionColumna $column
   */
  public function orderBy($column, $direction = "asc"): static
  {
    return parent::orderBy($column, $direction);
  }

  /**
   * @param CancionColumna $column
   */
  public function whereBetween($column, iterable $values, $boolean = " and ", $not = false): static
  {
    return parent::whereBetween($column, $values, $boolean, $not);
  }

  /**
   * @param CancionColumna $column
   */
  public function groupBy(...$groups): static
  {
    return parent::groupBy(...$groups);
  }

  /**
   * @return CancionCollection
   */
  public function get($columns = ["*"]): CancionCollection
  {
    return parent::get($columns);
  }

  /**
   * @return Cancion|null
   */
  public function first($columns = ["*"]): ?Cancion
  {
    return parent::first($columns);
  }


  /**
   * @param int $cant
   */
  public function limit($cant): static
  {
    return parent::limit($cant);
  }

}
