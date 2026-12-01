<?php

namespace App\Models;


use Illuminate\Support\Facades\Auth;


use Illuminate\Database\Eloquent\Collection;
use App\Models\User;
use App\Utils\Debug;
use App\Utils\FechaHelper;
use Exception;


//START MODEL_HELPER
/**
 *  
 */
//END MODEL_HELPER

class modelname extends MaracModel
{
  public $table = "tablename";
  protected $primaryKey = "primarykeyname";

  public $timestamps = false;  //para que no trabaje con los campos fecha


  public function setDataFromRequest($request)
  {
    {validaciones_modelo_generado}
  }

  {metodos_fecha_generado}
  
}
