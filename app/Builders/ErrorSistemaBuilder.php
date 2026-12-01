<?php

namespace App\Builders;

use Illuminate\Database\Eloquent\Builder;
use App\Collections\ErrorSistemaCollection;
use App\Models\ErrorSistema;

/**
 * @method static ErrorSistemaBuilder query()
 * @method static ErrorSistemaBuilder where(string $column,string $operator, string $value)
 * @method static ErrorSistemaBuilder where(string $column,string $value)
 * @method static ErrorSistemaBuilder whereNotNull(string $column) 
 * @method static ErrorSistemaBuilder whereNull(string $column) 
 * @method static ErrorSistemaBuilder whereIn(string $column,array $array)
 * @method static ErrorSistemaBuilder orderBy(string $column,array $sentido) 
 * @method static ErrorSistemaBuilder select(array|string $columns)
 * @method static ErrorSistemaBuilder distinct()
 * @method static ErrorSistemaBuilder orWhere(string $column, string $operator = null, mixed $value = null)
 * @method static ErrorSistemaBuilder whereBetween(string $column, array $values)
 * @method static ErrorSistemaBuilder whereNotBetween(string $column, array $values)
 * @method static ErrorSistemaBuilder whereNotIn(string $column, array $values)
 * @method static ErrorSistemaBuilder whereDate(string $column, string $operator, string|\DateTimeInterface $value)
 * @method static ErrorSistemaBuilder whereMonth(string $column, string $operator, int $value)
 * @method static ErrorSistemaBuilder whereYear(string $column, string $operator, int $value)
 * @method static ErrorSistemaBuilder whereColumn(string $first, string $operator, string $second)
 * @method static ErrorSistemaBuilder orWhereColumn(string $first, string $operator, string $second)
 * @method static ErrorSistemaBuilder groupBy(string ...$groups)
 * @method static ErrorSistemaBuilder limit(int $value)
 * @method static int count()
 * @method static ErrorSistemaCollection get(array|string $columns = ["*"])
 * @method static ErrorSistema|null first()
 */
/** @phpstan-type ErrorSistemaColumna "codError"|"codUsuario"|"controller"|"fechaHora"|"ip"|"descripcionError"|"estadoError"|"razon"|"solucion"|"formulario"|"fechaHoraSolucion" */

class ErrorSistemaBuilder extends Builder {

/**
   * @param ErrorSistemaColumna $column
   */
  public function where($column, $operator = null, $value = null, $boolean = " and "): static
  {
    return parent::where($column, $operator, $value, $boolean);
  }

  /**
   * @param ErrorSistemaColumna $column
   */
  public function whereNull($column, $boolean = " and ", $not = false): static
  {
    return parent::whereNull($column, $boolean, $not);
  }

  /**
   * @param ErrorSistemaColumna $column
   */
  public function whereNotNull($column, $boolean = " and "): static
  {
    return parent::whereNotNull($column, $boolean);
  }

  /**
   * @param ErrorSistemaColumna $column
   */
  public function whereIn($column, $values, $boolean = " and ", $not = false): static
  {
    return parent::whereIn($column, $values, $boolean, $not);
  }

  /**
   * @param ErrorSistemaColumna $column
   */
  public function whereNotIn($column, $values, $boolean = " and "): static
  {
    return parent::whereNotIn($column, $values, $boolean);
  }

  /**
   * @param ErrorSistemaColumna $column
   */
  public function orderBy($column, $direction = "asc"): static
  {
    return parent::orderBy($column, $direction);
  }

  /**
   * @param ErrorSistemaColumna $column
   */
  public function whereBetween($column, iterable $values, $boolean = " and ", $not = false): static
  {
    return parent::whereBetween($column, $values, $boolean, $not);
  }

  /**
   * @param ErrorSistemaColumna $column
   */
  public function groupBy(...$groups): static
  {
    return parent::groupBy(...$groups);
  }

  /**
   * @return ErrorSistemaCollection
   */
  public function get($columns = ["*"]): ErrorSistemaCollection
  {
    return parent::get($columns);
  }

  /**
   * @return ErrorSistema|null
   */
  public function first($columns = ["*"]): ?ErrorSistema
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
