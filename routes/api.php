<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\procesos\procesosController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AsesoresController;
use App\Http\Controllers\HorarioAsesorController;
use App\Http\Controllers\MateriaAsesorController;


Route::resource('asesores', AsesoresController::class);
Route::resource('asesores.horarios', HorarioAsesorController::class) ->middleware('auth:sanctum');
Route::resource('asesores.materias', MateriaAsesorController::class) ->middleware('auth:sanctum');
Route::post('/login',[LoginController::class,'authenticate'])->name('Login');

Route::post('/logout',[LoginController::class,'logout'])->name('logout');


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/usuarios', [ProcesosController::class, 'RegistrarUsuario']);

Route::get('/materias-aprobadas', [AsesoresController::class, 'materiasAprobadas']);

Route::post('/RegistrarHorariosAsesor', [ProcesosController::class, 'RegistrarHorarioAsesor'])->middleware('auth:sanctum');

Route::post('/RegistrarSolicitarAsesoria', [ProcesosController::class, 'RegistrarSolicitarAsesoria'])->middleware('auth:sanctum');
Route::post('/ConfirmarSolicitudAsesoria', [ProcesosController::class, 'ConfirmarSolicitudAsesoria'])->middleware('auth:sanctum');
