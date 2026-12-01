<?php

namespace App\Builders;

use Illuminate\Database\Eloquent\Builder;
use App\Collections\FotoCarouselCollection;
use App\Models\FotoCarousel;

/**
 * @method static FotoCarouselBuilder query()
 * @method static FotoCarouselBuilder where(string $column,string $operator, string $value)
 * @method static FotoCarouselBuilder where(string $column,string $value)
 * @method static FotoCarouselBuilder whereNotNull(string $column) 
 * @method static FotoCarouselBuilder whereNull(string $column) 
 * @method static FotoCarouselBuilder whereIn(string $column,array $array)
 * @method static FotoCarouselBuilder orderBy(string $column,array $sentido) 
 * @method static FotoCarouselBuilder select(array|string $columns)
 * @method static FotoCarouselBuilder distinct()
 * @method static FotoCarouselBuilder orWhere(string $column, string $operator = null, mixed $value = null)
 * @method static FotoCarouselBuilder whereBetween(string $column, array $values)
 * @method static FotoCarouselBuilder whereNotBetween(string $column, array $values)
 * @method static FotoCarouselBuilder whereNotIn(string $column, array $values)
 * @method static FotoCarouselBuilder whereDate(string $column, string $operator, string|\DateTimeInterface $value)
 * @method static FotoCarouselBuilder whereMonth(string $column, string $operator, int $value)
 * @method static FotoCarouselBuilder whereYear(string $column, string $operator, int $value)
 * @method static FotoCarouselBuilder whereColumn(string $first, string $operator, string $second)
 * @method static FotoCarouselBuilder orWhereColumn(string $first, string $operator, string $second)
 * @method static FotoCarouselBuilder groupBy(string ...$groups)
 * @method static FotoCarouselBuilder limit(int $value)
 * @method static int count()
 * @method static FotoCarouselCollection get(array|string $columns = ["*"])
 * @method static FotoCarousel|null first()
 */
/** @phpstan-type FotoCarouselColumna "codFoto"|"codCarousel"|"orden"|"nombre"|"url"|"activo"|"codArchivoDesktop" */

class FotoCarouselBuilder extends Builder {

/**
   * @param FotoCarouselColumna $column
   */
  public function where($column, $operator = null, $value = null, $boolean = " and "): static
  {
    return parent::where($column, $operator, $value, $boolean);
  }

  /**
   * @param FotoCarouselColumna $column
   */
  public function whereNull($column, $boolean = " and ", $not = false): static
  {
    return parent::whereNull($column, $boolean, $not);
  }

  /**
   * @param FotoCarouselColumna $column
   */
  public function whereNotNull($column, $boolean = " and "): static
  {
    return parent::whereNotNull($column, $boolean);
  }

  /**
   * @param FotoCarouselColumna $column
   */
  public function whereIn($column, $values, $boolean = " and ", $not = false): static
  {
    return parent::whereIn($column, $values, $boolean, $not);
  }

  /**
   * @param FotoCarouselColumna $column
   */
  public function whereNotIn($column, $values, $boolean = " and "): static
  {
    return parent::whereNotIn($column, $values, $boolean);
  }

  /**
   * @param FotoCarouselColumna $column
   */
  public function orderBy($column, $direction = "asc"): static
  {
    return parent::orderBy($column, $direction);
  }

  /**
   * @param FotoCarouselColumna $column
   */
  public function whereBetween($column, iterable $values, $boolean = " and ", $not = false): static
  {
    return parent::whereBetween($column, $values, $boolean, $not);
  }

  /**
   * @param FotoCarouselColumna $column
   */
  public function groupBy(...$groups): static
  {
    return parent::groupBy(...$groups);
  }

  /**
   * @return FotoCarouselCollection
   */
  public function get($columns = ["*"]): FotoCarouselCollection
  {
    return parent::get($columns);
  }

  /**
   * @return FotoCarousel|null
   */
  public function first($columns = ["*"]): ?FotoCarousel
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
