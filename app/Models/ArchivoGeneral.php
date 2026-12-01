<?php

namespace App\Models;

use App\Conectors\GoogleDriveConector;
use App\Utils\Debug;
use App\Utils\FechaHelper;
use App\Utils\FechaHora;
use App\Utils\MaracUtils;
use App\Utils\OrigenArchivoGeneral;
use Carbon\Carbon;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
//START MODEL_HELPER
/**
 * @property int $codArchivo int(11)     
 * @property string $nombreAparente varchar(300)     
 * @property string $nombreGuardado varchar(300)     
 * @property string $tabla varchar(50)    nombre de la tabla con la que se vinculó este registro 
 * @property string $secret_code varchar(50)    alfanum 12 char '000512_A3K5E' se usa publicamente en el front para identificar a un archivo general y poder descargarlo 
 * @property int $size_bytes bigint(20)     
 * @property string $fecha_hora_creacion datetime NULLABLE    
 * @property int $codUsuarioCreador int(11)     
 * @property string $columna varchar(200)    nombre de la columna en la tabla con la que se vinculó este registro 
 * @method static ArchivoGeneral findOrFail($primary_key)
 * @method static ArchivoGeneral | null find($primary_key)
 * @method static \App\Collections\ArchivoGeneralCollection all()
 * @method static \App\Builders\ArchivoGeneralBuilder query()
 * @method static \App\Builders\ArchivoGeneralBuilder where(string $column,string $operator, string $value)
 * @method static \App\Builders\ArchivoGeneralBuilder where(string $column,string $value)
 * @method static \App\Builders\ArchivoGeneralBuilder whereNotNull(string $column) 
 * @method static \App\Builders\ArchivoGeneralBuilder whereNull(string $column) 
 * @method static \App\Builders\ArchivoGeneralBuilder whereIn(string $column,array $array)
 * @method static \App\Builders\ArchivoGeneralBuilder orderBy(string $column,array $sentido) 
 */
//END MODEL_HELPER

class ArchivoGeneral extends MaracModel
{
  public $table = "archivo_general";
  protected $primaryKey = "codArchivo";

  public $timestamps = false;  //para que no trabaje con los campos fecha


  // le indicamos los campos de la tabla
  protected $fillable = ['nombreGuardado', 'nombreAparente'];

  /* LA FUNCION ELIMINAR ARCHIVO ESTÁ IMPLEMENTADA EN LA TABLA INTERMEDIA ENTRE archivo_general y la tabla principal que queremos linkear */




  // akd.png
  //recibimos el nombre aparente para sacarle la terminacion
  static function formatoNombre($id, $nombreAparente)
  {

    $terminacion = static::calcularTerminacion($nombreAparente);
    return "ArchGeneral_" . $id . $terminacion;
  }

  public static function calcularTerminacion($nombreAparente)
  {

    $indice =  mb_strrpos($nombreAparente, ".");
    if ($indice == false) {
      $terminacion = "";
    } else {
      $lengthTerminacion = mb_strlen($nombreAparente) - $indice;
      $terminacion = mb_substr($nombreAparente, $indice, $lengthTerminacion);
    }
    return $terminacion;
  }

  public function esMostrablePreview(): bool
  {
    $nombre = $this->nombreAparente;
    if (str_contains($nombre, ".pdf")) {
      return true;
    }

    if (str_contains($nombre, ".png") || str_contains($nombre, ".jpg") || str_contains($nombre, ".jpeg")) {
      return true;
    }
    return false;
  }


  /*
  Esta función guarda el archivo en storage y también la almacena en la tabla de archivos generales
  */
  public static function GenerarArchivoGeneral(UploadedFile $archivo, string $codigo_origen, Usuario $usuario): ArchivoGeneral
  {
    //Primero guardamos el archivo para obtener su id
    $nombre_aparente = $archivo->getClientOriginalName();

    $nombre_aparente = MaracUtils::NormalizarFilename($nombre_aparente, 15);


    $archivoGen = ArchivoGeneral::GuardarEnBD($nombre_aparente, $codigo_origen, $usuario);

    $fileget = File::get($archivo);

    $nombreArchivoGuardado = ArchivoGeneral::formatoNombre($archivoGen->getId(), $nombre_aparente);

    Storage::disk('archivoGeneral')->put($nombreArchivoGuardado, $fileget);

    $archivoGen->nombreGuardado = $nombreArchivoGuardado;
    $archivoGen->size_bytes = $archivo->getSize();
    $archivoGen->save();
    return $archivoGen;
  }


