<?php

namespace App\Builders;

use Illuminate\Database\Eloquent\Builder;
use App\Collections\MigracionCollection;
use App\Models\Migracion;

/**
 * @method static MigracionBuilder query()
 * @method static MigracionBuilder where(string $column,string $operator, string $value)
 * @method static MigracionBuilder where(string $column,string $value)
 * @method static MigracionBuilder whereNotNull(string $column) 
 * @method static MigracionBuilder whereNull(string $column) 
 * @method static MigracionBuilder whereIn(string $column,array $array)
 * @method static MigracionBuilder orderBy(string $column,array $sentido) 
 * @method static MigracionBuilder select(array|string $columns)
 * @method static MigracionBuilder distinct()
 * @method static MigracionBuilder orWhere(string $column, string $operator = null, mixed $value = null)
 * @method static MigracionBuilder whereBetween(string $column, array $values)
 * @method static MigracionBuilder whereNotBetween(string $column, array $values)
 * @method static MigracionBuilder whereNotIn(string $column, array $values)
 * @method static MigracionBuilder whereDate(string $column, string $operator, string|\DateTimeInterface $value)
 * @method static MigracionBuilder whereMonth(string $column, string $operator, int $value)
 * @method static MigracionBuilder whereYear(string $column, string $operator, int $value)
 * @method static MigracionBuilder whereColumn(string $first, string $operator, string $second)
 * @method static MigracionBuilder orWhereColumn(string $first, string $operator, string $second)
 * @method static MigracionBuilder groupBy(string ...$groups)
 * @method static MigracionBuilder limit(int $value)
 * @method static int count()
 * @method static MigracionCollection get(array|string $columns = ["*"])
 * @method static Migracion|null first()
 */
/** @phpstan-type MigracionColumna "version"|"migration_name"|"start_time"|"end_time"|"breakpoint" */

class MigracionBuilder extends Builder {

/**
   * @param MigracionColumna $column
   */
  public function where($column, $operator = null, $value = null, $boolean = " and "): static
  {
    return parent::where($column, $operator, $value, $boolean);
  }

  /**
   * @param MigracionColumna $column
   */
  public function whereNull($column, $boolean = " and ", $not = false): static
  {
    return parent::whereNull($column, $boolean, $not);
  }

  /**
   * @param MigracionColumna $column
   */
  public function whereNotNull($column, $boolean = " and "): static
  {
    return parent::whereNotNull($column, $boolean);
  }

  /**
   * @param MigracionColumna $column
   */
  public function whereIn($column, $values, $boolean = " and ", $not = false): static
  {
    return parent::whereIn($column, $values, $boolean, $not);
  }

  /**
   * @param MigracionColumna $column
   */
  public function whereNotIn($column, $values, $boolean = " and "): static
  {
    return parent::whereNotIn($column, $values, $boolean);
  }

  /**
   * @param MigracionColumna $column
   */
  public function orderBy($column, $direction = "asc"): static
  {
    return parent::orderBy($column, $direction);
  }

  /**
   * @param MigracionColumna $column
   */
  public function whereBetween($column, iterable $values, $boolean = " and ", $not = false): static
  {
    return parent::whereBetween($column, $values, $boolean, $not);
  }

  /**
   * @param MigracionColumna $column
   */
  public function groupBy(...$groups): static
  {
    return parent::groupBy(...$groups);
  }

  /**
   * @return MigracionCollection
   */
  public function get($columns = ["*"]): MigracionCollection
  {
    return parent::get($columns);
  }

  /**
   * @return Migracion|null
   */
  public function first($columns = ["*"]): ?Migracion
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
