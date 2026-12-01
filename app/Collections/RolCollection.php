<?php
namespace App\Collections;

use App\Models\Rol;
use Illuminate\Database\Eloquent\Collection;
use InvalidArgumentException;

/**
 * No ESCRIBIR EN ESTA CLASE, ES AUTOGENERADA PARA QUE VS-CODE PUEDA DAR RECOMENDACIONES Y TENER TODO TIPADO 
 * @extends Collection<int, Rol>
 */
final class RolCollection extends Collection
{
  /**
   * @param Rol[] $items
   */
  public function __construct(array $items = [])
  {
     
    parent::__construct($items);
  }
}