  public static function GuardarEnBD(string $nombre_aparente, string $codigo_origen, Usuario $usuario): ArchivoGeneral
  {

    $origen = OrigenArchivoGeneral::FindOrigenObjectByCodigo($codigo_origen);

    $rand = rand(1, 1000);

    $nombre_guardado_temporal = "temporal_$rand"; //para evitar colisiones
    $arch = new ArchivoGeneral();
    $arch->nombreGuardado = $nombre_guardado_temporal;
    $arch->nombreAparente = $nombre_aparente;
    $arch->tabla = $origen->tabla;
    $arch->columna = $origen->columna;
    $arch->secret_code = "- secret temp";
    $arch->size_bytes = 0;
    $arch->fecha_hora_creacion = Carbon::now();
    $arch->codUsuarioCreador = $usuario->codUsuario;
    // $arch->enviado_drive = 0;
    $arch->save();

    $arch->secret_code = $arch->generarSecretCode();
    $arch->nombreGuardado = static::formatoNombre($arch->getId(), $nombre_aparente);
    $arch->save();

    return $arch;
  }

  public function generarSecretCode(): string
  {
    $id = $this->getId();
    $rellenado = str_pad($id, 6, "0", STR_PAD_LEFT);

    $rand_hash6 = MaracUtils::GenerarCadenaAleatoria(6);
    return $rellenado . "_" . $rand_hash6;
  }

  public static function FindBySecret(string $secret_code): ArchivoGeneral
  {
    $search = ArchivoGeneral::where('secret_code', $secret_code)->get();
    if (count($search) == 0) {
      throw new Exception("No se encontro el archivo general con el secreto $secret_code");
    }
    return $search[0];
  }

  /* Funcion para el componente async file  */
  public static function GetFileIfExists($cod): ArchivoGeneral
  {
    if ($cod) {
      return ArchivoGeneral::findOrFail($cod);
    }
    return new ArchivoGeneral();
  }

  public function esImagen(): bool
  {

    $extensionesValidas = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'tiff', 'svg'];
    foreach ($extensionesValidas as $extension) {
      if (str_contains(strtolower($this->nombreGuardado), $extension)) {
        return true;
      }
    }
    return false;
  }

  public function esPDF(): bool
  {


    $nombre_arc = strtolower($this->nombreGuardado);
    if (str_contains($nombre_arc, ".pdf")) {
      return true;
    }
    return false;
  }


  public function getTamañoBytes()
  {
    return $this->size_bytes;
  }
  public function getTamañoKb()
  {
    return $this->getTamañoBytes() / 1024;
  }
  public function getTamañoMb()
  {
    return number_format($this->getTamañoKb() / 1024, 2);
  }
  public function getTamañoGb()
  {
    return number_format($this->getTamañoMb() / 1024, 2);
  }

  public function getUsuarioCreador(): Usuario
  {
    return Usuario::findOrFail($this->codUsuarioCreador);
  }

  public function getFechaHoraCreacion(): string
  {
    return FechaHelper::formatoFechaHoraParaVistas($this->fecha_hora_creacion);
  }

  public function getAbsolutePath(): string
  {
    return storage_path('app/archivoGeneral/' . $this->nombreGuardado);
  }

  public function getImgUrl(): string
  {
    return route('archivo_general.img', $this->secret_code);
  }

  public function getDownloadUrl(): string
  {
    return route('archivo_general.descargar', $this->secret_code);
  }

  public function enviarADrive()
  {
    /*
    $path = $this->getAbsolutePath();
    $folder_id = env('GOOGLE_DRIVE_FOLDER_ID');
    GoogleDriveConector::uploadToGoogleDrive($path, $folder_id);

    $this->enviado_drive = 1;
    $this->fh_envio_drive = Carbon::now();
    $this->save();
    */
  }

  public function estaEnviadoADrive(): bool
  {
    return false; // $this->enviado_drive == 1;
  }
  public function getFechaHoraEnvioADrive(): string
  {
    if (!$this->estaEnviadoADrive()) {
      return "";
    }
    $f = new FechaHora($this->fh_envio_drive);

    return $f->to_text_abreviado();
  }


  public static function getTamañoTotalGb(): float
  {
    $bytes = ArchivoGeneral::query()->sum('size_bytes');
    $kb = $bytes / 1024;
    $mb = $kb / 1024;
    $gb = $mb / 1024;
    return $gb;
  }
}
