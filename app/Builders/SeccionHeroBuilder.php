<?php

namespace App\Builders;

use Illuminate\Database\Eloquent\Builder;
use App\Collections\SeccionHeroCollection;
use App\Models\SeccionHero;

/**
 * @method static SeccionHeroBuilder query()
 * @method static SeccionHeroBuilder where(string $column,string $operator, string $value)
 * @method static SeccionHeroBuilder where(string $column,string $value)
 * @method static SeccionHeroBuilder whereNotNull(string $column) 
 * @method static SeccionHeroBuilder whereNull(string $column) 
 * @method static SeccionHeroBuilder whereIn(string $column,array $array)
 * @method static SeccionHeroBuilder orderBy(string $column,array $sentido) 
 * @method static SeccionHeroBuilder select(array|string $columns)
 * @method static SeccionHeroBuilder distinct()
 * @method static SeccionHeroBuilder orWhere(string $column, string $operator = null, mixed $value = null)
 * @method static SeccionHeroBuilder whereBetween(string $column, array $values)
 * @method static SeccionHeroBuilder whereNotBetween(string $column, array $values)
 * @method static SeccionHeroBuilder whereNotIn(string $column, array $values)
 * @method static SeccionHeroBuilder whereDate(string $column, string $operator, string|\DateTimeInterface $value)
 * @method static SeccionHeroBuilder whereMonth(string $column, string $operator, int $value)
 * @method static SeccionHeroBuilder whereYear(string $column, string $operator, int $value)
 * @method static SeccionHeroBuilder whereColumn(string $first, string $operator, string $second)
 * @method static SeccionHeroBuilder orWhereColumn(string $first, string $operator, string $second)
 * @method static SeccionHeroBuilder groupBy(string ...$groups)
 * @method static SeccionHeroBuilder limit(int $value)
 * @method static int count()
 * @method static SeccionHeroCollection get(array|string $columns = ["*"])
 * @method static SeccionHero|null first()
 */
/** @phpstan-type SeccionHeroColumna "codSeccionHero"|"codigo_unico"|"nombre"|"descripcion"|"datos_json"|"codArchivoDesktop"|"codArchivoMobile"|"activo" */

class SeccionHeroBuilder extends Builder {

/**
   * @param SeccionHeroColumna $column
   */
  public function where($column, $operator = null, $value = null, $boolean = " and "): static
  {
    return parent::where($column, $operator, $value, $boolean);
  }

  /**
   * @param SeccionHeroColumna $column
   */
  public function whereNull($column, $boolean = " and ", $not = false): static
  {
    return parent::whereNull($column, $boolean, $not);
  }

  /**
   * @param SeccionHeroColumna $column
   */
  public function whereNotNull($column, $boolean = " and "): static
  {
    return parent::whereNotNull($column, $boolean);
  }

  /**
   * @param SeccionHeroColumna $column
   */
  public function whereIn($column, $values, $boolean = " and ", $not = false): static
  {
    return parent::whereIn($column, $values, $boolean, $not);
  }

  /**
   * @param SeccionHeroColumna $column
   */
  public function whereNotIn($column, $values, $boolean = " and "): static
  {
    return parent::whereNotIn($column, $values, $boolean);
  }

  /**
   * @param SeccionHeroColumna $column
   */
  public function orderBy($column, $direction = "asc"): static
  {
    return parent::orderBy($column, $direction);
  }

  /**
   * @param SeccionHeroColumna $column
   */
  public function whereBetween($column, iterable $values, $boolean = " and ", $not = false): static
  {
    return parent::whereBetween($column, $values, $boolean, $not);
  }

  /**
   * @param SeccionHeroColumna $column
   */
  public function groupBy(...$groups): static
  {
    return parent::groupBy(...$groups);
  }

  /**
   * @return SeccionHeroCollection
   */
  public function get($columns = ["*"]): SeccionHeroCollection
  {
    return parent::get($columns);
  }

  /**
   * @return SeccionHero|null
   */
  public function first($columns = ["*"]): ?SeccionHero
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
