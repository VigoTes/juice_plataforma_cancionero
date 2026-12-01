<?php

namespace App\Builders;

use Illuminate\Database\Eloquent\Builder;
use App\Collections\NotificacionCollection;
use App\Models\Notificacion;

/**
 * @method static NotificacionBuilder query()
 * @method static NotificacionBuilder where(string $column,string $operator, string $value)
 * @method static NotificacionBuilder where(string $column,string $value)
 * @method static NotificacionBuilder whereNotNull(string $column) 
 * @method static NotificacionBuilder whereNull(string $column) 
 * @method static NotificacionBuilder whereIn(string $column,array $array)
 * @method static NotificacionBuilder orderBy(string $column,array $sentido) 
 * @method static NotificacionBuilder select(array|string $columns)
 * @method static NotificacionBuilder distinct()
 * @method static NotificacionBuilder orWhere(string $column, string $operator = null, mixed $value = null)
 * @method static NotificacionBuilder whereBetween(string $column, array $values)
 * @method static NotificacionBuilder whereNotBetween(string $column, array $values)
 * @method static NotificacionBuilder whereNotIn(string $column, array $values)
 * @method static NotificacionBuilder whereDate(string $column, string $operator, string|\DateTimeInterface $value)
 * @method static NotificacionBuilder whereMonth(string $column, string $operator, int $value)
 * @method static NotificacionBuilder whereYear(string $column, string $operator, int $value)
 * @method static NotificacionBuilder whereColumn(string $first, string $operator, string $second)
 * @method static NotificacionBuilder orWhereColumn(string $first, string $operator, string $second)
 * @method static NotificacionBuilder groupBy(string ...$groups)
 * @method static NotificacionBuilder limit(int $value)
 * @method static int count()
 * @method static NotificacionCollection get(array|string $columns = ["*"])
 * @method static Notificacion|null first()
 */
/** @phpstan-type NotificacionColumna "codNotificacion"|"descripcion"|"visto"|"link"|"tipo"|"codUsuario"|"fechaHoraCreacion"|"fechaHoraVisto" */

class NotificacionBuilder extends Builder {

/**
   * @param NotificacionColumna $column
   */
  public function where($column, $operator = null, $value = null, $boolean = " and "): static
  {
    return parent::where($column, $operator, $value, $boolean);
  }

  /**
   * @param NotificacionColumna $column
   */
  public function whereNull($column, $boolean = " and ", $not = false): static
  {
    return parent::whereNull($column, $boolean, $not);
  }

  /**
   * @param NotificacionColumna $column
   */
  public function whereNotNull($column, $boolean = " and "): static
  {
    return parent::whereNotNull($column, $boolean);
  }

  /**
   * @param NotificacionColumna $column
   */
  public function whereIn($column, $values, $boolean = " and ", $not = false): static
  {
    return parent::whereIn($column, $values, $boolean, $not);
  }

  /**
   * @param NotificacionColumna $column
   */
  public function whereNotIn($column, $values, $boolean = " and "): static
  {
    return parent::whereNotIn($column, $values, $boolean);
  }

  /**
   * @param NotificacionColumna $column
   */
  public function orderBy($column, $direction = "asc"): static
  {
    return parent::orderBy($column, $direction);
  }

  /**
   * @param NotificacionColumna $column
   */
  public function whereBetween($column, iterable $values, $boolean = " and ", $not = false): static
  {
    return parent::whereBetween($column, $values, $boolean, $not);
  }

  /**
   * @param NotificacionColumna $column
   */
  public function groupBy(...$groups): static
  {
    return parent::groupBy(...$groups);
  }

  /**
   * @return NotificacionCollection
   */
  public function get($columns = ["*"]): NotificacionCollection
  {
    return parent::get($columns);
  }

  /**
   * @return Notificacion|null
   */
  public function first($columns = ["*"]): ?Notificacion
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
