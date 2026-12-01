<?php
namespace App\Collections;

use App\Models\RequestLog;
use Illuminate\Database\Eloquent\Collection;
use InvalidArgumentException;

/**
 * No ESCRIBIR EN ESTA CLASE, ES AUTOGENERADA PARA QUE VS-CODE PUEDA DAR RECOMENDACIONES Y TENER TODO TIPADO 
 * @extends Collection<int, RequestLog>
 */
final class RequestLogCollection extends Collection
{
  /**
   * @param RequestLog[] $items
   */
  public function __construct(array $items = [])
  {
     
    parent::__construct($items);
  }
}
