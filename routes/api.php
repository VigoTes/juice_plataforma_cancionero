<?php

use App\Http\Controllers\AdminPanelController;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/* para definir dominios que se pueden conectar a nuestra API desde frontend, ir al archivo config/cors.php */

Route::post('/login', [AuthController::class, 'api_login'])->name('api.login');

/* API DE DESPLIEGUE */
Route::post('/actualizar_estado_deploy', [AdminPanelController::class, 'actualizar_estado_deploy']);
Route::get('/get_estado_deploy', [AdminPanelController::class, 'get_estado_deploy']);



