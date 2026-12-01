<?php

namespace App\Routers;

use App\Http\Controllers\AdminPanelController;
use App\Http\Controllers\CronController;
use App\Http\Controllers\ErrorSistemaController;
use App\Http\Controllers\JobsController;
use App\Http\Controllers\LogeoHistorialController;
use App\Http\Controllers\MigracionController;
use App\Http\Controllers\ParametroSistemaController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\RequestLogController;

use App\Http\Controllers\VerificadorIntegridadController;
use App\Http\Middleware\RegistroFiltrosUsuario;
use App\Http\Middleware\ValidarSesion;
use App\Http\Middleware\ValidarSesionGestorSistema;
use Illuminate\Support\Facades\Route;

class RouterAdminSistema implements ModuleRouterInterface
{

  public static function RegisterRoutes()
  {
    Route::middleware([ValidarSesionGestorSistema::class])->group(
      function () {

        Route::get('/admin_panel/crons', [CronController::class, 'ver_horario'])->name('admin_panel.crons');
        Route::get('/ejecucion_cron/inv_form/{codEjecucion}', [CronController::class, 'inv_form']);
        Route::get('/ejecucion_cron/inv_ejecuciones/{fecha_sql}', [CronController::class, 'inv_ejecuciones']);

        /* VISITAS PAGINA*/
        Route::get('/request_log/listar', [RequestLogController::class, 'listar'])->name('request_log.listar')->middleware(RegistroFiltrosUsuario::class);
        Route::get('/request_log/eliminar/{codRequest}', [RequestLogController::class, 'eliminar']);

        Route::get('/admin_panel/ver', [AdminPanelController::class, 'ver_panel'])->name('admin_panel_ver_panel');
        Route::get('/admin_panel/ver_php_info', [AdminPanelController::class, 'ver_php_info'])->name('admin_panel.ver_php_info');

        Route::get('/admin_panel/get_log/{filename}', [AdminPanelController::class, 'get_log'])->name('admin_panel.get_log');
        Route::get('/admin_panel/delete_log/{filename}', [AdminPanelController::class, 'delete_log'])->name('admin_panel.delete_log');
        Route::get('/admin_panel/analizar_laravel_log', [AdminPanelController::class, 'analizar_laravel_log'])->name('admin_panel.analizar_laravel_log');

        Route::get('/admin_panel/verificador_integridad', [VerificadorIntegridadController::class, 'index'])->name('admin_panel.verificador_integridad');
        Route::post('/admin_panel/verificar', [VerificadorIntegridadController::class, 'verificarIntegridad'])->name('admin_panel.verificar');

        Route::get('/admin_panel/get_peso_total', [AdminPanelController::class, 'get_peso_total'])->name('admin_panel.get_peso_total');


        /* *********************** MODULO DE JOBS ************************ */
        /* *********************** MODULO DE JOBS ************************ */
        /* *********************** MODULO DE JOBS ************************ */
        /* *********************** MODULO DE JOBS ************************ */
        /* *********************** MODULO DE JOBS ************************ */
        /* *********************** MODULO DE JOBS ************************ */
        /* *********************** MODULO DE JOBS ************************ */
        /* *********************** MODULO DE JOBS ************************ */
        /* *********************** MODULO DE JOBS ************************ */
        /* *********************** MODULO DE JOBS ************************ */
        /* *********************** MODULO DE JOBS ************************ */

        Route::get('/jobs/listar', [JobsController::class, 'listar'])->name('jobs.listar')->middleware(RegistroFiltrosUsuario::class);
        Route::get('/jobs/crear', [JobsController::class, 'crear'])->name('jobs.crear');
        Route::post('/jobs/guardar_actualizar', [JobsController::class, 'guardar_actualizar'])->name('jobs.guardar_actualizar');


        Route::get('/jobs/{codJob}/run_job', [JobsController::class, 'run_job'])->name('jobs.run_job');
        Route::get('/jobs/{codJob}/unrun_job', [JobsController::class, 'unrun_job'])->name('jobs.unrun_job');


        Route::get('/jobs/{codJob}/eliminar', [JobsController::class, 'eliminar'])->name('jobs.eliminar');

        /* *********************** MODULO DE MIGRACIONES ************************ */
        /* *********************** MODULO DE MIGRACIONES ************************ */
        /* *********************** MODULO DE MIGRACIONES ************************ */
        /* *********************** MODULO DE MIGRACIONES ************************ */
        /* *********************** MODULO DE MIGRACIONES ************************ */
        Route::get('/migraciones/listar', [MigracionController::class, 'listar_migraciones'])->name('migraciones.listar')->middleware(RegistroFiltrosUsuario::class);
        Route::get('/migraciones/inv_listar_migraciones', [MigracionController::class, 'inv_listar_migraciones'])->name('migraciones.inv_listar');
        Route::get('/migraciones/get_actual_commit', [MigracionController::class, 'get_actual_commit'])->name('migraciones.get_actual_commit');


        /* Modulo de modificaciones de la bd */



        Route::get('/db/correr_migraciones', [MigracionController::class, 'correr_migraciones'])->name('db.correr_migraciones');


        /* ********************** PROCESAMIENTO DEL PADRON RUC ********************* */
        /* ********************** PROCESAMIENTO DEL PADRON RUC ********************* */
        /* ********************** PROCESAMIENTO DEL PADRON RUC ********************* */
        /* ********************** PROCESAMIENTO DEL PADRON RUC ********************* */
        /* ********************** PROCESAMIENTO DEL PADRON RUC ********************* */
        /* ********************** PROCESAMIENTO DEL PADRON RUC ********************* */
        /* ********************** PROCESAMIENTO DEL PADRON RUC ********************* */
        /* ********************** PROCESAMIENTO DEL PADRON RUC ********************* */
        /* estas funciones seran llamadas por crons */


        /* MODULO DE PARAMETROS DEL SISTEMA */


        Route::get('/parametro_sistema/listar', [ParametroSistemaController::class, 'listar'])->name('parametro_sistema.listar')->middleware(RegistroFiltrosUsuario::class);

        Route::get('/parametro_sistema/inv/listar', [ParametroSistemaController::class, 'inv_listado'])->name('parametro_sistema.inv_listar');

        Route::post('/parametro_sistema/guardar_y_actualizar', [ParametroSistemaController::class, 'guardar_y_actualizar'])->name('parametro_sistema.guardar_y_actualizar');
        Route::get('/parametro_sistema/eliminar/{codigo}', [ParametroSistemaController::class, 'eliminar'])->name('parametro_sistema.eliminar');


        Route::get('/parametro_sistema/inv_form/{codigo}', [ParametroSistemaController::class, 'inv_form'])->name('parametro_sistema.inv_form');
        Route::get('/parametro_sistema/generar_faltantes', [ParametroSistemaController::class, 'generar_faltantes'])->name('parametro_sistema.generar_faltantes');




        /* -----------------------------------------MODULO HISTORIAL DE ERRORES-------------------------- */

        //listar errores
        Route::get('/error_sistema', [ErrorSistemaController::class, 'listar'])->name('error_sistema.listar')->middleware(RegistroFiltrosUsuario::class);
        Route::get('/error_sistema/cambiar_estado/{codError}', [ErrorSistemaController::class, 'cambiar_estado'])->name('error_sistema.actualizar_estado');
        Route::get('/error_sistema/ver/{id}', [ErrorSistemaController::class, 'ver'])->name('error_sistema.ver');
        Route::post('/error_sistema/guardar_razon_solucion', [ErrorSistemaController::class, 'guardar_razon_solucion'])->name('error_sistema.guardar_razon_solucion');


        /* -----------------------------------------MODULO HISTORIAL DE LOGEOS-------------------------- */

        //listar logeos
        Route::get('/logeo_historial', [LogeoHistorialController::class, 'listar'])->name('logeo_historial.listar')->middleware(RegistroFiltrosUsuario::class);
      }
    );
  }
}
