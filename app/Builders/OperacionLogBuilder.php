<?php

namespace App\Builders;

use Illuminate\Database\Eloquent\Builder;
use App\Collections\OperacionLogCollection;
use App\Models\OperacionLog;

/**
 * @method static OperacionLogBuilder query()
 * @method static OperacionLogBuilder where(string $column,string $operator, string $value)
 * @method static OperacionLogBuilder where(string $column,string $value)
 * @method static OperacionLogBuilder whereNotNull(string $column) 
 * @method static OperacionLogBuilder whereNull(string $column) 
 * @method static OperacionLogBuilder whereIn(string $column,array $array)
 * @method static OperacionLogBuilder orderBy(string $column,array $sentido) 
 * @method static OperacionLogBuilder select(array|string $columns)
 * @method static OperacionLogBuilder distinct()
 * @method static OperacionLogBuilder orWhere(string $column, string $operator = null, mixed $value = null)
 * @method static OperacionLogBuilder whereBetween(string $column, array $values)
 * @method static OperacionLogBuilder whereNotBetween(string $column, array $values)
 * @method static OperacionLogBuilder whereNotIn(string $column, array $values)
 * @method static OperacionLogBuilder whereDate(string $column, string $operator, string|\DateTimeInterface $value)
 * @method static OperacionLogBuilder whereMonth(string $column, string $operator, int $value)
 * @method static OperacionLogBuilder whereYear(string $column, string $operator, int $value)
 * @method static OperacionLogBuilder whereColumn(string $first, string $operator, string $second)
 * @method static OperacionLogBuilder orWhereColumn(string $first, string $operator, string $second)
 * @method static OperacionLogBuilder groupBy(string ...$groups)
 * @method static OperacionLogBuilder limit(int $value)
 * @method static int count()
 * @method static OperacionLogCollection get(array|string $columns = ["*"])
 * @method static OperacionLog|null first()
 */
/** @phpstan-type OperacionLogColumna "codOperacion"|"codUsuario"|"fecha_hora"|"entity_id"|"tablename"|"codigo_operacion"|"codigo_rol"|"descripcion" */

class OperacionLogBuilder extends Builder {

/**
   * @param OperacionLogColumna $column
   */
  public function where($column, $operator = null, $value = null, $boolean = " and "): static
  {
    return parent::where($column, $operator, $value, $boolean);
  }

  /**
   * @param OperacionLogColumna $column
   */
  public function whereNull($column, $boolean = " and ", $not = false): static
  {
    return parent::whereNull($column, $boolean, $not);
  }

  /**
   * @param OperacionLogColumna $column
   */
  public function whereNotNull($column, $boolean = " and "): static
  {
    return parent::whereNotNull($column, $boolean);
  }

  /**
   * @param OperacionLogColumna $column
   */
  public function whereIn($column, $values, $boolean = " and ", $not = false): static
  {
    return parent::whereIn($column, $values, $boolean, $not);
  }

  /**
   * @param OperacionLogColumna $column
   */
  public function whereNotIn($column, $values, $boolean = " and "): static
  {
    return parent::whereNotIn($column, $values, $boolean);
  }

  /**
   * @param OperacionLogColumna $column
   */
  public function orderBy($column, $direction = "asc"): static
  {
    return parent::orderBy($column, $direction);
  }

  /**
   * @param OperacionLogColumna $column
   */
  public function whereBetween($column, iterable $values, $boolean = " and ", $not = false): static
  {
    return parent::whereBetween($column, $values, $boolean, $not);
  }

  /**
   * @param OperacionLogColumna $column
   */
  public function groupBy(...$groups): static
  {
    return parent::groupBy(...$groups);
  }

  /**
   * @return OperacionLogCollection
   */
  public function get($columns = ["*"]): OperacionLogCollection
  {
    return parent::get($columns);
  }

  /**
   * @return OperacionLog|null
   */
  public function first($columns = ["*"]): ?OperacionLog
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
