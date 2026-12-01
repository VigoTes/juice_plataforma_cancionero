<?php

use App\Http\Controllers\AdminPanelController;
use App\Http\Controllers\ArchivoGeneralController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CronController;
use App\Http\Controllers\CssController;
use App\Http\Controllers\ImportableController;
use App\Http\Controllers\NotificacionController;
use App\Http\Controllers\OperacionLogController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\UsuarioController;
use App\Http\Middleware\RegistroFiltrosUsuario;
use App\Http\Middleware\RegistroVisita;
use App\Http\Middleware\ValidarSesionAdmin;
use App\Routers\RouterAdminSistema;
use App\Routers\RouterCarousel;
use App\Routers\RouterEntrada;
use App\Routers\RouterRol;
use App\Routers\RouterSeccionHero;
use App\Routers\RouterUsuario;
use Illuminate\Support\Facades\Route;

Route::get('/css/componentes', [CssController::class, 'get_css']);
Route::get('/js/componentes', [CssController::class, 'get_js']);

Route::get('/probandoCosas', function () {});
Route::get('/test_bd', function () {});

Route::get('/perfil/foto_perfil/{codUsuario}', [UsuarioController::class, 'ver_foto_perfil'])->name('perfil.ver_foto_perfil');

Route::get('/admin/login', [AuthController::class, 'ver_login'])->name('user.ver_login');
Route::post('/admin/ingresar', [AuthController::class, 'logearse'])->name('user.logearse');
Route::get('/admin/cerrar_sesion', [AuthController::class, 'cerrar_sesion'])->name('user.cerrar_sesion');

Route::get('/admin', [AuthController::class, 'home'])->name('user.home');

Route::get('/Error', [UsuarioController::class, 'ver'])->name('error');

Route::get('/archivo_general/inv_ver/{secret_code}', [ArchivoGeneralController::class, 'inv_ver'])->name('archivo_general.inv_ver');
Route::get('/archivo_general/pdf/{secret_code}/{nombreaparente}', [ArchivoGeneralController::class, 'ver_archivo_pdf']);
Route::get('/archivo_general/img/{secret_code}', [ArchivoGeneralController::class, 'get_image_file'])->name('archivo_general.img');
Route::get('/archivo_general/descargar/{secret_code}', [ArchivoGeneralController::class, 'descargar_archivo'])->name('archivo_general.descargar');

Route::middleware([ValidarSesionAdmin::class])->group(function () {

  Route::prefix('admin')->group(function () {

    Route::middleware([RegistroVisita::class])->group(
      function () {

        RouterRol::RegisterRoutes();
        RouterUsuario::RegisterRoutes();
        RouterEntrada::RegisterRoutes();
        RouterCarousel::RegisterRoutes();
        RouterSeccionHero::RegisterRoutes();

        Route::get('/no_autorizado', [AuthController::class, 'no_autorizado'])->name('no_autorizado');

        /* PREVISUALIZACION EN SISTEMA DE ARCHIVO GENERAL */
        Route::get('/archivo_general/inv_ver/{secret_code}', [ArchivoGeneralController::class, 'inv_ver']);
        Route::get('/archivo_general/descargar/{secret_code}', [ArchivoGeneralController::class, 'descargar_archivo']);

        Route::post('/archivo_general/cargar_unico', [ArchivoGeneralController::class, 'cargar_unico'])->name('archivo_general.cargar_unico');
        Route::post('/archivo_general/cargar_multiple', [ArchivoGeneralController::class, 'cargar_multiple'])->name('archivo_general.cargar_multiple');


        Route::get('/archivo_general/listar', [ArchivoGeneralController::class, 'listar'])->name('archivo_general.listar')->middleware(RegistroFiltrosUsuario::class);
        Route::get('/archivo_general/descargar_todos_zip', [ArchivoGeneralController::class, 'descargar_todos_zip'])->name('archivo_general.descargar_todos_zip');

        /* operacion log */
        Route::get('/operacion_log/inv_listar/{table}/{entity_id}', [OperacionLogController::class, 'inv_listar'])->name('operacion_log.inv_listar');


        /**PUEDE HACER EL EMPLEADO */

        Route::get('/perfil/mis_datos', [UsuarioController::class, 'ver_mis_datos'])->name('perfil.ver_mis_datos');



        Route::get('/notificaciones/pendientes', [NotificacionController::class, 'ver_mis_notificaciones_pendientes'])->name('notificaciones.pendientes');
        Route::get('/notificaciones/vistas', [NotificacionController::class, 'ver_mis_notificaciones_vistas'])->name('notificaciones.vistas');

        Route::get('/notificaciones/revisar/{codNotificacion}', [NotificacionController::class, 'revisar'])->name('notificaciones.revisar');

        Route::post('/notificaciones/marcar_como_vistas', [NotificacionController::class, 'marcar_como_vistas'])->name('notificaciones.marcar_como_vistas');
        Route::post('/notificaciones/marcar_como_pendientes', [NotificacionController::class, 'marcar_como_pendientes'])->name('notificaciones.marcar_como_pendientes');




        Route::get('/notificaciones/inv', [NotificacionController::class, 'inv_listar_mis_notificaciones'])->name('notificaciones.Inv');

        Route::post('/actualizar_estado_menu', [UsuarioController::class, 'actualizar_estado_menu'])->name('actualizar_estado_menu');





        Route::post('/perfil/actualizar_mi_foto', [UsuarioController::class, 'actualizar_foto_perfil'])->name('perfil.actualizar_mi_foto');

        Route::post('/perfil/actualizar_mis_datos', [UsuarioController::class, 'actualizar_mis_datos'])->name('perfil.actualizar_mis_datos');

        Route::get('/perfil/preferencias', [UsuarioController::class, 'ver_preferencias'])->name('perfil.preferencias.ver');
        Route::post('/perfil/preferencias/actualizar', [UsuarioController::class, 'actualizar_preferencias'])->name('perfil.preferencias.actualizar');

        Route::post('/actualizar_estado_sidebar', [UsuarioController::class, 'actualizar_estado_sidebar'])->name('actualizar_estado_sidebar');


        Route::post('/leer_excel', [ImportableController::class, 'leer_excel'])->name('leer_excel');


        RouterAdminSistema::RegisterRoutes();
      }
    ); //fin de middleware validar sesion

  });
});
Route::get("/execute_cron/{cron_code}", [CronController::class, 'execute_cron']);

// Sitio público PRANI: cuatro páginas de navegación.
Route::get('/', [PublicController::class, 'home'])->name('public.home');
Route::get('/prani', [PublicController::class, 'prani'])->name('public.prani');
Route::get('/seleccion-oficial', [PublicController::class, 'seleccionOficial'])->name('public.seleccion_oficial');
Route::get('/ediciones', [PublicController::class, 'ediciones'])->name('public.ediciones');

// SEO: mapa del sitio para buscadores (robots.txt es estático en public/).
Route::get('/sitemap.xml', [PublicController::class, 'sitemap']);
