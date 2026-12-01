<?php

namespace App\Builders;

use Illuminate\Database\Eloquent\Builder;
use App\Collections\JobCollection;
use App\Models\Job;

/**
 * @method static JobBuilder query()
 * @method static JobBuilder where(string $column,string $operator, string $value)
 * @method static JobBuilder where(string $column,string $value)
 * @method static JobBuilder whereNotNull(string $column) 
 * @method static JobBuilder whereNull(string $column) 
 * @method static JobBuilder whereIn(string $column,array $array)
 * @method static JobBuilder orderBy(string $column,array $sentido) 
 * @method static JobBuilder select(array|string $columns)
 * @method static JobBuilder distinct()
 * @method static JobBuilder orWhere(string $column, string $operator = null, mixed $value = null)
 * @method static JobBuilder whereBetween(string $column, array $values)
 * @method static JobBuilder whereNotBetween(string $column, array $values)
 * @method static JobBuilder whereNotIn(string $column, array $values)
 * @method static JobBuilder whereDate(string $column, string $operator, string|\DateTimeInterface $value)
 * @method static JobBuilder whereMonth(string $column, string $operator, int $value)
 * @method static JobBuilder whereYear(string $column, string $operator, int $value)
 * @method static JobBuilder whereColumn(string $first, string $operator, string $second)
 * @method static JobBuilder orWhereColumn(string $first, string $operator, string $second)
 * @method static JobBuilder groupBy(string ...$groups)
 * @method static JobBuilder limit(int $value)
 * @method static int count()
 * @method static JobCollection get(array|string $columns = ["*"])
 * @method static Job|null first()
 */
/** @phpstan-type JobColumna "codJob"|"nombre"|"descripcion"|"functionName"|"fechaHoraCreacion"|"fechaHoraEjecucion"|"ejecutado" */

class JobBuilder extends Builder {

/**
   * @param JobColumna $column
   */
  public function where($column, $operator = null, $value = null, $boolean = " and "): static
  {
    return parent::where($column, $operator, $value, $boolean);
  }

  /**
   * @param JobColumna $column
   */
  public function whereNull($column, $boolean = " and ", $not = false): static
  {
    return parent::whereNull($column, $boolean, $not);
  }

  /**
   * @param JobColumna $column
   */
  public function whereNotNull($column, $boolean = " and "): static
  {
    return parent::whereNotNull($column, $boolean);
  }

  /**
   * @param JobColumna $column
   */
  public function whereIn($column, $values, $boolean = " and ", $not = false): static
  {
    return parent::whereIn($column, $values, $boolean, $not);
  }

  /**
   * @param JobColumna $column
   */
  public function whereNotIn($column, $values, $boolean = " and "): static
  {
    return parent::whereNotIn($column, $values, $boolean);
  }

  /**
   * @param JobColumna $column
   */
  public function orderBy($column, $direction = "asc"): static
  {
    return parent::orderBy($column, $direction);
  }

  /**
   * @param JobColumna $column
   */
  public function whereBetween($column, iterable $values, $boolean = " and ", $not = false): static
  {
    return parent::whereBetween($column, $values, $boolean, $not);
  }

  /**
   * @param JobColumna $column
   */
  public function groupBy(...$groups): static
  {
    return parent::groupBy(...$groups);
  }

  /**
   * @return JobCollection
   */
  public function get($columns = ["*"]): JobCollection
  {
    return parent::get($columns);
  }

  /**
   * @return Job|null
   */
  public function first($columns = ["*"]): ?Job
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
