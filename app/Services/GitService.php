<?php

namespace App\Services;

use App\Models\ArchivoGeneral;
use App\Utils\Debug;
use App\Utils\FechaHora;
use App\Utils\MaracUtils;
use DateTime;
use DateTimeZone;
use Exception;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Imagick;
use RuntimeException;

class GitService
{

  /*
todo esta clase está destinada a obtener el commit en el que eesta el proyecto actual

Es necesaria toda esta complejidad porque a veces git empaqueta los objetos :c

*/

  public static function getCommitInfo(): array
  {
    $gitPath = env('PROYECT_FOLDER') . '/.git';

    $HEAD = trim(file_get_contents("$gitPath/HEAD"));
    $refPath = "$gitPath/" . substr($HEAD, 5);
    $hash = trim(file_get_contents($refPath));

    $object = self::getGitObject($gitPath, $hash);

    $body    = substr($object, strpos($object, "\0") + 1);
    $parts   = explode("\n\n", $body, 2);
    $headers = $parts[0];
    $message = trim($parts[1]);

    preg_match('/^committer .+ (\d+) ([+-]\d{4})$/m', $headers, $matches);
    $timestamp = (int) $matches[1];
    $timezone  = $matches[2];

    $date = new DateTime('@' . $timestamp);
    $date->setTimezone(new DateTimeZone($timezone));

    $fh_linda = new FechaHora($date->format('Y-m-d H:i:s'));

    return [
      'short'               => substr($hash, 0, 7),
      'message'             => $message,
      'fh_escrita'          => $fh_linda->to_text_abreviado(true),
      'tiempo_transcurrido' => $fh_linda->to_text_tiempo_transcurrido()
    ];
  }

  private static function getGitObject(string $gitPath, string $hash): string
  {
    $folder     = substr($hash, 0, 2);
    $file       = substr($hash, 2);
    $objectPath = "$gitPath/objects/$folder/$file";

    if (file_exists($objectPath)) {
      return zlib_decode(file_get_contents($objectPath));
    }

    foreach (glob("$gitPath/objects/pack/*.idx") as $idxFile) {
      $packFile = str_replace('.idx', '.pack', $idxFile);
      $offset   = self::findOffsetInIdx($idxFile, $hash);

      if ($offset !== null) {
        return self::readPackObject($packFile, $offset);
      }
    }

    throw new RuntimeException("Objeto git no encontrado: $hash");
  }

  private static function findOffsetInIdx(string $idxFile, string $hash): ?int
  {
    $data   = file_get_contents($idxFile);
    $binary = hex2bin($hash);

    if (substr($data, 0, 4) !== "\xfftOc") {
      throw new RuntimeException("Solo se soporta IDX v2");
    }

    $totalObjects   = unpack('N', substr($data, 8 + 255 * 4, 4))[1];
    $shaTableOffset = 1032;
    $shaTable       = substr($data, $shaTableOffset, $totalObjects * 20);

    $index = null;
    for ($i = 0; $i < $totalObjects; $i++) {
      if (substr($shaTable, $i * 20, 20) === $binary) {
        $index = $i;
        break;
      }
    }

    if ($index === null) return null;

    $offsetTableStart = $shaTableOffset + $totalObjects * 20 + $totalObjects * 4;
    $offset = unpack('N', substr($data, $offsetTableStart + $index * 4, 4))[1];

    if ($offset & 0x80000000) {
      $largeOffsetIndex = $offset & 0x7FFFFFFF;
      $largeOffsetStart = $offsetTableStart + $totalObjects * 4;
      $high   = unpack('N', substr($data, $largeOffsetStart + $largeOffsetIndex * 8, 4))[1];
      $low    = unpack('N', substr($data, $largeOffsetStart + $largeOffsetIndex * 8 + 4, 4))[1];
      $offset = ($high << 32) | $low;
    }

    return $offset;
  }

  private static function readPackObject(string $packFile, int $offset): string
  {
    $data  = file_get_contents($packFile);
    $pos   = $offset;
    $byte  = ord($data[$pos++]);
    $type  = ($byte >> 4) & 0x7;
    $size  = $byte & 0xF;
    $shift = 4;

    while ($byte & 0x80) {
      $byte   = ord($data[$pos++]);
      $size  |= ($byte & 0x7F) << $shift;
      $shift += 7;
    }

    if ($type !== 1) {
      throw new RuntimeException("Se esperaba un objeto commit (type=1), se obtuvo type=$type");
    }

    return zlib_decode(substr($data, $pos));
  }
}
