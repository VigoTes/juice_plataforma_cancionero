<?php
namespace App\Collections;

use App\Models\Migracion;
use Illuminate\Database\Eloquent\Collection;
use InvalidArgumentException;

/**
 * No ESCRIBIR EN ESTA CLASE, ES AUTOGENERADA PARA QUE VS-CODE PUEDA DAR RECOMENDACIONES Y TENER TODO TIPADO 
 * @extends Collection<int, Migracion>
 */
final class MigracionCollection extends Collection
{
  /**
   * @param Migracion[] $items
   */
  public function __construct(array $items = [])
  {
     
    parent::__construct($items);
  }
}
