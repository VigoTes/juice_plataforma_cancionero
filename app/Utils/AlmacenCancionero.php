<?php

namespace App\Utils;

use App\Exceptions\ErrorValidacion;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/*
  Guarda portadas y MP3 del cancionero en public/media/cancionero (disco "cancionero").
  Están dentro de public/ para que Apache/nginx sirvan el audio como archivo estático:
  así el reproductor puede adelantar y retroceder, y no hace falta `storage:link`.
  En la BD solo se guarda la ruta relativa (ej: audios/canto-20261201-153000-a1b2.mp3).
*/
class AlmacenCancionero
{
  const Disco = 'cancionero';
  const CarpetaPublica = 'media/cancionero';

  const PesoMaximoAudioMB = 20;
  const PesoMaximoPortadaMB = 3;

  const ExtensionesPortada = ['jpg', 'jpeg', 'png', 'webp'];
  const MimesPortada = ['image/jpeg', 'image/png', 'image/webp'];
  const MimesAudio = ['audio/mpeg', 'audio/mp3', 'audio/x-mpeg', 'audio/mpeg3', 'audio/x-mpeg-3'];

  public static function guardarPortada(UploadedFile $archivo, string $slug): string
  {
    static::verificarSubida($archivo);

    $extension = strtolower($archivo->getClientOriginalExtension());
    if (!in_array($extension, static::ExtensionesPortada) || !in_array($archivo->getMimeType(), static::MimesPortada)) {
      throw new ErrorValidacion("La portada debe ser una imagen JPG, PNG o WEBP.");
    }
    if ($archivo->getSize() > static::PesoMaximoPortadaMB * 1024 * 1024) {
      throw new ErrorValidacion("La portada pesa más de " . static::PesoMaximoPortadaMB . " MB.");
    }

    $extension = $extension === 'jpeg' ? 'jpg' : $extension;
    return static::guardar($archivo, 'portadas', $slug, $extension);
  }

  public static function guardarAudio(UploadedFile $archivo, string $slug): string
  {
    static::verificarSubida($archivo);

    $extension = strtolower($archivo->getClientOriginalExtension());
    if ($extension !== 'mp3' || !in_array($archivo->getMimeType(), static::MimesAudio)) {
      throw new ErrorValidacion("El audio debe ser un archivo MP3 (se recibió: " . $archivo->getMimeType() . ").");
    }
    if ($archivo->getSize() > static::PesoMaximoAudioMB * 1024 * 1024) {
      throw new ErrorValidacion("El MP3 pesa más de " . static::PesoMaximoAudioMB . " MB.");
    }

    return static::guardar($archivo, 'audios', $slug, 'mp3');
  }

  public static function url(?string $ruta): string
  {
    if (!$ruta) {
      return '';
    }
    return asset(static::CarpetaPublica . '/' . $ruta);
  }

  /* Ruta en disco del archivo (para leerlo con ffmpeg, por ejemplo) */
  public static function rutaAbsoluta(string $ruta): string
  {
    return Storage::disk(static::Disco)->path($ruta);
  }

  public static function eliminar(?string $ruta): void
  {
    if ($ruta && Storage::disk(static::Disco)->exists($ruta)) {
      Storage::disk(static::Disco)->delete($ruta);
    }
  }

  /* Nombre sin espacios ni tildes: <slug>-<fecha>-<azar>.<ext> */
  private static function guardar(UploadedFile $archivo, string $carpeta, string $slug, string $extension): string
  {
    $nombre = Str::slug($slug) . '-' . date('Ymd-His') . '-' . Str::lower(Str::random(4)) . '.' . $extension;
    $ruta = $archivo->storeAs($carpeta, $nombre, static::Disco);
    if ($ruta === false) {
      throw new ErrorValidacion("No se pudo guardar el archivo en el servidor.");
    }
    return $ruta;
  }

  private static function verificarSubida(UploadedFile $archivo): void
  {
    if (!$archivo->isValid()) {
      // El caso típico: el archivo supera upload_max_filesize o post_max_size de PHP
      throw new ErrorValidacion("No se pudo subir el archivo: " . $archivo->getErrorMessage());
    }
  }
}
