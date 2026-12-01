<?php
namespace App\Collections;

use App\Models\SeccionHero;
use Illuminate\Database\Eloquent\Collection;
use InvalidArgumentException;

/**
 * No ESCRIBIR EN ESTA CLASE, ES AUTOGENERADA PARA QUE VS-CODE PUEDA DAR RECOMENDACIONES Y TENER TODO TIPADO 
 * @extends Collection<int, SeccionHero>
 */
final class SeccionHeroCollection extends Collection
{
  /**
   * @param SeccionHero[] $items
   */
  public function __construct(array $items = [])
  {
     
    parent::__construct($items);
  }
}
