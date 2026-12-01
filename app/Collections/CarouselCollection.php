<?php
namespace App\Collections;

use App\Models\Carousel;
use Illuminate\Database\Eloquent\Collection;
use InvalidArgumentException;

/**
 * No ESCRIBIR EN ESTA CLASE, ES AUTOGENERADA PARA QUE VS-CODE PUEDA DAR RECOMENDACIONES Y TENER TODO TIPADO 
 * @extends Collection<int, Carousel>
 */
final class CarouselCollection extends Collection
{
  /**
   * @param Carousel[] $items
   */
  public function __construct(array $items = [])
  {
     
    parent::__construct($items);
  }
}
