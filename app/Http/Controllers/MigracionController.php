<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Migracion;
use App\Models\ParametroSistema;
use App\Services\GitService;
use App\Utils\FechaHora;
use App\Utils\RespuestaAPI;
use DateTime;
use DateTimeZone;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Input\StringInput;
use Symfony\Component\Console\Output\BufferedOutput;
use Phinx\Console\PhinxApplication;
use RuntimeException;

class MigracionController extends Controller
{

  private function getMigrationFiles()
  {

    $proy_path = env('PROYECT_FOLDER');
    $migraciones_folder = $proy_path . "/database/phinx/migrations";

    $listaMigraciones_files = scandir($migraciones_folder);

    $array_final = [];
    foreach ($listaMigraciones_files as $filename) {
      if ($filename != "schema.php" && $filename != ".." && $filename != ".") {

        $version = substr($filename, 0, 14);

        $array_final[] = [
          'filename' => $filename,
          'version' => $version
        ];
      }
    }

    $array_final  = array_reverse($array_final);

    return $array_final;
  }


  public function listar_migraciones()
  {


    $listaMigraciones_files = $this->getMigrationFiles();
    $migrationList = [];
    foreach ($listaMigraciones_files as $migracion_file) {

      $migracion_db = Migracion::find($migracion_file['version']);
      if ($migracion_db) {
        $migracion_file['migration_db'] = $migracion_db;
        $migracion_file['finded'] = true;
      } else {
        $migracion_file['migration_db'] = $migracion_db;
        $migracion_file['finded'] = false;
      }
      $migrationList[] = $migracion_file;
    }




    return view('admin_panel.migracion.listar', compact('migrationList'));
  }




  public function inv_listar_migraciones()
  {


    //$listaMigraciones_db = Migracion::All();
    $listaMigraciones_files = $this->getMigrationFiles();
    $migrationList = [];
    foreach ($listaMigraciones_files as $migracion_file) {

      $migracion_db = Migracion::find($migracion_file['version']);
      if ($migracion_db) {
        $migracion_file['migration_db'] = $migracion_db;
        $migracion_file['finded'] = true;
      } else {
        $migracion_file['migration_db'] = $migracion_db;
        $migracion_file['finded'] = false;
      }
      $migrationList[] = $migracion_file;
    }



    return view('admin_panel.migracion.inv_listar', compact('migrationList'));
  }





  public function correr_migraciones()
  {
    try {
      $output = new BufferedOutput();


      $phinx = new PhinxApplication();
      $command = $phinx->find('migrate');

      $arguments = [
        'command'         => 'migrate',
        //'--environment'   => 'production',
        '--configuration' => '../phinx.php'
      ];

      $input = new ArrayInput($arguments);
      $command->run($input, $output);
      $log = $output->fetch();

      return RespuestaAPI::respuestaDatosOk("Migraciones ejecutadas correctamente.", $log);
    } catch (\Throwable $th) {
      return RespuestaApi::respuestaDatosError("Error $th");
    }
  }


  public function get_actual_commit()
  {
    return GitService::getCommitInfo();
  }
}
