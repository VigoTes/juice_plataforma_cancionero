<?php

namespace App\Builders;

use Illuminate\Database\Eloquent\Builder;
use App\Collections\MaracModelCollection;
use App\Models\MaracModel;

/**
 * @method static MaracModelBuilder query()
 * @method static MaracModelBuilder where(string $column,string $operator, string $value)
 * @method static MaracModelBuilder where(string $column,string $value)
 * @method static MaracModelBuilder whereNotNull(string $column) 
 * @method static MaracModelBuilder whereNull(string $column) 
 * @method static MaracModelBuilder whereIn(string $column,array $array)
 * @method static MaracModelBuilder orderBy(string $column,array $sentido) 
 * @method static MaracModelBuilder select(array|string $columns)
 * @method static MaracModelBuilder distinct()
 * @method static MaracModelBuilder orWhere(string $column, string $operator = null, mixed $value = null)
 * @method static MaracModelBuilder whereBetween(string $column, array $values)
 * @method static MaracModelBuilder whereNotBetween(string $column, array $values)
 * @method static MaracModelBuilder whereNotIn(string $column, array $values)
 * @method static MaracModelBuilder whereDate(string $column, string $operator, string|\DateTimeInterface $value)
 * @method static MaracModelBuilder whereMonth(string $column, string $operator, int $value)
 * @method static MaracModelBuilder whereYear(string $column, string $operator, int $value)
 * @method static MaracModelBuilder whereColumn(string $first, string $operator, string $second)
 * @method static MaracModelBuilder orWhereColumn(string $first, string $operator, string $second)
 * @method static MaracModelBuilder groupBy(string ...$groups)
 * @method static MaracModelBuilder limit(int $value)
 * @method static int count()
 * @method static MaracModelCollection get(array|string $columns = ["*"])
 * @method static MaracModel|null first()
 */
/** @phpstan-type MaracModelColumna  */

class MaracModelBuilder extends Builder {

/**
   * @param MaracModelColumna $column
   */
  public function where($column, $operator = null, $value = null, $boolean = " and "): static
  {
    return parent::where($column, $operator, $value, $boolean);
  }

  /**
   * @param MaracModelColumna $column
   */
  public function whereNull($column, $boolean = " and ", $not = false): static
  {
    return parent::whereNull($column, $boolean, $not);
  }

  /**
   * @param MaracModelColumna $column
   */
  public function whereNotNull($column, $boolean = " and "): static
  {
    return parent::whereNotNull($column, $boolean);
  }

  /**
   * @param MaracModelColumna $column
   */
  public function whereIn($column, $values, $boolean = " and ", $not = false): static
  {
    return parent::whereIn($column, $values, $boolean, $not);
  }

  /**
   * @param MaracModelColumna $column
   */
  public function whereNotIn($column, $values, $boolean = " and "): static
  {
    return parent::whereNotIn($column, $values, $boolean);
  }

  /**
   * @param MaracModelColumna $column
   */
  public function orderBy($column, $direction = "asc"): static
  {
    return parent::orderBy($column, $direction);
  }

  /**
   * @param MaracModelColumna $column
   */
  public function whereBetween($column, iterable $values, $boolean = " and ", $not = false): static
  {
    return parent::whereBetween($column, $values, $boolean, $not);
  }

  /**
   * @param MaracModelColumna $column
   */
  public function groupBy(...$groups): static
  {
    return parent::groupBy(...$groups);
  }

  /**
   * @return MaracModelCollection
   */
  public function get($columns = ["*"]): MaracModelCollection
  {
    return parent::get($columns);
  }

  /**
   * @return MaracModel|null
   */
  public function first($columns = ["*"]): ?MaracModel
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
