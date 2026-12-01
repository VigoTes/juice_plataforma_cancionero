<?php

namespace App\Builders;

use Illuminate\Database\Eloquent\Builder;
use App\Collections\EntradaCollection;
use App\Models\Entrada;

/**
 * @method static EntradaBuilder query()
 * @method static EntradaBuilder where(string $column,string $operator, string $value)
 * @method static EntradaBuilder where(string $column,string $value)
 * @method static EntradaBuilder whereNotNull(string $column) 
 * @method static EntradaBuilder whereNull(string $column) 
 * @method static EntradaBuilder whereIn(string $column,array $array)
 * @method static EntradaBuilder orderBy(string $column,array $sentido) 
 * @method static EntradaBuilder select(array|string $columns)
 * @method static EntradaBuilder distinct()
 * @method static EntradaBuilder orWhere(string $column, string $operator = null, mixed $value = null)
 * @method static EntradaBuilder whereBetween(string $column, array $values)
 * @method static EntradaBuilder whereNotBetween(string $column, array $values)
 * @method static EntradaBuilder whereNotIn(string $column, array $values)
 * @method static EntradaBuilder whereDate(string $column, string $operator, string|\DateTimeInterface $value)
 * @method static EntradaBuilder whereMonth(string $column, string $operator, int $value)
 * @method static EntradaBuilder whereYear(string $column, string $operator, int $value)
 * @method static EntradaBuilder whereColumn(string $first, string $operator, string $second)
 * @method static EntradaBuilder orWhereColumn(string $first, string $operator, string $second)
 * @method static EntradaBuilder groupBy(string ...$groups)
 * @method static EntradaBuilder limit(int $value)
 * @method static int count()
 * @method static EntradaCollection get(array|string $columns = ["*"])
 * @method static Entrada|null first()
 */
/** @phpstan-type EntradaColumna "codEntrada"|"titulo"|"anio"|"orden"|"fh_creacion"|"slug"|"tipo"|"activo"|"descripcion"|"datos_json"|"codArchivoFoto"|"codUsuarioCreador" */

class EntradaBuilder extends Builder {

/**
   * @param EntradaColumna $column
   */
  public function where($column, $operator = null, $value = null, $boolean = " and "): static
  {
    return parent::where($column, $operator, $value, $boolean);
  }

  /**
   * @param EntradaColumna $column
   */
  public function whereNull($column, $boolean = " and ", $not = false): static
  {
    return parent::whereNull($column, $boolean, $not);
  }

  /**
   * @param EntradaColumna $column
   */
  public function whereNotNull($column, $boolean = " and "): static
  {
    return parent::whereNotNull($column, $boolean);
  }

  /**
   * @param EntradaColumna $column
   */
  public function whereIn($column, $values, $boolean = " and ", $not = false): static
  {
    return parent::whereIn($column, $values, $boolean, $not);
  }

  /**
   * @param EntradaColumna $column
   */
  public function whereNotIn($column, $values, $boolean = " and "): static
  {
    return parent::whereNotIn($column, $values, $boolean);
  }

  /**
   * @param EntradaColumna $column
   */
  public function orderBy($column, $direction = "asc"): static
  {
    return parent::orderBy($column, $direction);
  }

  /**
   * @param EntradaColumna $column
   */
  public function whereBetween($column, iterable $values, $boolean = " and ", $not = false): static
  {
    return parent::whereBetween($column, $values, $boolean, $not);
  }

  /**
   * @param EntradaColumna $column
   */
  public function groupBy(...$groups): static
  {
    return parent::groupBy(...$groups);
  }

  /**
   * @return EntradaCollection
   */
  public function get($columns = ["*"]): EntradaCollection
  {
    return parent::get($columns);
  }

  /**
   * @return Entrada|null
   */
  public function first($columns = ["*"]): ?Entrada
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
