<?php
namespace App\Collections;

use App\Models\EnlaceCancion;
use Illuminate\Database\Eloquent\Collection;
use InvalidArgumentException;

/**
 * No ESCRIBIR EN ESTA CLASE, ES AUTOGENERADA PARA QUE VS-CODE PUEDA DAR RECOMENDACIONES Y TENER TODO TIPADO 
 * @extends Collection<int, EnlaceCancion>
 */
final class EnlaceCancionCollection extends Collection
{
  /**
   * @param EnlaceCancion[] $items
   */
  public function __construct(array $items = [])
  {
     
    parent::__construct($items);
  }
}
