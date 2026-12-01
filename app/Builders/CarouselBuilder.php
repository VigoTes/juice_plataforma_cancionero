<?php

namespace App\Builders;

use Illuminate\Database\Eloquent\Builder;
use App\Collections\CarouselCollection;
use App\Models\Carousel;

/**
 * @method static CarouselBuilder query()
 * @method static CarouselBuilder where(string $column,string $operator, string $value)
 * @method static CarouselBuilder where(string $column,string $value)
 * @method static CarouselBuilder whereNotNull(string $column) 
 * @method static CarouselBuilder whereNull(string $column) 
 * @method static CarouselBuilder whereIn(string $column,array $array)
 * @method static CarouselBuilder orderBy(string $column,array $sentido) 
 * @method static CarouselBuilder select(array|string $columns)
 * @method static CarouselBuilder distinct()
 * @method static CarouselBuilder orWhere(string $column, string $operator = null, mixed $value = null)
 * @method static CarouselBuilder whereBetween(string $column, array $values)
 * @method static CarouselBuilder whereNotBetween(string $column, array $values)
 * @method static CarouselBuilder whereNotIn(string $column, array $values)
 * @method static CarouselBuilder whereDate(string $column, string $operator, string|\DateTimeInterface $value)
 * @method static CarouselBuilder whereMonth(string $column, string $operator, int $value)
 * @method static CarouselBuilder whereYear(string $column, string $operator, int $value)
 * @method static CarouselBuilder whereColumn(string $first, string $operator, string $second)
 * @method static CarouselBuilder orWhereColumn(string $first, string $operator, string $second)
 * @method static CarouselBuilder groupBy(string ...$groups)
 * @method static CarouselBuilder limit(int $value)
 * @method static int count()
 * @method static CarouselCollection get(array|string $columns = ["*"])
 * @method static Carousel|null first()
 */
/** @phpstan-type CarouselColumna "codCarousel"|"codigo_unico"|"nombre"|"activo" */

class CarouselBuilder extends Builder {

/**
   * @param CarouselColumna $column
   */
  public function where($column, $operator = null, $value = null, $boolean = " and "): static
  {
    return parent::where($column, $operator, $value, $boolean);
  }

  /**
   * @param CarouselColumna $column
   */
  public function whereNull($column, $boolean = " and ", $not = false): static
  {
    return parent::whereNull($column, $boolean, $not);
  }

  /**
   * @param CarouselColumna $column
   */
  public function whereNotNull($column, $boolean = " and "): static
  {
    return parent::whereNotNull($column, $boolean);
  }

  /**
   * @param CarouselColumna $column
   */
  public function whereIn($column, $values, $boolean = " and ", $not = false): static
  {
    return parent::whereIn($column, $values, $boolean, $not);
  }

  /**
   * @param CarouselColumna $column
   */
  public function whereNotIn($column, $values, $boolean = " and "): static
  {
    return parent::whereNotIn($column, $values, $boolean);
  }

  /**
   * @param CarouselColumna $column
   */
  public function orderBy($column, $direction = "asc"): static
  {
    return parent::orderBy($column, $direction);
  }

  /**
   * @param CarouselColumna $column
   */
  public function whereBetween($column, iterable $values, $boolean = " and ", $not = false): static
  {
    return parent::whereBetween($column, $values, $boolean, $not);
  }

  /**
   * @param CarouselColumna $column
   */
  public function groupBy(...$groups): static
  {
    return parent::groupBy(...$groups);
  }

  /**
   * @return CarouselCollection
   */
  public function get($columns = ["*"]): CarouselCollection
  {
    return parent::get($columns);
  }

  /**
   * @return Carousel|null
   */
  public function first($columns = ["*"]): ?Carousel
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
