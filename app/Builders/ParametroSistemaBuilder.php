<?php

namespace App\Builders;

use Illuminate\Database\Eloquent\Builder;
use App\Collections\ParametroSistemaCollection;
use App\Models\ParametroSistema;

/**
 * @method static ParametroSistemaBuilder query()
 * @method static ParametroSistemaBuilder where(string $column,string $operator, string $value)
 * @method static ParametroSistemaBuilder where(string $column,string $value)
 * @method static ParametroSistemaBuilder whereNotNull(string $column) 
 * @method static ParametroSistemaBuilder whereNull(string $column) 
 * @method static ParametroSistemaBuilder whereIn(string $column,array $array)
 * @method static ParametroSistemaBuilder orderBy(string $column,array $sentido) 
 * @method static ParametroSistemaBuilder select(array|string $columns)
 * @method static ParametroSistemaBuilder distinct()
 * @method static ParametroSistemaBuilder orWhere(string $column, string $operator = null, mixed $value = null)
 * @method static ParametroSistemaBuilder whereBetween(string $column, array $values)
 * @method static ParametroSistemaBuilder whereNotBetween(string $column, array $values)
 * @method static ParametroSistemaBuilder whereNotIn(string $column, array $values)
 * @method static ParametroSistemaBuilder whereDate(string $column, string $operator, string|\DateTimeInterface $value)
 * @method static ParametroSistemaBuilder whereMonth(string $column, string $operator, int $value)
 * @method static ParametroSistemaBuilder whereYear(string $column, string $operator, int $value)
 * @method static ParametroSistemaBuilder whereColumn(string $first, string $operator, string $second)
 * @method static ParametroSistemaBuilder orWhereColumn(string $first, string $operator, string $second)
 * @method static ParametroSistemaBuilder groupBy(string ...$groups)
 * @method static ParametroSistemaBuilder limit(int $value)
 * @method static int count()
 * @method static ParametroSistemaCollection get(array|string $columns = ["*"])
 * @method static ParametroSistema|null first()
 */
/** @phpstan-type ParametroSistemaColumna "codigo"|"valor"|"fecha_hora_creacion"|"modulo" */

class ParametroSistemaBuilder extends Builder {

/**
   * @param ParametroSistemaColumna $column
   */
  public function where($column, $operator = null, $value = null, $boolean = " and "): static
  {
    return parent::where($column, $operator, $value, $boolean);
  }

  /**
   * @param ParametroSistemaColumna $column
   */
  public function whereNull($column, $boolean = " and ", $not = false): static
  {
    return parent::whereNull($column, $boolean, $not);
  }

  /**
   * @param ParametroSistemaColumna $column
   */
  public function whereNotNull($column, $boolean = " and "): static
  {
    return parent::whereNotNull($column, $boolean);
  }

  /**
   * @param ParametroSistemaColumna $column
   */
  public function whereIn($column, $values, $boolean = " and ", $not = false): static
  {
    return parent::whereIn($column, $values, $boolean, $not);
  }

  /**
   * @param ParametroSistemaColumna $column
   */
  public function whereNotIn($column, $values, $boolean = " and "): static
  {
    return parent::whereNotIn($column, $values, $boolean);
  }

  /**
   * @param ParametroSistemaColumna $column
   */
  public function orderBy($column, $direction = "asc"): static
  {
    return parent::orderBy($column, $direction);
  }

  /**
   * @param ParametroSistemaColumna $column
   */
  public function whereBetween($column, iterable $values, $boolean = " and ", $not = false): static
  {
    return parent::whereBetween($column, $values, $boolean, $not);
  }

  /**
   * @param ParametroSistemaColumna $column
   */
  public function groupBy(...$groups): static
  {
    return parent::groupBy(...$groups);
  }

  /**
   * @return ParametroSistemaCollection
   */
  public function get($columns = ["*"]): ParametroSistemaCollection
  {
    return parent::get($columns);
  }

  /**
   * @return ParametroSistema|null
   */
  public function first($columns = ["*"]): ?ParametroSistema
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
