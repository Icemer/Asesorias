<?php
use App\Http\Controllers\reportes\MateriasReportesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\procesos\procesosController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AsesoresController;
use App\Http\Controllers\procesos\HorariosProcesosController;
use App\Http\Controllers\MateriaAsesorController;
use App\Http\Controllers\reportes\HorarioReportesController;

Route::resource('asesores', AsesoresController::class);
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

Route::delete('/EliminarHorario/{IdHorario}',[HorariosProcesosController::class,'EliminarHorario'])->middleware('auth:sanctum');

Route::get('/VerMateriasAsesor/{IdAsesor}/materias',[MateriasReportesController::class,'VerMateriasAsesor'])->middleware('auth:sanctum');

Route::get('/VerHorariosAsesor/{IdAsesor}/horarios',[HorarioReportesController::class,'VerHorariosAsesor'])->middleware('auth:sanctum');