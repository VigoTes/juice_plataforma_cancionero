<?php
namespace App\Collections;

use App\Models\VersionCancion;
use Illuminate\Database\Eloquent\Collection;
use InvalidArgumentException;

/**
 * No ESCRIBIR EN ESTA CLASE, ES AUTOGENERADA PARA QUE VS-CODE PUEDA DAR RECOMENDACIONES Y TENER TODO TIPADO 
 * @extends Collection<int, VersionCancion>
 */
final class VersionCancionCollection extends Collection
{
  /**
   * @param VersionCancion[] $items
   */
  public function __construct(array $items = [])
  {
     
    parent::__construct($items);
  }
}
