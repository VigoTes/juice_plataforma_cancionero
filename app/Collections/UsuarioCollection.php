<?php
namespace App\Collections;

use App\Models\Usuario;
use Illuminate\Database\Eloquent\Collection;
use InvalidArgumentException;

/**
 * No ESCRIBIR EN ESTA CLASE, ES AUTOGENERADA PARA QUE VS-CODE PUEDA DAR RECOMENDACIONES Y TENER TODO TIPADO 
 * @extends Collection<int, Usuario>
 */
final class UsuarioCollection extends Collection
{
  /**
   * @param Usuario[] $items
   */
  public function __construct(array $items = [])
  {
     
    parent::__construct($items);
  }
}
