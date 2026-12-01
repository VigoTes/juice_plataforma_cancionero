<?php

namespace namespacemodel;

//START MODEL_HELPER
/**
 */
//END MODEL_HELPER
class modelname extends MaracModel
{

  public $table = "tablename";
  protected $primaryKey = "primarykeyname";

  public $timestamps = false;  //para que no trabaje con los campos fecha 

  public function sePuedeEliminar(): bool
  {
    return true;
  }
}
