<?php
namespace App\Collections;

use App\Models\FotoEntrada;
use Illuminate\Database\Eloquent\Collection;
use InvalidArgumentException;

/**
 * No ESCRIBIR EN ESTA CLASE, ES AUTOGENERADA PARA QUE VS-CODE PUEDA DAR RECOMENDACIONES Y TENER TODO TIPADO 
 * @extends Collection<int, FotoEntrada>
 */
final class FotoEntradaCollection extends Collection
{
  /**
   * @param FotoEntrada[] $items
   */
  public function __construct(array $items = [])
  {
     
    parent::__construct($items);
  }
}
