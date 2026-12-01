<?php

namespace App\Utils;

use App\Models\MaracModel;
use App\Models\ParametroSistema;
use Illuminate\Database\Eloquent\Model;

class CollectionsGenerator
{




  public static function GenerarCollections(): int
  {
    $cant = 0;

    $proyect_folder_path = env('PROYECT_FOLDER');
    $ruta_models = $proyect_folder_path . "/app/Models";
    $ruta_collections = $proyect_folder_path . "/app/Collections";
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

      $route_file = $ruta_collections . '/' . $classname . "Collection.php";
      $modificada = static::ConstruirStringArchivo($classname);
      //write the entire string
      file_put_contents($route_file, $modificada);
      $cant++;
    }
    return $cant;
  }


  const Plantilla =
  '<?php
namespace App\Collections;

use App\Models\Classname;
use Illuminate\Database\Eloquent\Collection;
use InvalidArgumentException;

/**
 * No ESCRIBIR EN ESTA CLASE, ES AUTOGENERADA PARA QUE VS-CODE PUEDA DAR RECOMENDACIONES Y TENER TODO TIPADO 
 * @extends Collection<int, Classname>
 */
final class ClassnameCollection extends Collection
{
  /**
   * @param Classname[] $items
   */
  public function __construct(array $items = [])
  {
     
    parent::__construct($items);
  }
}
';

  //classname llega con App\
  public static function ConstruirStringArchivo($classname): string
  {
    $to_eliminate = "App/Models/";

    $plantilla = static::Plantilla;
    //reemplazamos Classname por el nombre de la clase

    $contenido = str_replace("Classname", $classname, $plantilla);


    return $contenido;
  }
}
