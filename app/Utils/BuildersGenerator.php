<?php

namespace App\Utils;

use App\Models\MaracModel;
use App\Models\ParametroSistema;
use Illuminate\Database\Eloquent\Model;

class BuildersGenerator
{




  public static function GenerarBuilders()
  {
    $cant = 0;

    $proyect_folder_path = env('PROYECT_FOLDER');
    $ruta_models = $proyect_folder_path . "/app/Models";
    $ruta_builders = $proyect_folder_path . "/app/Builders";
    $archivos = MaracUtils::LeerCarpeta($ruta_models);

    $modelos_validos = [];
    $abstractas = [];


    foreach ($archivos as $filename) {

      //verificamos que termine en .php
      if (str_ends_with($filename, ".php")) {
        //obtenemos el nombre de la clase

        $classname = substr($filename, 0, -4);
        $classname_original = $classname;
        if (!in_array($classname, $abstractas)) {

          $classname = "App\\Models\\" . $classname;

          try {
            $model = new $classname();
            if ($model instanceof MaracModel) {
              //aqui classname tiene el nombre completo de la clase "App\Models\ArchivoCotizacion"
              $modelos_validos[] = $classname_original;
            }
          } catch (\Throwable $th) {
            Debug::LogMessage("Error al verificar $classname");
          }
        }
      }
    }


    foreach ($modelos_validos as $classname) {

      $route_file = $ruta_builders . '/' . $classname . "Builder.php";
      $modificada = static::ConstruirStringArchivo($classname);
      //write the entire string
      file_put_contents($route_file, $modificada);
      $cant++;
    }
    return $cant;
  }


  const Plantilla =
  '<?php

namespace App\Builders;

use Illuminate\Database\Eloquent\Builder;
use App\Collections\ClassnameCollection;
use App\Models\Classname;

/**
 * @method static ClassnameBuilder query()
 * @method static ClassnameBuilder where(string $column,string $operator, string $value)
 * @method static ClassnameBuilder where(string $column,string $value)
 * @method static ClassnameBuilder whereNotNull(string $column) 
 * @method static ClassnameBuilder whereNull(string $column) 
 * @method static ClassnameBuilder whereIn(string $column,array $array)
 * @method static ClassnameBuilder orderBy(string $column,array $sentido) 
 * @method static ClassnameBuilder select(array|string $columns)
 * @method static ClassnameBuilder distinct()
 * @method static ClassnameBuilder orWhere(string $column, string $operator = null, mixed $value = null)
 * @method static ClassnameBuilder whereBetween(string $column, array $values)
 * @method static ClassnameBuilder whereNotBetween(string $column, array $values)
 * @method static ClassnameBuilder whereNotIn(string $column, array $values)
 * @method static ClassnameBuilder whereDate(string $column, string $operator, string|\DateTimeInterface $value)
 * @method static ClassnameBuilder whereMonth(string $column, string $operator, int $value)
 * @method static ClassnameBuilder whereYear(string $column, string $operator, int $value)
 * @method static ClassnameBuilder whereColumn(string $first, string $operator, string $second)
 * @method static ClassnameBuilder orWhereColumn(string $first, string $operator, string $second)
 * @method static ClassnameBuilder groupBy(string ...$groups)
 * @method static ClassnameBuilder limit(int $value)
 * @method static int count()
 * @method static ClassnameCollection get(array|string $columns = ["*"])
 * @method static Classname|null first()
 */
/** @phpstan-type ClassnameColumna _COLUMNS_STRING_ */

class ClassnameBuilder extends Builder {

/**
   * @param ClassnameColumna $column
   */
  public function where($column, $operator = null, $value = null, $boolean = " and "): static
  {
    return parent::where($column, $operator, $value, $boolean);
  }

  /**
   * @param ClassnameColumna $column
   */
  public function whereNull($column, $boolean = " and ", $not = false): static
  {
    return parent::whereNull($column, $boolean, $not);
  }

  /**
   * @param ClassnameColumna $column
   */
  public function whereNotNull($column, $boolean = " and "): static
  {
    return parent::whereNotNull($column, $boolean);
  }

  /**
   * @param ClassnameColumna $column
   */
  public function whereIn($column, $values, $boolean = " and ", $not = false): static
  {
    return parent::whereIn($column, $values, $boolean, $not);
  }

  /**
   * @param ClassnameColumna $column
   */
  public function whereNotIn($column, $values, $boolean = " and "): static
  {
    return parent::whereNotIn($column, $values, $boolean);
  }

  /**
   * @param ClassnameColumna $column
   */
  public function orderBy($column, $direction = "asc"): static
  {
    return parent::orderBy($column, $direction);
  }

  /**
   * @param ClassnameColumna $column
   */
  public function whereBetween($column, iterable $values, $boolean = " and ", $not = false): static
  {
    return parent::whereBetween($column, $values, $boolean, $not);
  }

  /**
   * @param ClassnameColumna $column
   */
  public function groupBy(...$groups): static
  {
    return parent::groupBy(...$groups);
  }

  /**
   * @return ClassnameCollection
   */
  public function get($columns = ["*"]): ClassnameCollection
  {
    return parent::get($columns);
  }

  /**
   * @return Classname|null
   */
  public function first($columns = ["*"]): ?Classname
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
';

  //classname llega con App\
  public static function ConstruirStringArchivo($classname): string
  {
    $plantilla = static::Plantilla;
    //reemplazamos Classname por el nombre de la clase

    // columns_string es un string así "codClassname"|"nombre"|"ruc"|"razon_social"|"codUsuarioCreador"|"fechaHoraCreacion"|"notas"  
    $columns_string = static::GetColumnsString($classname);

    $contenido = str_replace("Classname", $classname, $plantilla);
    $contenido = str_replace("_COLUMNS_STRING_", $columns_string, $contenido);

    return $contenido;
  }

  /* 
  
  */
  private static function GetColumnsString($classname): string
  {
    $clase_con_ruta = "App\\Models\\" . $classname;
    $model = new $clase_con_ruta();
    $columns = $model->getDatabaseColumns();


    $arr = [];
    foreach ($columns as $column_data) {
      $colname = $column_data['name'];
      $arr[] = '"' . $colname . '"';
    }
    return implode("|", $arr);
  }
}
