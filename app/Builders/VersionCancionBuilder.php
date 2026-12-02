<?php

namespace App\Builders;

use Illuminate\Database\Eloquent\Builder;
use App\Collections\VersionCancionCollection;
use App\Models\VersionCancion;

/**
 * @method static VersionCancionBuilder query()
 * @method static VersionCancionBuilder where(string $column,string $operator, string $value)
 * @method static VersionCancionBuilder where(string $column,string $value)
 * @method static VersionCancionBuilder whereNotNull(string $column) 
 * @method static VersionCancionBuilder whereNull(string $column) 
 * @method static VersionCancionBuilder whereIn(string $column,array $array)
 * @method static VersionCancionBuilder orderBy(string $column,array $sentido) 
 * @method static VersionCancionBuilder select(array|string $columns)
 * @method static VersionCancionBuilder distinct()
 * @method static VersionCancionBuilder orWhere(string $column, string $operator = null, mixed $value = null)
 * @method static VersionCancionBuilder whereBetween(string $column, array $values)
 * @method static VersionCancionBuilder whereNotBetween(string $column, array $values)
 * @method static VersionCancionBuilder whereNotIn(string $column, array $values)
 * @method static VersionCancionBuilder whereDate(string $column, string $operator, string|\DateTimeInterface $value)
 * @method static VersionCancionBuilder whereMonth(string $column, string $operator, int $value)
 * @method static VersionCancionBuilder whereYear(string $column, string $operator, int $value)
 * @method static VersionCancionBuilder whereColumn(string $first, string $operator, string $second)
 * @method static VersionCancionBuilder orWhereColumn(string $first, string $operator, string $second)
 * @method static VersionCancionBuilder groupBy(string ...$groups)
 * @method static VersionCancionBuilder limit(int $value)
 * @method static int count()
 * @method static VersionCancionCollection get(array|string $columns = ["*"])
 * @method static VersionCancion|null first()
 */
/** @phpstan-type VersionCancionColumna "codVersion"|"codCancion"|"nombre"|"descripcion"|"archivo"|"duracion_seg"|"onda"|"fecha_grabacion"|"es_principal"|"visible"|"orden" */

class VersionCancionBuilder extends Builder {

/**
   * @param VersionCancionColumna $column
   */
  public function where($column, $operator = null, $value = null, $boolean = " and "): static
  {
    return parent::where($column, $operator, $value, $boolean);
  }

  /**
   * @param VersionCancionColumna $column
   */
  public function whereNull($column, $boolean = " and ", $not = false): static
  {
    return parent::whereNull($column, $boolean, $not);
  }

  /**
   * @param VersionCancionColumna $column
   */
  public function whereNotNull($column, $boolean = " and "): static
  {
    return parent::whereNotNull($column, $boolean);
  }

  /**
   * @param VersionCancionColumna $column
   */
  public function whereIn($column, $values, $boolean = " and ", $not = false): static
  {
    return parent::whereIn($column, $values, $boolean, $not);
  }

  /**
   * @param VersionCancionColumna $column
   */
  public function whereNotIn($column, $values, $boolean = " and "): static
  {
    return parent::whereNotIn($column, $values, $boolean);
  }

  /**
   * @param VersionCancionColumna $column
   */
  public function orderBy($column, $direction = "asc"): static
  {
    return parent::orderBy($column, $direction);
  }

  /**
   * @param VersionCancionColumna $column
   */
  public function whereBetween($column, iterable $values, $boolean = " and ", $not = false): static
  {
    return parent::whereBetween($column, $values, $boolean, $not);
  }

  /**
   * @param VersionCancionColumna $column
   */
  public function groupBy(...$groups): static
  {
    return parent::groupBy(...$groups);
  }

  /**
   * @return VersionCancionCollection
   */
  public function get($columns = ["*"]): VersionCancionCollection
  {
    return parent::get($columns);
  }

  /**
   * @return VersionCancion|null
   */
  public function first($columns = ["*"]): ?VersionCancion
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
