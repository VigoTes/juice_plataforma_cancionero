<?php

namespace App\Builders;

use Illuminate\Database\Eloquent\Builder;
use App\Collections\ArchivoGeneralCollection;
use App\Models\ArchivoGeneral;

/**
 * @method static ArchivoGeneralBuilder query()
 * @method static ArchivoGeneralBuilder where(string $column,string $operator, string $value)
 * @method static ArchivoGeneralBuilder where(string $column,string $value)
 * @method static ArchivoGeneralBuilder whereNotNull(string $column) 
 * @method static ArchivoGeneralBuilder whereNull(string $column) 
 * @method static ArchivoGeneralBuilder whereIn(string $column,array $array)
 * @method static ArchivoGeneralBuilder orderBy(string $column,array $sentido) 
 * @method static ArchivoGeneralBuilder select(array|string $columns)
 * @method static ArchivoGeneralBuilder distinct()
 * @method static ArchivoGeneralBuilder orWhere(string $column, string $operator = null, mixed $value = null)
 * @method static ArchivoGeneralBuilder whereBetween(string $column, array $values)
 * @method static ArchivoGeneralBuilder whereNotBetween(string $column, array $values)
 * @method static ArchivoGeneralBuilder whereNotIn(string $column, array $values)
 * @method static ArchivoGeneralBuilder whereDate(string $column, string $operator, string|\DateTimeInterface $value)
 * @method static ArchivoGeneralBuilder whereMonth(string $column, string $operator, int $value)
 * @method static ArchivoGeneralBuilder whereYear(string $column, string $operator, int $value)
 * @method static ArchivoGeneralBuilder whereColumn(string $first, string $operator, string $second)
 * @method static ArchivoGeneralBuilder orWhereColumn(string $first, string $operator, string $second)
 * @method static ArchivoGeneralBuilder groupBy(string ...$groups)
 * @method static ArchivoGeneralBuilder limit(int $value)
 * @method static int count()
 * @method static ArchivoGeneralCollection get(array|string $columns = ["*"])
 * @method static ArchivoGeneral|null first()
 */
/** @phpstan-type ArchivoGeneralColumna "codArchivo"|"nombreAparente"|"nombreGuardado"|"tabla"|"secret_code"|"size_bytes"|"fecha_hora_creacion"|"codUsuarioCreador"|"columna" */

class ArchivoGeneralBuilder extends Builder {

/**
   * @param ArchivoGeneralColumna $column
   */
  public function where($column, $operator = null, $value = null, $boolean = " and "): static
  {
    return parent::where($column, $operator, $value, $boolean);
  }

  /**
   * @param ArchivoGeneralColumna $column
   */
  public function whereNull($column, $boolean = " and ", $not = false): static
  {
    return parent::whereNull($column, $boolean, $not);
  }

  /**
   * @param ArchivoGeneralColumna $column
   */
  public function whereNotNull($column, $boolean = " and "): static
  {
    return parent::whereNotNull($column, $boolean);
  }

  /**
   * @param ArchivoGeneralColumna $column
   */
  public function whereIn($column, $values, $boolean = " and ", $not = false): static
  {
    return parent::whereIn($column, $values, $boolean, $not);
  }

  /**
   * @param ArchivoGeneralColumna $column
   */
  public function whereNotIn($column, $values, $boolean = " and "): static
  {
    return parent::whereNotIn($column, $values, $boolean);
  }

  /**
   * @param ArchivoGeneralColumna $column
   */
  public function orderBy($column, $direction = "asc"): static
  {
    return parent::orderBy($column, $direction);
  }

  /**
   * @param ArchivoGeneralColumna $column
   */
  public function whereBetween($column, iterable $values, $boolean = " and ", $not = false): static
  {
    return parent::whereBetween($column, $values, $boolean, $not);
  }

  /**
   * @param ArchivoGeneralColumna $column
   */
  public function groupBy(...$groups): static
  {
    return parent::groupBy(...$groups);
  }

  /**
   * @return ArchivoGeneralCollection
   */
  public function get($columns = ["*"]): ArchivoGeneralCollection
  {
    return parent::get($columns);
  }

  /**
   * @return ArchivoGeneral|null
   */
  public function first($columns = ["*"]): ?ArchivoGeneral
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
