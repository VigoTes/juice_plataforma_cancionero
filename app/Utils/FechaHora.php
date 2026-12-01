<?php

namespace App\Utils;

use DateTime;
use Exception;

class FechaHora
{
  private int $dia;
  private int $mes;
  private int $anio;
  private int $hora;
  private int $minutos;
  private int $segundos;
  private int $milisegundos;

  private DateTime $dt;

  private const DIAS = [
    0 => 'Domingo',
    1 => 'Lunes',
    2 => 'Martes',
    3 => 'Miércoles',
    4 => 'Jueves',
    5 => 'Viernes',
    6 => 'Sábado',
  ];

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
    12 => 'Diciembre',
  ];

  private const MESES_ABR = [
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
    12 => 'Dic',
  ];

  /**
   * Constructor: recibe un string y valida el formato.
   * Acepta:
   * - YYYY-MM-DD HH:MM:SS
   * - YYYY-MM-DD HH:MM:SS.SSS
   * Lanza excepción si no coincide con ninguno.
   */
  public function __construct(string $fechaHora)
  {
    if (preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $fechaHora)) {
      $this->dt = DateTime::createFromFormat('Y-m-d H:i:s', $fechaHora);
      $this->milisegundos = 0;
    } elseif (preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}\.\d{3}$/', $fechaHora)) {
      [$base, $ms] = explode('.', $fechaHora);
      $this->dt = DateTime::createFromFormat('Y-m-d H:i:s', $base);
      $this->milisegundos = (int)$ms;
    } else {
      throw new Exception("Formato de fecha inválido: $fechaHora");
    }

    $this->dia = (int)$this->dt->format('d');
    $this->mes = (int)$this->dt->format('m');
    $this->anio = (int)$this->dt->format('Y');
    $this->hora = (int)$this->dt->format('H');
    $this->minutos = (int)$this->dt->format('i');
    $this->segundos = (int)$this->dt->format('s');
  }

  /**
   * Devuelve la fecha y hora actual como objeto FechaHora.
   */
  public static function ahora(): self
  {
    return new self(date('Y-m-d H:i:s'));
  }

  /**
   * Resta N días y devuelve un nuevo objeto FechaHora.
   */
  public function restar_dias(int $n): self
  {
    $nuevo = clone $this->dt;
    $nuevo->modify("-{$n} days");

    $fechaStr = $nuevo->format('Y-m-d H:i:s');
    if ($this->milisegundos > 0) {
      $fechaStr .= '.' . str_pad($this->milisegundos, 3, '0', STR_PAD_LEFT);
    }

    return new self($fechaStr);
  }

  /**
   * Suma N días y devuelve un nuevo objeto FechaHora.
   */
  public function sumar_dias(int $n): self
  {
    $nuevo = clone $this->dt;
    $nuevo->modify("+{$n} days");

    $fechaStr = $nuevo->format('Y-m-d H:i:s');
    if ($this->milisegundos > 0) {
      $fechaStr .= '.' . str_pad($this->milisegundos, 3, '0', STR_PAD_LEFT);
    }

    return new self($fechaStr);
  }

  /**
   * Retorna la fecha en formato SQL (YYYY-MM-DD HH:MM:SS).
   */
  public function to_iso(): string
  {
    return $this->dt->format('Y-m-d H:i:s');
  }

  /**
   * Retorna la fecha en formato latino (DD/MM/YYYY HH:MM:SS).
   */
  public function to_latam(): string
  {
    return $this->dt->format('d/m/Y H:i:s');
  }

  /**
   * Retorna la fecha en formato textual.
   * Ej: "3:31 PM - Viernes 14 de Septiembre" (+ año si no es el actual).
   * @param bool $mostrarSegundos mostrar los segundos en la hora.
   */
  public function to_textual(bool $mostrarSegundos = false): string
  {
    $hora = (int)$this->dt->format('g');
    $minutos = $this->dt->format('i');
    $segundos = $this->dt->format('s');
    $amPm = $this->dt->format('A');

    $horaStr = "{$hora}:{$minutos}";
    if ($mostrarSegundos) {
      $horaStr .= ":{$segundos}";
    }
    $horaStr .= " {$amPm}";

    $diaSemana = self::DIAS[(int)$this->dt->format('w')];
    $anioActual = (int)date('Y');
    $anioStr = ($this->anio === $anioActual) ? '' : ' de ' . $this->anio;

    $mesNombre = self::MESES[$this->mes];

    return "{$horaStr} - {$diaSemana} {$this->dia} de {$mesNombre}{$anioStr}";
  }

  /**
   * Retorna la fecha en formato textual abreviado.
   * Ej: "3:31 PM - 14 Sept" (+ año si no es el actual).
   * @param bool $mostrarSegundos mostrar los segundos en la hora.
   */
  public function to_text_abreviado(bool $mostrarSegundos = false): string
  {
    $hora = (int)$this->dt->format('g');
    $minutos = $this->dt->format('i');
    $segundos = $this->dt->format('s');
    $amPm = $this->dt->format('A');

    $horaStr = "{$hora}:{$minutos}";
    if ($mostrarSegundos) {
      $horaStr .= ":{$segundos}";
    }
    $horaStr .= " {$amPm}";

    $anioActual = (int)date('Y');
    $anioStr = ($this->anio === $anioActual) ? '' : " {$this->anio}";

    $mesAbreviado = self::MESES_ABR[$this->mes];

    return "{$horaStr} - {$this->dia} {$mesAbreviado}{$anioStr}";
  }

  /**
   * Retorna el tiempo transcurrido desde esta fecha hasta ahora en formato legible.
   * La unidad máxima son las horas. Ejemplos:
   * - "Hace 3h 20m"
   * - "Hace 45m 10s"
   * - "Hace 8s"
   * - "Ahora mismo" (menos de 1 segundo)
   * Si la fecha es futura, retorna "En 3h 20m", etc.
   */
  public function to_text_tiempo_transcurrido(): string
  {
    $ahora = new DateTime();
    $diff = $ahora->getTimestamp() - $this->dt->getTimestamp();

    $esFuturo = $diff < 0;
    $diff = abs($diff);

    if ($diff === 0) {
      return 'Ahora mismo';
    }

    $horas = (int)floor($diff / 3600);
    $minutos = (int)floor(($diff % 3600) / 60);
    $segundos = $diff % 60;

    $partes = [];

    if ($horas > 0) {
      $partes[] = "{$horas}h";
    }
    if ($minutos > 0) {
      $partes[] = "{$minutos}m";
    }
    if ($segundos > 0 && $horas === 0) {
      // Solo mostrar segundos si no hay horas (evita ruido en rangos largos)
      $partes[] = "{$segundos}s";
    }

    $texto = implode(' ', $partes);

    return $esFuturo ? "En {$texto}" : "Hace {$texto}";
  }

  /**
   * Convierte el objeto FechaHora a una instancia de Fecha.
   */
  public function to_fecha(): Fecha
  {
    return new Fecha($this->dt->format('Y-m-d'));
  }

  /**
   * Compara si dos fechas son iguales (incluyendo milisegundos).
   */
  public function igual(FechaHora $otra): bool
  {
    return $this->dt == $otra->dt && $this->milisegundos === $otra->milisegundos;
  }

  /**
   * Verifica si esta fecha es mayor que otra.
   */
  public function mayor_que(FechaHora $otra): bool
  {
    return $this->dt > $otra->dt || ($this->dt == $otra->dt && $this->milisegundos > $otra->milisegundos);
  }

  /**
   * Verifica si esta fecha es menor que otra.
   */
  public function menor_que(FechaHora $otra): bool
  {
    return $this->dt < $otra->dt || ($this->dt == $otra->dt && $this->milisegundos < $otra->milisegundos);
  }
}
