<?php

namespace App\Utils;

use Illuminate\Support\Fluent;
use ArrayAccess;

class FluentArray extends Fluent implements ArrayAccess
{
  public function offsetExists($offset): bool
  {
    return $this->__isset($offset);
  }

  public function offsetGet($offset): mixed
  {
    return $this->__get($offset);
  }

  public function offsetSet($offset, $value): void
  {
    $this->__set($offset, $value);
  }

  public function offsetUnset($offset): void
  {
    $this->__unset($offset);
  }
}
