<?php

namespace App\Utils;

use DateTime;
use Exception;

class Fecha
{
  public int $dia;
  public int $mes;
  public int $año;

  private DateTime $dt;

  /** Constantes de meses y días en español */
  private const MESES = [
    1 => 'Enero',
    2 => 'Febrero',
    3 => 'Marzo',
    4 => 'Abril',
    5 => 'Mayo',
    6 => 'Junio',
    7 => 'Julio',
    8 => 'Agosto',
    9 => 'Septiembre',
    10 => 'Octubre',
    11 => 'Noviembre',
    12 => 'Diciembre'
  ];

  private const MESES_ABREV = [
    1 => 'Ene',
    2 => 'Feb',
    3 => 'Mar',
    4 => 'Abr',
    5 => 'May',
    6 => 'Jun',
    7 => 'Jul',
    8 => 'Ago',
    9 => 'Sept',
    10 => 'Oct',
    11 => 'Nov',
    12 => 'Dic'
  ];

  private const DIAS = [
    'Sunday' => 'Domingo',
    'Monday' => 'Lunes',
    'Tuesday' => 'Martes',
    'Wednesday' => 'Miércoles',
    'Thursday' => 'Jueves',
    'Friday' => 'Viernes',
    'Saturday' => 'Sábado'
  ];

  /**
   * Constructor: recibe un string en formatos:
   * - YYYY-MM-DD
   * - YYYY-MM-DD HH:MM:SS
   * - YYYY-MM-DD HH:MM:SS.SSS
   */
  public function __construct(?string $fecha)
  {
    if (!$fecha) {
      return null;
    }

    $regex_iso = '/^\d{4}-\d{2}-\d{2}$/';
    $regex_iso_hora = '/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/';
    $regex_iso_millis = '/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}\.\d{3}$/';

    if (preg_match($regex_iso, $fecha)) {
      $this->dt = DateTime::createFromFormat('Y-m-d', $fecha);
    } elseif (preg_match($regex_iso_hora, $fecha)) {
      $this->dt = DateTime::createFromFormat('Y-m-d H:i:s', $fecha);
    } elseif (preg_match($regex_iso_millis, $fecha)) {
      $fecha = substr($fecha, 0, 19);
      $this->dt = DateTime::createFromFormat('Y-m-d H:i:s', $fecha);
    } else {
      throw new Exception("Formato de fecha no válido: $fecha");
    }

    $this->dia = (int)$this->dt->format('d');
    $this->mes = (int)$this->dt->format('m');
    $this->año = (int)$this->dt->format('Y');
  }

  /** Crear desde formato DD/MM/YYYY o DD/MM/YYYY HH:MM:SS */
  public static function from_latam(string $fecha): self
  {
    $regex = '/^\d{2}\/\d{2}\/\d{4}$/';
    $regex_hora = '/^\d{2}\/\d{2}\/\d{4} \d{2}:\d{2}:\d{2}$/';

    if (preg_match($regex, $fecha)) {
      $dt = DateTime::createFromFormat('d/m/Y', $fecha);
    } elseif (preg_match($regex_hora, $fecha)) {
      $dt = DateTime::createFromFormat('d/m/Y H:i:s', $fecha);
    } else {
      throw new Exception("Formato de fecha LATAM no válido: $fecha");
    }

    return new self($dt->format('Y-m-d H:i:s'));
  }

  /** Manipulación */
  public function sumar_dias(int $dias): self
  {
    $nuevo = clone $this->dt;
    $nuevo->modify("+{$dias} days");
    return new self($nuevo->format('Y-m-d H:i:s'));
  }

  public function restar_dias(int $dias): self
  {
    $nuevo = clone $this->dt;
    $nuevo->modify("-{$dias} days");
    return new self($nuevo->format('Y-m-d H:i:s'));
  }

  /** Conversores */
  public function to_iso(): string
  {
    return $this->dt->format('Y-m-d');
  }

  public function to_latam(): string
  {
    return $this->dt->format('d/m/Y');
  }

  public function to_textual(): string
  {
    $dia_semana = self::DIAS[$this->dt->format('l')];
    $texto = "{$dia_semana} {$this->dia} de " . self::MESES[$this->mes];
    $año_actual = (int)date('Y');
    if ($this->año !== $año_actual) {
      $texto .= " de {$this->año}";
    }
    return $texto;
  }

  public function to_text_abreviado(): string
  {
    $texto = "{$this->dia} " . self::MESES_ABREV[$this->mes];
    $año_actual = (int)date('Y');
    if ($this->año !== $año_actual) {
      $texto .= " {$this->año}";
    }
    return $texto;
  }

  public function to_weekday(): string
  {
    return self::DIAS[$this->dt->format('l')];
  }

  /** Fecha de hoy */
  public static function hoy(): self
  {
    return new self(date('Y-m-d'));
  }

  /** Construir desde número de Excel */
  public static function BuildSqlDateFromExcel(int $numero): self
  {
    $base = new DateTime('1899-12-30');
    $base->modify("+{$numero} days");
    return new self($base->format('Y-m-d'));
  }

  /** Comparaciones */
  public function mayor_que(Fecha $otra): bool
  {
    return $this->dt > $otra->dt;
  }

  public function menor_que(Fecha $otra): bool
  {
    return $this->dt < $otra->dt;
  }

  public function igual_a(Fecha $otra): bool
  {
    return $this->dt == $otra->dt;
  }

  //por defecto retornaremos la versión con el formato ISO
  public function __toString(): string
  {
    return $this->to_iso();
  }
}
