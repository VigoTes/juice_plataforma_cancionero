<?php

namespace App\Builders;

use Illuminate\Database\Eloquent\Builder;
use App\Collections\RequestLogCollection;
use App\Models\RequestLog;

/**
 * @method static RequestLogBuilder query()
 * @method static RequestLogBuilder where(string $column,string $operator, string $value)
 * @method static RequestLogBuilder where(string $column,string $value)
 * @method static RequestLogBuilder whereNotNull(string $column) 
 * @method static RequestLogBuilder whereNull(string $column) 
 * @method static RequestLogBuilder whereIn(string $column,array $array)
 * @method static RequestLogBuilder orderBy(string $column,array $sentido) 
 * @method static RequestLogBuilder select(array|string $columns)
 * @method static RequestLogBuilder distinct()
 * @method static RequestLogBuilder orWhere(string $column, string $operator = null, mixed $value = null)
 * @method static RequestLogBuilder whereBetween(string $column, array $values)
 * @method static RequestLogBuilder whereNotBetween(string $column, array $values)
 * @method static RequestLogBuilder whereNotIn(string $column, array $values)
 * @method static RequestLogBuilder whereDate(string $column, string $operator, string|\DateTimeInterface $value)
 * @method static RequestLogBuilder whereMonth(string $column, string $operator, int $value)
 * @method static RequestLogBuilder whereYear(string $column, string $operator, int $value)
 * @method static RequestLogBuilder whereColumn(string $first, string $operator, string $second)
 * @method static RequestLogBuilder orWhereColumn(string $first, string $operator, string $second)
 * @method static RequestLogBuilder groupBy(string ...$groups)
 * @method static RequestLogBuilder limit(int $value)
 * @method static int count()
 * @method static RequestLogCollection get(array|string $columns = ["*"])
 * @method static RequestLog|null first()
 */
/** @phpstan-type RequestLogColumna "codRequest"|"ip"|"codUsuario"|"fechaHora"|"url"|"dispositivo"|"sistema_operativo"|"query" */

class RequestLogBuilder extends Builder {

/**
   * @param RequestLogColumna $column
   */
  public function where($column, $operator = null, $value = null, $boolean = " and "): static
  {
    return parent::where($column, $operator, $value, $boolean);
  }

  /**
   * @param RequestLogColumna $column
   */
  public function whereNull($column, $boolean = " and ", $not = false): static
  {
    return parent::whereNull($column, $boolean, $not);
  }

  /**
   * @param RequestLogColumna $column
   */
  public function whereNotNull($column, $boolean = " and "): static
  {
    return parent::whereNotNull($column, $boolean);
  }

  /**
   * @param RequestLogColumna $column
   */
  public function whereIn($column, $values, $boolean = " and ", $not = false): static
  {
    return parent::whereIn($column, $values, $boolean, $not);
  }

  /**
   * @param RequestLogColumna $column
   */
  public function whereNotIn($column, $values, $boolean = " and "): static
  {
    return parent::whereNotIn($column, $values, $boolean);
  }

  /**
   * @param RequestLogColumna $column
   */
  public function orderBy($column, $direction = "asc"): static
  {
    return parent::orderBy($column, $direction);
  }

  /**
   * @param RequestLogColumna $column
   */
  public function whereBetween($column, iterable $values, $boolean = " and ", $not = false): static
  {
    return parent::whereBetween($column, $values, $boolean, $not);
  }

  /**
   * @param RequestLogColumna $column
   */
  public function groupBy(...$groups): static
  {
    return parent::groupBy(...$groups);
  }

  /**
   * @return RequestLogCollection
   */
  public function get($columns = ["*"]): RequestLogCollection
  {
    return parent::get($columns);
  }

  /**
   * @return RequestLog|null
   */
  public function first($columns = ["*"]): ?RequestLog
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
