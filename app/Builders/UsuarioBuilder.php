<?php

namespace App\Builders;

use Illuminate\Database\Eloquent\Builder;
use App\Collections\UsuarioCollection;
use App\Models\Usuario;

/**
 * @method static UsuarioBuilder query()
 * @method static UsuarioBuilder where(string $column,string $operator, string $value)
 * @method static UsuarioBuilder where(string $column,string $value)
 * @method static UsuarioBuilder whereNotNull(string $column) 
 * @method static UsuarioBuilder whereNull(string $column) 
 * @method static UsuarioBuilder whereIn(string $column,array $array)
 * @method static UsuarioBuilder orderBy(string $column,array $sentido) 
 * @method static UsuarioBuilder select(array|string $columns)
 * @method static UsuarioBuilder distinct()
 * @method static UsuarioBuilder orWhere(string $column, string $operator = null, mixed $value = null)
 * @method static UsuarioBuilder whereBetween(string $column, array $values)
 * @method static UsuarioBuilder whereNotBetween(string $column, array $values)
 * @method static UsuarioBuilder whereNotIn(string $column, array $values)
 * @method static UsuarioBuilder whereDate(string $column, string $operator, string|\DateTimeInterface $value)
 * @method static UsuarioBuilder whereMonth(string $column, string $operator, int $value)
 * @method static UsuarioBuilder whereYear(string $column, string $operator, int $value)
 * @method static UsuarioBuilder whereColumn(string $first, string $operator, string $second)
 * @method static UsuarioBuilder orWhereColumn(string $first, string $operator, string $second)
 * @method static UsuarioBuilder groupBy(string ...$groups)
 * @method static UsuarioBuilder limit(int $value)
 * @method static int count()
 * @method static UsuarioCollection get(array|string $columns = ["*"])
 * @method static Usuario|null first()
 */
/** @phpstan-type UsuarioColumna "codUsuario"|"password"|"nombres"|"apellidos"|"dni"|"activo"|"fechaHoraRegistro"|"fechaDeBaja"|"mostrarEnListas"|"isAdmin"|"tipo_menu_lateral"|"codArchivoFoto"|"menus_abiertos"|"email"|"saved_password"|"activar_modo_oscuro"|"menu_lateral_abierto"|"codRol"|"personal_token" */

class UsuarioBuilder extends Builder {

/**
   * @param UsuarioColumna $column
   */
  public function where($column, $operator = null, $value = null, $boolean = " and "): static
  {
    return parent::where($column, $operator, $value, $boolean);
  }

  /**
   * @param UsuarioColumna $column
   */
  public function whereNull($column, $boolean = " and ", $not = false): static
  {
    return parent::whereNull($column, $boolean, $not);
  }

  /**
   * @param UsuarioColumna $column
   */
  public function whereNotNull($column, $boolean = " and "): static
  {
    return parent::whereNotNull($column, $boolean);
  }

  /**
   * @param UsuarioColumna $column
   */
  public function whereIn($column, $values, $boolean = " and ", $not = false): static
  {
    return parent::whereIn($column, $values, $boolean, $not);
  }

  /**
   * @param UsuarioColumna $column
   */
  public function whereNotIn($column, $values, $boolean = " and "): static
  {
    return parent::whereNotIn($column, $values, $boolean);
  }

  /**
   * @param UsuarioColumna $column
   */
  public function orderBy($column, $direction = "asc"): static
  {
    return parent::orderBy($column, $direction);
  }

  /**
   * @param UsuarioColumna $column
   */
  public function whereBetween($column, iterable $values, $boolean = " and ", $not = false): static
  {
    return parent::whereBetween($column, $values, $boolean, $not);
  }

  /**
   * @param UsuarioColumna $column
   */
  public function groupBy(...$groups): static
  {
    return parent::groupBy(...$groups);
  }

  /**
   * @return UsuarioCollection
   */
  public function get($columns = ["*"]): UsuarioCollection
  {
    return parent::get($columns);
  }

  /**
   * @return Usuario|null
   */
  public function first($columns = ["*"]): ?Usuario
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
