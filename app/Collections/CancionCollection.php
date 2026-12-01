<?php
namespace App\Collections;

use App\Models\Cancion;
use Illuminate\Database\Eloquent\Collection;
use InvalidArgumentException;

/**
 * No ESCRIBIR EN ESTA CLASE, ES AUTOGENERADA PARA QUE VS-CODE PUEDA DAR RECOMENDACIONES Y TENER TODO TIPADO 
 * @extends Collection<int, Cancion>
 */
final class CancionCollection extends Collection
{
  /**
   * @param Cancion[] $items
   */
  public function __construct(array $items = [])
  {
     
    parent::__construct($items);
  }
}
