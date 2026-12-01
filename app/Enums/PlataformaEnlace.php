<?php

namespace App\Enums;

/* Plataformas a las que puede enlazar una canción, con su texto por defecto */
class PlataformaEnlace
{
  const YouTube    = 'youtube';
  const Spotify    = 'spotify';
  const AppleMusic = 'apple_music';
  const Instagram  = 'instagram';
  const Otro       = 'otro';

  public static function GetNombresAparentes(): array
  {
    return [
      self::YouTube    => 'YouTube',
      self::Spotify    => 'Spotify',
      self::AppleMusic => 'Apple Music',
      self::Instagram  => 'Instagram',
      self::Otro       => 'Otro',
    ];
  }

  public static function GetAccionesPorDefecto(): array
  {
    return [
      self::YouTube    => 'Ver video',
      self::Spotify    => 'Escuchar',
      self::AppleMusic => 'Escuchar',
      self::Instagram  => 'Seguir',
      self::Otro       => 'Abrir',
    ];
  }

  public static function paraSelect(): array
  {
    return self::GetNombresAparentes();
  }

  public static function existe(?string $plataforma): bool
  {
    return array_key_exists((string) $plataforma, self::GetNombresAparentes());
  }
}
