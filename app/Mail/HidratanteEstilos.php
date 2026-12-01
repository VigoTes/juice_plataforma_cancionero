<?php

namespace App\Mail;

use App\Models\Configuracion;
use App\Utils\Debug;
use App\Models\Entrada;
use App\Models\IntencionCompra;
use App\Models\ParametroSistema;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class HidratanteEstilos
{


  const RegexClass = "/\.\w+\s\{[\sA-Z\da-z\n\;\-\:\#\%]+\}/";
  /* 
    Agarra un documento html que está almacenado como string, y lee todas las clases declaradas dentro de 
    <style>
      .titulo{
        background-color:red;
      }
    </style>
    Luego hace un replace de todas las ocurrencias de class="nombre" y las remplaza con style="background-color:red;"

    */


  public static function hidratar($html)
  {

    //primero leemos todas las clases declaradas, las almacenamos en un array donde la key es el nombre de la clase y el contenido son los estilos
    preg_match_all(static::RegexClass, $html, $matches, PREG_UNMATCHED_AS_NULL);
    $clases = $matches[0];
    $clases_procesadas = [];
    foreach ($clases as $clase) {
      $clase = str_replace("  ", " ", $clase);
      $clase = str_replace("\r\n", "", $clase);
      $clases_procesadas[] = $clase;
    }




    $RegexClassname = "/\.\w+\s\{/";
    $RegexClasscontent = "/\{[\sA-Z\da-z\n\;\-\:\#\%]+\}/";

    //$lineaclase contiene         .holasi{background-color:red;color:blue;}
    foreach ($clases_procesadas as $lineaclase) {
      preg_match_all($RegexClassname, $lineaclase, $classname_array, PREG_UNMATCHED_AS_NULL);

      //primero obtenemos el classname (en el ejemplo seria "holasi")
      $classname = $classname_array[0][0];
      $classname = trim($classname, '.');
      $classname = trim($classname, '{');
      $classname = trim($classname);



      //ahora obtenemos los estilos definidos en esa clase (en el ejemplo sería "background-color:red;color:blue;" SIN LAS LLAVES)
      preg_match_all($RegexClasscontent, $lineaclase, $class_content_array, PREG_UNMATCHED_AS_NULL);
      $classcontent = $class_content_array[0][0];
      $classcontent = trim($classcontent, '{');
      $classcontent = trim($classcontent, '}');

      //finalmente hacemos el replace

      $html = str_replace("class=\"$classname\"", "style=\"$classcontent\"", $html);
    }
    return $html;
  }
}
