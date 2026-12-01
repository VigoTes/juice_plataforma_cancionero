<?php

namespace App\Builders;

use Illuminate\Database\Eloquent\Builder;
use App\Collections\LogeoHistorialCollection;
use App\Models\LogeoHistorial;

/**
 * @method static LogeoHistorialBuilder query()
 * @method static LogeoHistorialBuilder where(string $column,string $operator, string $value)
 * @method static LogeoHistorialBuilder where(string $column,string $value)
 * @method static LogeoHistorialBuilder whereNotNull(string $column) 
 * @method static LogeoHistorialBuilder whereNull(string $column) 
 * @method static LogeoHistorialBuilder whereIn(string $column,array $array)
 * @method static LogeoHistorialBuilder orderBy(string $column,array $sentido) 
 * @method static LogeoHistorialBuilder select(array|string $columns)
 * @method static LogeoHistorialBuilder distinct()
 * @method static LogeoHistorialBuilder orWhere(string $column, string $operator = null, mixed $value = null)
 * @method static LogeoHistorialBuilder whereBetween(string $column, array $values)
 * @method static LogeoHistorialBuilder whereNotBetween(string $column, array $values)
 * @method static LogeoHistorialBuilder whereNotIn(string $column, array $values)
 * @method static LogeoHistorialBuilder whereDate(string $column, string $operator, string|\DateTimeInterface $value)
 * @method static LogeoHistorialBuilder whereMonth(string $column, string $operator, int $value)
 * @method static LogeoHistorialBuilder whereYear(string $column, string $operator, int $value)
 * @method static LogeoHistorialBuilder whereColumn(string $first, string $operator, string $second)
 * @method static LogeoHistorialBuilder orWhereColumn(string $first, string $operator, string $second)
 * @method static LogeoHistorialBuilder groupBy(string ...$groups)
 * @method static LogeoHistorialBuilder limit(int $value)
 * @method static int count()
 * @method static LogeoHistorialCollection get(array|string $columns = ["*"])
 * @method static LogeoHistorial|null first()
 */
/** @phpstan-type LogeoHistorialColumna "codLogeoHistorial"|"codUsuario"|"fechaHoraLogeo"|"ipLogeo" */

class LogeoHistorialBuilder extends Builder {

/**
   * @param LogeoHistorialColumna $column
   */
  public function where($column, $operator = null, $value = null, $boolean = " and "): static
  {
    return parent::where($column, $operator, $value, $boolean);
  }

  /**
   * @param LogeoHistorialColumna $column
   */
  public function whereNull($column, $boolean = " and ", $not = false): static
  {
    return parent::whereNull($column, $boolean, $not);
  }

  /**
   * @param LogeoHistorialColumna $column
   */
  public function whereNotNull($column, $boolean = " and "): static
  {
    return parent::whereNotNull($column, $boolean);
  }

  /**
   * @param LogeoHistorialColumna $column
   */
  public function whereIn($column, $values, $boolean = " and ", $not = false): static
  {
    return parent::whereIn($column, $values, $boolean, $not);
  }

  /**
   * @param LogeoHistorialColumna $column
   */
  public function whereNotIn($column, $values, $boolean = " and "): static
  {
    return parent::whereNotIn($column, $values, $boolean);
  }

  /**
   * @param LogeoHistorialColumna $column
   */
  public function orderBy($column, $direction = "asc"): static
  {
    return parent::orderBy($column, $direction);
  }

  /**
   * @param LogeoHistorialColumna $column
   */
  public function whereBetween($column, iterable $values, $boolean = " and ", $not = false): static
  {
    return parent::whereBetween($column, $values, $boolean, $not);
  }

  /**
   * @param LogeoHistorialColumna $column
   */
  public function groupBy(...$groups): static
  {
    return parent::groupBy(...$groups);
  }

  /**
   * @return LogeoHistorialCollection
   */
  public function get($columns = ["*"]): LogeoHistorialCollection
  {
    return parent::get($columns);
  }

  /**
   * @return LogeoHistorial|null
   */
  public function first($columns = ["*"]): ?LogeoHistorial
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
