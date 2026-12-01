<?php

namespace App\Models;

use App\Utils\Debug;
use App\Utils\FechaHelper;
use Exception;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

//START MODEL_HELPER
/**
 * @property string $codigo varchar(200)     
 * @property string $valor varchar(1000)     
 * @property string $fecha_hora_creacion datetime     
 * @property string $modulo varchar(100)    se define en codigo pero lo pongo aqui tambn porque me ayuda a agruparlos 
 * @method static ParametroSistema findOrFail($primary_key)
 * @method static ParametroSistema | null find($primary_key)
 * @method static \App\Collections\ParametroSistemaCollection all()
 * @method static \App\Builders\ParametroSistemaBuilder query()
 * @method static \App\Builders\ParametroSistemaBuilder where(string $column,string $operator, string $value)
 * @method static \App\Builders\ParametroSistemaBuilder where(string $column,string $value)
 * @method static \App\Builders\ParametroSistemaBuilder whereNotNull(string $column) 
 * @method static \App\Builders\ParametroSistemaBuilder whereNull(string $column) 
 * @method static \App\Builders\ParametroSistemaBuilder whereIn(string $column,array $array)
 * @method static \App\Builders\ParametroSistemaBuilder orderBy(string $column,array $sentido) 
 */
//END MODEL_HELPER

class ParametroSistema extends MaracModel
{

  public $table = "parametro_sistema";
  protected $primaryKey = "codigo";
  public $incrementing = false; //para que laravel no castee el PK a integer y resulte 0


  public $timestamps = false;  //para que no trabaje con los campos fecha

  const Boolean_True = "true";
  const Boolean_False = "false";

  const Tipo_String = "string";
  const Tipo_Int = "int";
  const Tipo_Boolean = "boolean";
  const Tipo_LargeString = "large_string";

  /* aqui definimos a los parametros que deben existir en el sistema */
  public static function Parametros(): array
  {
    return [
      (object)[
        "codigo" => "activar_reportes_excel",
        "descripcion" => "Activar reportes a Excel",
        "valor_por_defecto" => self::Boolean_False,
        "tipo" => self::Tipo_Boolean,
        "modulo" => "Sistema",
      ],
      (object)[
        "codigo" => "mostrar_inputs_escondidos",
        "descripcion" => "Mostrar los campos ocultos para almacenar variables",
        "valor_por_defecto" => self::Boolean_False,
        "tipo" => self::Tipo_Boolean,
        "modulo" => "Sistema",
      ],
      (object)[
        "codigo" => "ruta_logo_pdf",
        "descripcion" => "URL del logo, siempre debe estar activa",
        "valor_por_defecto" => "https://maracsoft.pe/wp-content/uploads/2025/04/d-1024x248.jpg",
        "tipo" => self::Tipo_String,
        "modulo" => "Sistema",
      ],


      /* Este en realidad no es un parametro de sistema, sino mas bien un valor que se modifica desde github
      pero por razones prácticas lo pondremos aqui
      */
      (object)[
        "codigo" => "estado_despliegue",
        "descripcion" => "Indica el estado actual del despliegue, su estado default es 'finalizado' cuando no se esta realizando ningun despliegue. Cuando se inicia el despliegue es 'iniciado', es usado en la pantalla de migraciones para ver si ya se termino de desplegar todo y es actualizado desde webhooks de github actions ",
        "valor_por_defecto" => "finalizado",
        "tipo" => self::Tipo_String,
        "modulo" => "Sistema",
      ],
      /* este sí es parametro de configuracion */
      (object)[
        "codigo" => "secret_despliegue",
        "descripcion" => "Secret que github-actions envía en un POST con el valor 'secret' para actualizar el estado de despliegue de este sistema. Funciona como una apikey pero unicamente para esa función",
        "valor_por_defecto" => "AWD76AWD5AFW6D5FAW6D5AW65DA76WDG7GG76G1271G27DG",
        "tipo" => self::Tipo_String,
        "modulo" => "Sistema",
      ],

      (object)[
        "codigo" => "tamaño_disponible",
        "descripcion" => "Tamño contratado en el hosting, en GB",
        "valor_por_defecto" => "1",
        "tipo" => self::Tipo_Int,
        "modulo" => "Sistema",
      ],






    ];
  }

  public static function google_drive_refresh_token(): string
  {
    return self::get_string('google_drive_refresh_token');
  }


  public static function tamaño_disponible(): int
  {
    return self::get_int('tamaño_disponible');
  }

  public static function testing_cod_consumidor(): int
  {
    return self::get_int('testing_cod_consumidor');
  }
  public static function edulys_api_key(): string
  {
    return self::get_string('edulys_api_key');
  }
  public static function secret_despliegue(): string
  {
    return self::get_string('secret_despliegue');
  }
  public static function estado_despliegue(): string
  {
    return self::get_string('estado_despliegue');
  }




  private static function Buscar(string $codigo): ParametroSistema
  {
    $search = ParametroSistema::where('codigo', $codigo)->get();
    if (count($search) == 0) {
      $definicion = static::GetParametroSegunDefinicion($codigo);

      if ($definicion->codigo != '-') {
        $parametro = new ParametroSistema();
        $parametro->codigo = $codigo;
        $parametro->valor = $definicion->valor_por_defecto;
        $parametro->modulo = $definicion->modulo;
        $parametro->fecha_hora_creacion = Carbon::now();
        $parametro->save();

        return $parametro;
      }

      throw new Exception("El parametro sistema $codigo no existe");
    }
    return $search[0];
  }
  private static function get_string(string $codigo): string
  {
    return (string) ParametroSistema::Buscar($codigo)->valor;
  }
  private static function get_int(string $codigo): int
  {
    return (int) ParametroSistema::Buscar($codigo)->valor;
  }
  private static function get_bool(string $codigo): bool
  {
    return ParametroSistema::Buscar($codigo)->valor == "true";
  }



