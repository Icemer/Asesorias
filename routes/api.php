<?php
use App\Http\Controllers\reportes\MateriasReportesController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\procesos\procesosController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AsesoresController;
use App\Http\Controllers\procesos\HorariosProcesosController;
use App\Http\Controllers\procesos\asesoradosProcesosController;
use App\Http\Controllers\MateriaAsesorController;
use App\Http\Controllers\NotificacionController;
use App\Http\Controllers\reportes\HorarioReportesController;
use App\Http\Controllers\reportes\AsesoresReportesController;
use App\Http\Controllers\reportes\asesoradoReportesController;
use App\Http\Controllers\reportes\SolicitudesReportesController;
use App\Http\Controllers\reportes\AsesoriasReportesController;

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
Route::post('/CancelarSolicitudAsesoria', [ProcesosController::class, 'CancelarSolicitudAsesoria'])->middleware('auth:sanctum');
Route::post('/CancelarAsesoria', [ProcesosController::class, 'CancelarAsesoria'])->middleware('auth:sanctum');

Route::post('/CalificarAsesor', [ProcesosController::class, 'CalificarAsesor'])->middleware('auth:sanctum');
Route::post('/CalificarAsesorado', [ProcesosController::class, 'CalificarAsesorado'])->middleware('auth:sanctum');
Route::post('/CalificarAsesoria', [ProcesosController::class, 'CalificarAsesoria'])->middleware('auth:sanctum');

Route::delete('/EliminarHorario/{IdHorario}',[HorariosProcesosController::class,'EliminarHorario'])->middleware('auth:sanctum');

Route::get('/VerMateriasAsesor/{IdAsesor}/materias',[AsesoresReportesController::class,'VerMateriasAsesor'])->middleware('auth:sanctum');

Route::get('/VerHorariosAsesor/{IdAsesor}/horarios',[AsesoresReportesController::class,'VerHorariosAsesor'])->middleware('auth:sanctum');

Route::get('/VerSolicitudesAsesor',[AsesoresReportesController::class,'VerSolicitudesAsesor'])->middleware('auth:sanctum');

Route::get('/VerHistorialAsesorias',[AsesoresReportesController::class,'VerHistorialAsesorias'])->middleware('auth:sanctum');

Route::post('/AgregarAsesorFavorito',[asesoradosProcesosController::class,'AgregarUsuarioFavorito'])->middleware('auth:sanctum');
Route::delete('/EliminarAsesorFavorito/{asesor}', [AsesoradosProcesosController::class, 'eliminarFavorito'])->middleware('auth:sanctum');
Route::get('/VerAsesoresFavoritos',[asesoradoReportesController::class,'VerAsesoresFavoritos'])->middleware('auth:sanctum');

Route::get('/VerAsesoresPorCarrera/{IdCarrera}',[AsesoresReportesController::class,'VerAsesoresPorCarrera'])->middleware('auth:sanctum');
Route::get('/VerAsesoresPorMateria/{IdMateria}',[AsesoresReportesController::class,'VerAsesoresPorMateria'])->middleware('auth:sanctum');
Route::get('/VerAsesoresPorHorario/{HoraInicial}/{HoraFinal}',[AsesoresReportesController::class,'VerAsesoresPorHorario'])->middleware('auth:sanctum');

Route::get('/VerSolicitudes/{IdAlumno}/{TipoUsuario}',[SolicitudesReportesController::class,'VerSolicitudes'])->middleware('auth:sanctum');
Route::get('/VerSolicitudesPorDia/{IdAlumno}/{TipoUsuario}/{Dia}',[SolicitudesReportesController::class,'VerSolicitudesPorDia'])->middleware('auth:sanctum');
Route::get('/VerSolicitudesPorMateria/{IdAlumno}/{TipoUsuario}/{IdMateria}',[SolicitudesReportesController::class,'VerSolicitudesPorMateria'])->middleware('auth:sanctum');
Route::get('/VerSolicitudesPorModalidad/{IdAlumno}/{TipoUsuario}/{Modalidad}',[SolicitudesReportesController::class,'VerSolicitudesPorModalidad'])->middleware('auth:sanctum');
Route::get('/VerSolicitudesPorHorario/{IdAlumno}/{TipoUsuario}/{HoraInicial}/{HoraFinal}',[SolicitudesReportesController::class,'VerSolicitudesPorHorario'])->middleware('auth:sanctum');
Route::get('/VerSolicitudesPorEstado/{IdAlumno}/{TipoUsuario}/{Estado}',[SolicitudesReportesController::class,'VerSolicitudesPorEstado'])->middleware('auth:sanctum');

Route::get('/VerAsesorias/{IdAlumno}/{TipoUsuario}',[AsesoriasReportesController::class,'VerAsesorias'])->middleware('auth:sanctum');
Route::get('/VerAsesoriasPorDia/{IdAlumno}/{TipoUsuario}/{Dia}',[AsesoriasReportesController::class,'VerAsesoriasPorDia'])->middleware('auth:sanctum');
Route::get('/VerAsesoriasPorMateria/{IdAlumno}/{TipoUsuario}/{IdMateria}',[AsesoriasReportesController::class,'VerAsesoriasPorMateria'])->middleware('auth:sanctum');
Route::get('/VerAsesoriasPorModalidad/{IdAlumno}/{TipoUsuario}/{Modalidad}',[AsesoriasReportesController::class,'VerAsesoriasPorModalidad'])->middleware('auth:sanctum');
Route::get('/VerAsesoriasPorHorario/{IdAlumno}/{TipoUsuario}/{HoraInicial}/{HoraFinal}',[AsesoriasReportesController::class,'VerAsesoriasPorHorario'])->middleware('auth:sanctum');
Route::get('/VerAsesoriasPorEstado/{IdAlumno}/{TipoUsuario}/{Estado}',[AsesoriasReportesController::class,'VerAsesoriasPorEstado'])->middleware('auth:sanctum');
Route::get('/VerAsesoriasPorEstadoEvidencia/{IdAlumno}/{TipoUsuario}/{Estado}',[AsesoriasReportesController::class,'VerAsesoriasPorEstadoEvidencia'])->middleware('auth:sanctum');
Route::get('/VerAsesoriasPorCarrera/{Carrera}',[AsesoriasReportesController::class,'VerAsesoriasPorCarrera'])->middleware('auth:sanctum');

Route::post('/SubirEvidencia', [ProcesosController::class, 'SubirEvidencia'])->middleware('auth:sanctum');
Route::post('/ConfirmarEvidencia', [ProcesosController::class, 'ConfirmarEvidencia'])->middleware('auth:sanctum');

Route::get('/notificaciones', [NotificacionController::class, 'index'])->middleware('auth:sanctum');
Route::post('/notificaciones/marcar-todas', [NotificacionController::class, 'marcarLeidas'])->middleware('auth:sanctum');

