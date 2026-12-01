<?php

namespace App\Builders;

use Illuminate\Database\Eloquent\Builder;
use App\Collections\RolCollection;
use App\Models\Rol;

/**
 * @method static RolBuilder query()
 * @method static RolBuilder where(string $column,string $operator, string $value)
 * @method static RolBuilder where(string $column,string $value)
 * @method static RolBuilder whereNotNull(string $column) 
 * @method static RolBuilder whereNull(string $column) 
 * @method static RolBuilder whereIn(string $column,array $array)
 * @method static RolBuilder orderBy(string $column,array $sentido) 
 * @method static RolBuilder select(array|string $columns)
 * @method static RolBuilder distinct()
 * @method static RolBuilder orWhere(string $column, string $operator = null, mixed $value = null)
 * @method static RolBuilder whereBetween(string $column, array $values)
 * @method static RolBuilder whereNotBetween(string $column, array $values)
 * @method static RolBuilder whereNotIn(string $column, array $values)
 * @method static RolBuilder whereDate(string $column, string $operator, string|\DateTimeInterface $value)
 * @method static RolBuilder whereMonth(string $column, string $operator, int $value)
 * @method static RolBuilder whereYear(string $column, string $operator, int $value)
 * @method static RolBuilder whereColumn(string $first, string $operator, string $second)
 * @method static RolBuilder orWhereColumn(string $first, string $operator, string $second)
 * @method static RolBuilder groupBy(string ...$groups)
 * @method static RolBuilder limit(int $value)
 * @method static int count()
 * @method static RolCollection get(array|string $columns = ["*"])
 * @method static Rol|null first()
 */
/** @phpstan-type RolColumna "codRol"|"nombre"|"fh_creacion"|"codUsuarioCreador" */

class RolBuilder extends Builder {

/**
   * @param RolColumna $column
   */
  public function where($column, $operator = null, $value = null, $boolean = " and "): static
  {
    return parent::where($column, $operator, $value, $boolean);
  }

  /**
   * @param RolColumna $column
   */
  public function whereNull($column, $boolean = " and ", $not = false): static
  {
    return parent::whereNull($column, $boolean, $not);
  }

  /**
   * @param RolColumna $column
   */
  public function whereNotNull($column, $boolean = " and "): static
  {
    return parent::whereNotNull($column, $boolean);
  }

  /**
   * @param RolColumna $column
   */
  public function whereIn($column, $values, $boolean = " and ", $not = false): static
  {
    return parent::whereIn($column, $values, $boolean, $not);
  }

  /**
   * @param RolColumna $column
   */
  public function whereNotIn($column, $values, $boolean = " and "): static
  {
    return parent::whereNotIn($column, $values, $boolean);
  }

  /**
   * @param RolColumna $column
   */
  public function orderBy($column, $direction = "asc"): static
  {
    return parent::orderBy($column, $direction);
  }

  /**
   * @param RolColumna $column
   */
  public function whereBetween($column, iterable $values, $boolean = " and ", $not = false): static
  {
    return parent::whereBetween($column, $values, $boolean, $not);
  }

  /**
   * @param RolColumna $column
   */
  public function groupBy(...$groups): static
  {
    return parent::groupBy(...$groups);
  }

  /**
   * @return RolCollection
   */
  public function get($columns = ["*"]): RolCollection
  {
    return parent::get($columns);
  }

  /**
   * @return Rol|null
   */
  public function first($columns = ["*"]): ?Rol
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