  public static function getTipos(): array
  {
    return [
      self::Tipo_String,
      self::Tipo_Int,
      self::Tipo_Boolean,
      self::Tipo_LargeString
    ];
  }

  public static function getParametroSistema($codigo): ParametroSistema
  {
    $search = ParametroSistema::where('codigo', $codigo)->get();
    if (count($search) == 0) {
      return static::Buscar($codigo);
    }
    return $search[0];
  }

  public static function exportacionExcelActivada(): bool
  {
    return ParametroSistema::getParametroSistema('activar_reportes_excel')->valor == "true";
  }




  public static function mostrarMsj(): bool
  {
    $faltantes_db = static::getParametrosFaltantesEnDB();
    $faltantes_codigo = static::getParametrosFaltantesEnCodigo();

    return count($faltantes_db) > 0 || count($faltantes_codigo) > 0;
  }

  //lee la lista de parametros en BD y retorna los que faltan (basandose en el static de acá)
  public static function getParametrosFaltantesEnDB()
  {
    $lista_db = ParametroSistema::All();

    $lista_codigos_bd = [];
    foreach ($lista_db as $db_param) {
      $lista_codigos_bd[] = $db_param->codigo;
    }


    $faltantes = [];

    foreach (static::GetCodigosParametros() as $codigo_parametro_definido) {
      if (!in_array($codigo_parametro_definido, $lista_codigos_bd)) {
        $definicion = static::GetParametroSegunDefinicion($codigo_parametro_definido);

        if ($definicion->codigo != '-') {
          $parametro = new ParametroSistema();
          $parametro->codigo = $codigo_parametro_definido;
          $parametro->valor = $definicion->valor_por_defecto;
          $parametro->modulo = $definicion->modulo;
          $parametro->fecha_hora_creacion = Carbon::now();
          $parametro->save();
        }

        $faltantes[] = $codigo_parametro_definido;
      }
    }

    return [];
  }

  private static function getParametrosFaltantesEnCodigo()
  {
    $lista_db = ParametroSistema::All();

    $faltantes = [];
    foreach ($lista_db as $db_param) {
      if (!in_array($db_param->codigo, static::GetCodigosParametros())) {
        $faltantes[] = $db_param->codigo;
      }
    }

    return $faltantes;
  }

  public static function getMsjFaltantes()
  {
    $faltantes_db = static::getParametrosFaltantesEnDB();
    $faltantes_codigo = static::getParametrosFaltantesEnCodigo();


    if (count($faltantes_db) == 0 && count($faltantes_codigo) == 0)
      return "";


    $msj = "Faltan los parámetros de sistema ";
    if (count($faltantes_db) != 0) {

      $msj .= json_encode($faltantes_db) . " en la BD.  ";
    }
    if (count($faltantes_codigo) != 0) {
      $msj .= json_encode($faltantes_codigo) . " en el código fuente.";
    }

    return $msj;
  }


  public static function getEntorno()
  {
    return env('APP_ENV');
  }

  public static function getModulosConParametros()
  {
    $array = DB::select("SELECT modulo FROM parametro_sistema GROUP BY modulo");

    $modulos = [];
    foreach ($array as $element) {
      $nombre_modulo = $element->modulo;

      $lista = ParametroSistema::where('modulo', $nombre_modulo)->orderBy('modulo', 'DESC')->get();
      $modulos[$nombre_modulo] = $lista;
    }
    return $modulos;
  }

  public static function GetParametroSegunDefinicion($codigo)
  {
    $arr = static::Parametros();
    foreach ($arr as $par) {
      if ($par->codigo == $codigo) {
        return $par;
      }
    }

    return  (object)[

      "descripcion" => "-",
      "tipo" => self::Tipo_String,
      "modulo" => "-",
    ];
  }



  public function esString(): bool
  {
    return $this->getTipo() == self::Tipo_String;
  }
  public function esInt(): bool
  {
    return $this->getTipo() == self::Tipo_Int;
  }
  public function esBoolean(): bool
  {
    return $this->getTipo() == self::Tipo_Boolean;
  }
  public function esLargeString(): bool
  {
    return $this->getTipo() == self::Tipo_LargeString;
  }

  public function getTipo(): string
  {
    return static::GetParametroSegunDefinicion($this->codigo)->tipo;
  }
  public function getDescripcion()
  {
    return static::GetParametroSegunDefinicion($this->codigo)->descripcion;
  }

  public function getBooleanInt()
  {
    if ($this->valor == "true")
      return "1";
    return "0";
  }
  public function getCheckedBoolean()
  {
    if ($this->valor == "true")
      return "checked";
    return "";
  }

  public function getBooleanValue(): bool
  {
    if ($this->valor == "true")
      return true;
    return false;
  }

  public static function GetCodigosParametros(): array
  {
    $arr = static::Parametros();
    $codigos = [];
    foreach ($arr as $par) {
      $codigos[] = $par->codigo;
    }
    return $codigos;
  }

  public function getFechaHoraActualizacion(): string
  {
    return FechaHelper::formatoFechaHoraParaVistasEscrita($this->fecha_hora_actualizacion);
  }
}
