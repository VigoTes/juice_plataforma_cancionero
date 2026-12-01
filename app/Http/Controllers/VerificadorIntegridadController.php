<?php

namespace App\Http\Controllers;

use App\Utils\Debug;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VerificadorIntegridadController extends Controller
{
  public function index()
  {
    return view('admin_panel.VerificarIntegridad');
  }

  public function verificarIntegridad()
  {
    $relaciones = $this->getAllRelacionesFk();

    $relacionesRotas = [];

    foreach ($relaciones as $relacion) {
      $registrosRotos = $this->verificarRelacionRota(
        $relacion['hija_tabla'],
        $relacion['hija_columna'],
        $relacion['padre_tabla'],
        $relacion['padre_columna']
      );

      if (!empty($registrosRotos)) {
        $relacionesRotas[] = [
          'relacion' => $relacion,
          'registros' => $registrosRotos,
        ];
      }
    }

    return view('admin_panel.VerificarIntegridad', ['relacionesRotas' => $relacionesRotas]);
  }

  /**
   * Función 1: Verifica si una relación específica tiene elementos rotos.
   * Recibe los nombres de las tablas y columnas y retorna los registros hijos que no tienen un padre correspondiente.
   *
   * @param string $tablaHija
   * @param string $columnaHija
   * @param string $tablaPadre
   * @param string $columnaPadre
   * @return array
   */
  private function verificarRelacionRota(string $tablaHija, string $columnaHija, string $tablaPadre, string $columnaPadre): array
  {
    $registrosRotos = DB::table($tablaHija . ' as hijo')
      ->leftJoin($tablaPadre . ' as padre', 'hijo.' . $columnaHija, '=', 'padre.' . $columnaPadre)
      ->whereNull('padre.' . $columnaPadre)
      ->whereNotNull('hijo.' . $columnaHija) // Ignorar si la FK es null
      ->select('hijo.*')
      ->get()
      ->toArray();

    return json_decode(json_encode($registrosRotos), true);
  }

  /**
   * Función 2: Obtiene todas las relaciones de Clave Foránea (FK) de la base de datos.
   * Retorna un array donde cada elemento contiene los 4 valores que definen una relación.
   *
   * @return array
   */
  private function getAllRelacionesFk(): array
  {

    $database_name = env('DB_DATABASE');
    $consulta =
      "SELECT
                kcu.table_name AS hija_tabla,
                kcu.column_name AS hija_columna,
                kcu.referenced_table_name AS padre_tabla,
                kcu.referenced_column_name AS padre_columna
            FROM
                information_schema.key_column_usage AS kcu
            WHERE
                kcu.table_schema = '$database_name'
                AND kcu.referenced_table_name IS NOT NULL
            ORDER BY
                kcu.table_name,
                kcu.column_name;
        ";

    $relaciones = DB::select($consulta);

    return json_decode(json_encode($relaciones), true);
  }
}
