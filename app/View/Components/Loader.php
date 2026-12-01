<?php

namespace App\View\Components;

use Exception;
use Illuminate\View\Component;

class Loader extends Component
{

  private string $initialShowed;
  private int $z_index;


  public function __construct($initialShowed, $zIndex = 99)
  {
    if (gettype($initialShowed) != 'boolean') {
      $value = gettype($initialShowed);
      throw new Exception("initialShowed value must be a boolean, $value finded");
    }
    $this->initialShowed = $initialShowed;
    $this->z_index = $zIndex;
  }


  public function render()
  {
    $initialShowed = $this->initialShowed;
    $z_index = $this->z_index;

    return view('components.loader', compact('initialShowed', 'z_index'));
  }
}
