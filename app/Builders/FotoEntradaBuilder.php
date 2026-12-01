<?php

namespace App\Builders;

use Illuminate\Database\Eloquent\Builder;
use App\Collections\FotoEntradaCollection;
use App\Models\FotoEntrada;

/**
 * @method static FotoEntradaBuilder query()
 * @method static FotoEntradaBuilder where(string $column,string $operator, string $value)
 * @method static FotoEntradaBuilder where(string $column,string $value)
 * @method static FotoEntradaBuilder whereNotNull(string $column) 
 * @method static FotoEntradaBuilder whereNull(string $column) 
 * @method static FotoEntradaBuilder whereIn(string $column,array $array)
 * @method static FotoEntradaBuilder orderBy(string $column,array $sentido) 
 * @method static FotoEntradaBuilder select(array|string $columns)
 * @method static FotoEntradaBuilder distinct()
 * @method static FotoEntradaBuilder orWhere(string $column, string $operator = null, mixed $value = null)
 * @method static FotoEntradaBuilder whereBetween(string $column, array $values)
 * @method static FotoEntradaBuilder whereNotBetween(string $column, array $values)
 * @method static FotoEntradaBuilder whereNotIn(string $column, array $values)
 * @method static FotoEntradaBuilder whereDate(string $column, string $operator, string|\DateTimeInterface $value)
 * @method static FotoEntradaBuilder whereMonth(string $column, string $operator, int $value)
 * @method static FotoEntradaBuilder whereYear(string $column, string $operator, int $value)
 * @method static FotoEntradaBuilder whereColumn(string $first, string $operator, string $second)
 * @method static FotoEntradaBuilder orWhereColumn(string $first, string $operator, string $second)
 * @method static FotoEntradaBuilder groupBy(string ...$groups)
 * @method static FotoEntradaBuilder limit(int $value)
 * @method static int count()
 * @method static FotoEntradaCollection get(array|string $columns = ["*"])
 * @method static FotoEntrada|null first()
 */
/** @phpstan-type FotoEntradaColumna "codFoto"|"codEntrada"|"nombre"|"orden"|"activo"|"codArchivo" */

class FotoEntradaBuilder extends Builder {

/**
   * @param FotoEntradaColumna $column
   */
  public function where($column, $operator = null, $value = null, $boolean = " and "): static
  {
    return parent::where($column, $operator, $value, $boolean);
  }

  /**
   * @param FotoEntradaColumna $column
   */
  public function whereNull($column, $boolean = " and ", $not = false): static
  {
    return parent::whereNull($column, $boolean, $not);
  }

  /**
   * @param FotoEntradaColumna $column
   */
  public function whereNotNull($column, $boolean = " and "): static
  {
    return parent::whereNotNull($column, $boolean);
  }

  /**
   * @param FotoEntradaColumna $column
   */
  public function whereIn($column, $values, $boolean = " and ", $not = false): static
  {
    return parent::whereIn($column, $values, $boolean, $not);
  }

  /**
   * @param FotoEntradaColumna $column
   */
  public function whereNotIn($column, $values, $boolean = " and "): static
  {
    return parent::whereNotIn($column, $values, $boolean);
  }

  /**
   * @param FotoEntradaColumna $column
   */
  public function orderBy($column, $direction = "asc"): static
  {
    return parent::orderBy($column, $direction);
  }

  /**
   * @param FotoEntradaColumna $column
   */
  public function whereBetween($column, iterable $values, $boolean = " and ", $not = false): static
  {
    return parent::whereBetween($column, $values, $boolean, $not);
  }

  /**
   * @param FotoEntradaColumna $column
   */
  public function groupBy(...$groups): static
  {
    return parent::groupBy(...$groups);
  }

  /**
   * @return FotoEntradaCollection
   */
  public function get($columns = ["*"]): FotoEntradaCollection
  {
    return parent::get($columns);
  }

  /**
   * @return FotoEntrada|null
   */
  public function first($columns = ["*"]): ?FotoEntrada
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
