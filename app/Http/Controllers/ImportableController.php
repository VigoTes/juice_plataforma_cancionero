<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\ErrorSistema;
use App\Utils\FechaHelper;
use App\Utils\RespuestaAPI;

class ImportableController extends Controller
{
  public function leer_excel(Request $request)
  {
    try {
      $archivo = $request->file('archivo');
      $fila_primer_dato = $request->input('fila_primer_dato');

      // Array campos que que viene desde el frontend
      $campos = json_decode($request->input('campos'), true);
      $campos_fecha = json_decode($request->input('campos_fecha', '[]'), true);

      if (!$archivo) {
        return RespuestaAPI::respuestaError("No se subió ningún archivo");
      }

      $array = Excel::toArray([], $archivo);
      $filas_primera_hoja = $array[0]; // Tomar primera hoja

      $result = [];
      $fila_excel = 1;

      foreach ($filas_primera_hoja as $fila) {
        if ($fila_excel >= $fila_primer_dato) {
          $datos_fila = [];
          $fila_vacia = false;

          // Mapear las columnas del Excel con los campos
          foreach ($campos as $index => $campo) {
            $valor = $fila[$index] ?? null;

            if ($valor !== null && in_array($campo, $campos_fecha)) {
              $valor = FechaHelper::convertirFechaExcelASQL($valor);
            }

            $datos_fila[$campo] = $valor;

            if ($valor == null && $valor == "") {
              $fila_vacia = true;
            }
          }

          // Si la fila no está vacía, se agrega al JSON
          if (!$fila_vacia) {
            $result[] = $datos_fila;
          }
        }
        $fila_excel++;
      }

      return RespuestaAPI::respuestaDatosOk("Excel leído correctamente.", $result);
    } catch (\Throwable $th) {
      $msj = ErrorSistema::RegistrarErrorObtenerMensaje($th);
      return RespuestaAPI::respuestaError($msj);
    }
  }

}
