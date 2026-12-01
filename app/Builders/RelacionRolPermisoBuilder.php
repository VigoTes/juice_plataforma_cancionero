<?php

namespace App\Builders;

use Illuminate\Database\Eloquent\Builder;
use App\Collections\RelacionRolPermisoCollection;
use App\Models\RelacionRolPermiso;

/**
 * @method static RelacionRolPermisoBuilder query()
 * @method static RelacionRolPermisoBuilder where(string $column,string $operator, string $value)
 * @method static RelacionRolPermisoBuilder where(string $column,string $value)
 * @method static RelacionRolPermisoBuilder whereNotNull(string $column) 
 * @method static RelacionRolPermisoBuilder whereNull(string $column) 
 * @method static RelacionRolPermisoBuilder whereIn(string $column,array $array)
 * @method static RelacionRolPermisoBuilder orderBy(string $column,array $sentido) 
 * @method static RelacionRolPermisoBuilder select(array|string $columns)
 * @method static RelacionRolPermisoBuilder distinct()
 * @method static RelacionRolPermisoBuilder orWhere(string $column, string $operator = null, mixed $value = null)
 * @method static RelacionRolPermisoBuilder whereBetween(string $column, array $values)
 * @method static RelacionRolPermisoBuilder whereNotBetween(string $column, array $values)
 * @method static RelacionRolPermisoBuilder whereNotIn(string $column, array $values)
 * @method static RelacionRolPermisoBuilder whereDate(string $column, string $operator, string|\DateTimeInterface $value)
 * @method static RelacionRolPermisoBuilder whereMonth(string $column, string $operator, int $value)
 * @method static RelacionRolPermisoBuilder whereYear(string $column, string $operator, int $value)
 * @method static RelacionRolPermisoBuilder whereColumn(string $first, string $operator, string $second)
 * @method static RelacionRolPermisoBuilder orWhereColumn(string $first, string $operator, string $second)
 * @method static RelacionRolPermisoBuilder groupBy(string ...$groups)
 * @method static RelacionRolPermisoBuilder limit(int $value)
 * @method static int count()
 * @method static RelacionRolPermisoCollection get(array|string $columns = ["*"])
 * @method static RelacionRolPermiso|null first()
 */
/** @phpstan-type RelacionRolPermisoColumna "codRelacion"|"codigo_permiso"|"codRol" */

class RelacionRolPermisoBuilder extends Builder {

/**
   * @param RelacionRolPermisoColumna $column
   */
  public function where($column, $operator = null, $value = null, $boolean = " and "): static
  {
    return parent::where($column, $operator, $value, $boolean);
  }

  /**
   * @param RelacionRolPermisoColumna $column
   */
  public function whereNull($column, $boolean = " and ", $not = false): static
  {
    return parent::whereNull($column, $boolean, $not);
  }

  /**
   * @param RelacionRolPermisoColumna $column
   */
  public function whereNotNull($column, $boolean = " and "): static
  {
    return parent::whereNotNull($column, $boolean);
  }

  /**
   * @param RelacionRolPermisoColumna $column
   */
  public function whereIn($column, $values, $boolean = " and ", $not = false): static
  {
    return parent::whereIn($column, $values, $boolean, $not);
  }

  /**
   * @param RelacionRolPermisoColumna $column
   */
  public function whereNotIn($column, $values, $boolean = " and "): static
  {
    return parent::whereNotIn($column, $values, $boolean);
  }

  /**
   * @param RelacionRolPermisoColumna $column
   */
  public function orderBy($column, $direction = "asc"): static
  {
    return parent::orderBy($column, $direction);
  }

  /**
   * @param RelacionRolPermisoColumna $column
   */
  public function whereBetween($column, iterable $values, $boolean = " and ", $not = false): static
  {
    return parent::whereBetween($column, $values, $boolean, $not);
  }

  /**
   * @param RelacionRolPermisoColumna $column
   */
  public function groupBy(...$groups): static
  {
    return parent::groupBy(...$groups);
  }

  /**
   * @return RelacionRolPermisoCollection
   */
  public function get($columns = ["*"]): RelacionRolPermisoCollection
  {
    return parent::get($columns);
  }

  /**
   * @return RelacionRolPermiso|null
   */
  public function first($columns = ["*"]): ?RelacionRolPermiso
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
