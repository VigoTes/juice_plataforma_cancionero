<?php

namespace App\Builders;

use Illuminate\Database\Eloquent\Builder;
use App\Collections\EnlaceCancionCollection;
use App\Models\EnlaceCancion;

/**
 * @method static EnlaceCancionBuilder query()
 * @method static EnlaceCancionBuilder where(string $column,string $operator, string $value)
 * @method static EnlaceCancionBuilder where(string $column,string $value)
 * @method static EnlaceCancionBuilder whereNotNull(string $column) 
 * @method static EnlaceCancionBuilder whereNull(string $column) 
 * @method static EnlaceCancionBuilder whereIn(string $column,array $array)
 * @method static EnlaceCancionBuilder orderBy(string $column,array $sentido) 
 * @method static EnlaceCancionBuilder select(array|string $columns)
 * @method static EnlaceCancionBuilder distinct()
 * @method static EnlaceCancionBuilder orWhere(string $column, string $operator = null, mixed $value = null)
 * @method static EnlaceCancionBuilder whereBetween(string $column, array $values)
 * @method static EnlaceCancionBuilder whereNotBetween(string $column, array $values)
 * @method static EnlaceCancionBuilder whereNotIn(string $column, array $values)
 * @method static EnlaceCancionBuilder whereDate(string $column, string $operator, string|\DateTimeInterface $value)
 * @method static EnlaceCancionBuilder whereMonth(string $column, string $operator, int $value)
 * @method static EnlaceCancionBuilder whereYear(string $column, string $operator, int $value)
 * @method static EnlaceCancionBuilder whereColumn(string $first, string $operator, string $second)
 * @method static EnlaceCancionBuilder orWhereColumn(string $first, string $operator, string $second)
 * @method static EnlaceCancionBuilder groupBy(string ...$groups)
 * @method static EnlaceCancionBuilder limit(int $value)
 * @method static int count()
 * @method static EnlaceCancionCollection get(array|string $columns = ["*"])
 * @method static EnlaceCancion|null first()
 */
/** @phpstan-type EnlaceCancionColumna "codEnlace"|"codCancion"|"plataforma"|"nombre"|"texto_accion"|"url"|"orden" */

class EnlaceCancionBuilder extends Builder {

/**
   * @param EnlaceCancionColumna $column
   */
  public function where($column, $operator = null, $value = null, $boolean = " and "): static
  {
    return parent::where($column, $operator, $value, $boolean);
  }

  /**
   * @param EnlaceCancionColumna $column
   */
  public function whereNull($column, $boolean = " and ", $not = false): static
  {
    return parent::whereNull($column, $boolean, $not);
  }

  /**
   * @param EnlaceCancionColumna $column
   */
  public function whereNotNull($column, $boolean = " and "): static
  {
    return parent::whereNotNull($column, $boolean);
  }

  /**
   * @param EnlaceCancionColumna $column
   */
  public function whereIn($column, $values, $boolean = " and ", $not = false): static
  {
    return parent::whereIn($column, $values, $boolean, $not);
  }

  /**
   * @param EnlaceCancionColumna $column
   */
  public function whereNotIn($column, $values, $boolean = " and "): static
  {
    return parent::whereNotIn($column, $values, $boolean);
  }

  /**
   * @param EnlaceCancionColumna $column
   */
  public function orderBy($column, $direction = "asc"): static
  {
    return parent::orderBy($column, $direction);
  }

  /**
   * @param EnlaceCancionColumna $column
   */
  public function whereBetween($column, iterable $values, $boolean = " and ", $not = false): static
  {
    return parent::whereBetween($column, $values, $boolean, $not);
  }

  /**
   * @param EnlaceCancionColumna $column
   */
  public function groupBy(...$groups): static
  {
    return parent::groupBy(...$groups);
  }

  /**
   * @return EnlaceCancionCollection
   */
  public function get($columns = ["*"]): EnlaceCancionCollection
  {
    return parent::get($columns);
  }

  /**
   * @return EnlaceCancion|null
   */
  public function first($columns = ["*"]): ?EnlaceCancion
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
