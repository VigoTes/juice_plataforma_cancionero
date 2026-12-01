<?php

namespace App\Builders;

use Illuminate\Database\Eloquent\Builder;
use App\Collections\FiltroUsuarioCollection;
use App\Models\FiltroUsuario;

/**
 * @method static FiltroUsuarioBuilder query()
 * @method static FiltroUsuarioBuilder where(string $column,string $operator, string $value)
 * @method static FiltroUsuarioBuilder where(string $column,string $value)
 * @method static FiltroUsuarioBuilder whereNotNull(string $column) 
 * @method static FiltroUsuarioBuilder whereNull(string $column) 
 * @method static FiltroUsuarioBuilder whereIn(string $column,array $array)
 * @method static FiltroUsuarioBuilder orderBy(string $column,array $sentido) 
 * @method static FiltroUsuarioBuilder select(array|string $columns)
 * @method static FiltroUsuarioBuilder distinct()
 * @method static FiltroUsuarioBuilder orWhere(string $column, string $operator = null, mixed $value = null)
 * @method static FiltroUsuarioBuilder whereBetween(string $column, array $values)
 * @method static FiltroUsuarioBuilder whereNotBetween(string $column, array $values)
 * @method static FiltroUsuarioBuilder whereNotIn(string $column, array $values)
 * @method static FiltroUsuarioBuilder whereDate(string $column, string $operator, string|\DateTimeInterface $value)
 * @method static FiltroUsuarioBuilder whereMonth(string $column, string $operator, int $value)
 * @method static FiltroUsuarioBuilder whereYear(string $column, string $operator, int $value)
 * @method static FiltroUsuarioBuilder whereColumn(string $first, string $operator, string $second)
 * @method static FiltroUsuarioBuilder orWhereColumn(string $first, string $operator, string $second)
 * @method static FiltroUsuarioBuilder groupBy(string ...$groups)
 * @method static FiltroUsuarioBuilder limit(int $value)
 * @method static int count()
 * @method static FiltroUsuarioCollection get(array|string $columns = ["*"])
 * @method static FiltroUsuario|null first()
 */
/** @phpstan-type FiltroUsuarioColumna "codFiltro"|"codUsuario"|"ruta_listado"|"filtros" */

class FiltroUsuarioBuilder extends Builder {

/**
   * @param FiltroUsuarioColumna $column
   */
  public function where($column, $operator = null, $value = null, $boolean = " and "): static
  {
    return parent::where($column, $operator, $value, $boolean);
  }

  /**
   * @param FiltroUsuarioColumna $column
   */
  public function whereNull($column, $boolean = " and ", $not = false): static
  {
    return parent::whereNull($column, $boolean, $not);
  }

  /**
   * @param FiltroUsuarioColumna $column
   */
  public function whereNotNull($column, $boolean = " and "): static
  {
    return parent::whereNotNull($column, $boolean);
  }

  /**
   * @param FiltroUsuarioColumna $column
   */
  public function whereIn($column, $values, $boolean = " and ", $not = false): static
  {
    return parent::whereIn($column, $values, $boolean, $not);
  }

  /**
   * @param FiltroUsuarioColumna $column
   */
  public function whereNotIn($column, $values, $boolean = " and "): static
  {
    return parent::whereNotIn($column, $values, $boolean);
  }

  /**
   * @param FiltroUsuarioColumna $column
   */
  public function orderBy($column, $direction = "asc"): static
  {
    return parent::orderBy($column, $direction);
  }

  /**
   * @param FiltroUsuarioColumna $column
   */
  public function whereBetween($column, iterable $values, $boolean = " and ", $not = false): static
  {
    return parent::whereBetween($column, $values, $boolean, $not);
  }

  /**
   * @param FiltroUsuarioColumna $column
   */
  public function groupBy(...$groups): static
  {
    return parent::groupBy(...$groups);
  }

  /**
   * @return FiltroUsuarioCollection
   */
  public function get($columns = ["*"]): FiltroUsuarioCollection
  {
    return parent::get($columns);
  }

  /**
   * @return FiltroUsuario|null
   */
  public function first($columns = ["*"]): ?FiltroUsuario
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
