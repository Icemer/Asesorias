<?php

namespace App\Http\Controllers\procesos;

use App\Http\Requests\RegistroUsuarioRequest;
use App\Http\Requests\RegistrarHorarioAsesorRequest;
use App\Http\Requests\RegistrarSolicitarAsesoriaRequest;
use App\Http\Requests\ConfirmarSolicitudAsesoriaRequest;
use App\Http\Requests\CancelarSolicitudAsesoriaRequest;
use App\Http\Requests\CancelarAsesoriaRequest;
use App\Http\Requests\CalificarAsesorRequest;
use App\Http\Requests\CalificarAsesoradoRequest;
use App\Http\Requests\CalificarAsesoriaRequest;
use App\Http\Requests\ConfirmarEvidenciaRequest;
use App\Http\Requests\SubirEvidenciaRequest;
use App\Models\User;
use App\Models\Alumnos;
use App\Models\Asesores;
use App\Models\Asesorados;
use App\Models\HorariosAsesor;
use App\Models\SolicitudesAsesoria;
use App\Models\Materias;
use App\Models\Asesorias;
use App\Models\Carreras;
use App\Models\MotivosCancelacionSolicitudAsesoria;
use App\Models\MotivosCancelacionAsesoria;
use App\Notifications\SolicitudAsesoriaRecibida;
use App\Notifications\AsesoriaCancelada;
use App\Notifications\AsesoriaConfirmada;
use Illuminate\Support\Facades\Notification;
use App\Models\MateriasAsesor;
use App\Traits\NombreCompletoTrait;
use App\Traits\CrearUsuarioTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Notifications\RegistroExitoso;

use Illuminate\Support\Facades\Storage; //Para guardar la Evidencia


use Carbon\Carbon; //Para unir la fecha y la hora

use App\Http\Controllers\Controller;

class ProcesosController extends Controller
{
    //Procesos de Registros ----------------------------------------------------------------------------------------------------------------------------------
    use NombreCompletoTrait;
    private function buscarAlumno($NoCuenta)
    {
        // Buscar al alumno por número de cuenta
        $alumno = Alumnos::where('NoCuenta', $NoCuenta)->first();

        if (!$alumno) {
            abort(404,'Alumno no encontrado en la base de datos');
        }
        return $alumno;
    }
    
    public function RegistrarUsuario(RegistroUsuarioRequest $request)
    {
        try {
            //Se inicia una transaccion donde tiene que completarse todo para que los cambios se guarden en la base de datos, si algo falla no hay cambios
            DB::beginTransaction();

            // Buscar al alumno por número de cuenta
            $alumno = $this->buscarAlumno($request->no_cuenta);

            // Construir nombre completo
            $nombreCompleto = $this->construirNombreCompleto($alumno);
            // Crear usuario
            $user = User::create([
                'name' => $nombreCompleto,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'Usuario' => $request->no_cuenta,
                'TipoUsuario' => "A"
            ]);

            // Registrar como asesor o asesorado
            if ($request->boolean('asesor')) {
                /*
                $TipoUsuario = "Asesor";

                $user = $this->CrearUsuarioTrait($request,$nombreCompleto,$TipoUsuario);
                */
                // Crear al asesor y obtener el ID
                $asesor = Asesores::create([
                    'NoCuenta' => $request->no_cuenta,
                    'Nombre' => $nombreCompleto,
                    'Semestre' => $alumno->Semestre,
                    'IdCarrera' => $alumno->IdCarrera
                ]);
            // Guardar materias seleccionadas si existen
            if ($request->has('materias') && is_array($request->materias)) {
                foreach ($request->materias as $idMateria) {
                    DB::table('materias_asesor')->insert([
                        'IdAsesor' => $asesor->IdAsesor,
                        'IdMateria' => $idMateria
            ]);
                }
            }
            } elseif ($request->boolean('asesorado')) {

                Asesorados::create([
                    'NoCuenta' => $request->no_cuenta,
                    'Nombre' => $nombreCompleto,
                    'Semestre' => $alumno->Semestre,
                    'IdCarrera' => $alumno->IdCarrera
                ]);
            }
            //Se hacen los cambios en la BD
            DB::commit();
            $user->notify(new RegistroExitoso());
            return response()->json([
                'mensaje' => 'Usuario registrado exitosamente.',
                'usuario' => $user
            ], 201);
            
            //Si hay alguna excepcion se hace rollBack
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Error al registrar el usuario.',
                'detalles' => $e->getMessage()
            ], 500);
        }
    }

    //Procesos Horarios Asesor ----------------------------------------------------------------------------------------------------------------------------------
    public function RegistrarHorarioAsesor(RegistrarHorarioAsesorRequest $request)
    {
        
        try {
            //Se inicia una transaccion donde tiene que completarse todo para que los cambios se guarden en la base de datos, si algo falla no hay cambios
            DB::beginTransaction();

            //Buscamos el NoCuenta para traer el IdAsesor
            $NoCuenta = Auth::user()->Usuario;

            $Asesor = Asesores::where('NoCuenta', $NoCuenta)->first();
            $IdAsesor = $Asesor->IdAsesor;

            // Crear Horario Asesor
            $HorarioAsesor = HorariosAsesor::create([
                'IdAsesor' => $IdAsesor,
                'HoraInicial' => $request->HoraInicial,
                'HoraFinal' => $request->HoraFinal,
            ]);

            //Se hacen los cambios en la BD
            DB::commit();

            return response()->json([
                'mensaje' => 'Horario registrado exitosamente.',
                'Horario' => $HorarioAsesor
            ], 201);
            //Si hay alguna excepcion se hace rollBack
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Error al registrar el horario.',
                'detalles' => $e->getMessage()
            ], 500);
        }
    }

    //Procesos Solicitar Asesorias ----------------------------------------------------------------------------------------------------------------------------------
    public function RegistrarSolicitarAsesoria(RegistrarSolicitarAsesoriaRequest $request)
    {
        
        try {
            //Se inicia una transaccion donde tiene que completarse todo para que los cambios se guarden en la base de datos, si algo falla no hay cambios
            DB::beginTransaction();

            //Buscamos el NoCuenta para traer el IdAsesorado
            $NoCuenta = Auth::user()->Usuario;
            $Asesorado = Asesorados::where('NoCuenta', $NoCuenta)->first();
            $IdAsesorado = $Asesorado->IdAsesorado;
            $nombreAsesorado = $Asesorado->Nombre;
            //Se extraen datos de la solicitud
            $IdAsesor = $request->IdAsesor;
            $Dia = $request->Dia;
            $IdMateriaAsesor = $request->IdMateriaAsesor;
            $IdHorarioAsesor = $request->IdHorarioAsesor;
            $Modalidad = $request->Modalidad;
            // Crear Solicitar Asesoria
            $SolicitarAsesoria = SolicitudesAsesoria::create([
                'IdAsesorado' => $IdAsesorado,
                'IdAsesor' => $IdAsesor,
                'Dia' => $Dia,
                'IdMateriaAsesor'=>$IdMateriaAsesor,
                'IdHorarioAsesor' => $IdHorarioAsesor,
                'EstadoSolicitud' => 'P',
                'Modalidad' => $Modalidad,
            ]);

            //Se hacen los cambios en la BD
            DB::commit();
            
            $materiaAsesor = MateriasAsesor::where('IdMateriaAsesor', $IdMateriaAsesor)->first();
            $idMateria = $materiaAsesor->IdMateria;
            $materia = Materias::find($idMateria)->Nombre;
            //Buscar usuario del asesor para enviar la notificacion
            
            $asesor = Asesores::with('usuario')->find($IdAsesor); 
            $userAsesor = $asesor->usuario; 
            //Enviar la notificacion por correo
            $userAsesor->notify(new SolicitudAsesoriaRecibida($Dia, $nombreAsesorado, $materia, $Modalidad));


            return response()->json([
                'mensaje' => 'Solicitud registrada exitosamente.',
                'Solicitud' => $SolicitarAsesoria
            ], 201);
            //Si hay alguna excepcion se hace rollBack
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Error al registrar la asesoria.',
                'detalles' => $e->getMessage()
            ], 500);
        }
    }

    public function ConfirmarSolicitudAsesoria(ConfirmarSolicitudAsesoriaRequest $request)
    {
        try {
            //Se inicia una transaccion donde tiene que completarse todo para que los cambios se guarden en la base de datos, si algo falla no hay cambios
            DB::beginTransaction();

            //Buscamos la Solicitud para tener los datos de la misma
            $SolicitudAsesoria = SolicitudesAsesoria::find($request->IdSolicitudAsesoria);
            if (!$SolicitudAsesoria) {
                return response()->json(['error' => 'Solicitud no encontrada.'], 404);
            }

            // Confirmar o Rechazar asesoria
            if ($request->boolean('Confirmar')) {

                // Actualizar registro en la tabla de solicitudes a Aceptada
                $SolicitudAsesoria->EstadoSolicitud = 'A';
                $SolicitudAsesoria->save();

                $asesoria = Asesorias::create([
                    'IdSolicitudAsesoria' => $request->IdSolicitudAsesoria
                ]);
            }
            elseif ($request->boolean('Rechazar')) {
                $asesoria = null;

                // Actualizar registro en la tabla de solicitudes a Rechazada
                $SolicitudAsesoria->EstadoSolicitud = 'R';
                $SolicitudAsesoria->save();
            }

            //Se hacen los cambios en la BD
            DB::commit();
            // Obtener usuario receptor: el asesorado
            $receptor = $asesoria->solicitud->asesorado->usuario;

            // Enviar notificación
            $receptor->notify(new AsesoriaConfirmada($asesoria));

            return response()->json([
                'mensaje' => 'Asesoria confirmada o rechazada exitosamente.',
                'Asesoria' => $asesoria
            ], 201);
            //Si hay alguna excepcion se hace rollBack
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Error al confirmar o rechazar la asesoria.',
                'detalles' => $e->getMessage()
            ], 500);
        }
    }
    // Procesos de Cancelar Asesoria / Solicitud de Asesoria --------------------------------------------------------------------------------------
    public function CancelarSolicitudAsesoria(CancelarSolicitudAsesoriaRequest $request)
    {
        try {
            //Se inicia una transaccion donde tiene que completarse todo para que los cambios se guarden en la base de datos, si algo falla no hay cambios
            DB::beginTransaction();

            //Buscamos la Solicitud para tener los datos de la misma
            $SolicitudAsesoria = SolicitudesAsesoria::find($request->IdSolicitudAsesoria);
            if (!$SolicitudAsesoria) {
                return response()->json(['error' => 'Solicitud no encontrada.'], 404);
            }

            // Actualizar registro en la tabla de solicitudes a Cancelada
            $SolicitudAsesoria->EstadoSolicitud = 'C';
            $SolicitudAsesoria->save();

            //Buscamos el NoCuenta para saber quien cancelo la Solicitud
            $NoCuenta = Auth::user()->Usuario;

            MotivosCancelacionSolicitudAsesoria::create([
                'IdSolicitudAsesoria' => $request->IdSolicitudAsesoria,
                'Cancelador' => $NoCuenta,
                'Motivo' => $request->Motivo
            ]);

            //Se hacen los cambios en la BD
            DB::commit();

            return response()->json([
                'mensaje' => 'La solicitud de la asesoria fue cancelada exitosamente.',
                'Asesoria' => $SolicitudAsesoria
            ], 201);
            //Si hay alguna excepcion se hace rollBack
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Error al cancelar la solictud de la asesoria.',
                'detalles' => $e->getMessage()
            ], 500);
        }
    }

    public function CancelarAsesoria(CancelarAsesoriaRequest $request)
    {
        try {
            //Se inicia una transaccion donde tiene que completarse todo para que los cambios se guarden en la base de datos, si algo falla no hay cambios
            DB::beginTransaction();

            //Buscamos la Asesoria para tener los datos de la misma
           $Asesoria = Asesorias::with([
            'solicitud.asesor.usuario',
            'solicitud.asesorado.usuario'
        ])->find($request->IdAsesoria);

            
            // Actualizar registro en la tabla de asesorias a Cancelada
            $Asesoria->EstadoAsesoria = 'C';
            $Asesoria->save();

            //Buscamos el NoCuenta para saber quien cancelo la asesoria
            $NoCuenta = Auth::user()->Usuario;

            MotivosCancelacionAsesoria::create([
                'IdAsesoria' => $request->IdAsesoria,
                'Cancelador' => $NoCuenta,
                'Motivo' => $request->Motivo
            ]);

            //Se hacen los cambios en la BD
            DB::commit();
            // Obtener usuario actual (quien canceló)
            $usuarioActual = Auth::user()->Usuario;

            $usuarioAsesor    = $Asesoria->solicitud->asesor->NoCuenta;
            $usuarioAsesorado = $Asesoria->solicitud->asesorado->NoCuenta;

            $receptor = $usuarioActual === $usuarioAsesor
                ? $Asesoria->solicitud->asesorado->usuario
                : $Asesoria->solicitud->asesor->usuario;
            if (!$receptor) {
    return response()->json([
        'error' => 'El asesorado no tiene usuario asociado en la tabla users'
    ], 500);
}

            $receptor->notify(new AsesoriaCancelada($Asesoria));


            return response()->json([
                'mensaje' => 'La asesoria fue cancelada exitosamente.',
                'Asesoria' => $Asesoria
            ], 201);
            //Si hay alguna excepcion se hace rollBack
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Error al cancelar la asesoria.',
                'detalles' => $e->getMessage()
            ], 500);
        }
    }

    // Procesos para calificar Asesoria ---------------------------------------------------------------------------------------------------------------------
    public function CalificarAsesoria(CalificarAsesoriaRequest $request)
    {
        try {
            //Se inicia una transaccion donde tiene que completarse todo para que los cambios se guarden en la base de datos, si algo falla no hay cambios
            DB::beginTransaction();

            //Buscamos la Asesoria para tener los datos de la misma
            $Asesoria = Asesorias::find($request->IdAsesoria);
            if (!$Asesoria) {
                return response()->json(['error' => 'Asesoria no encontrada.'], 404);
            }

            // Actualizamos la calificacion en el registro en la tabla de asesorias
            $Asesoria->CalificacionAsesoria = $request->CalificacionAsesoria;
            $Asesoria->save();

            //Se hacen los cambios en la BD
            DB::commit();

            return response()->json([
                'mensaje' => 'La Asesoria fue calificada exitosamente.',
                'Asesoria' => $Asesoria
            ], 201);
            //Si hay alguna excepcion se hace rollBack
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Error al calificar la Asesoria.',
                'detalles' => $e->getMessage()
            ], 500);
        }
    }

    public function CalificarAsesor(CalificarAsesorRequest $request)
    {
        try {
            //Se inicia una transaccion donde tiene que completarse todo para que los cambios se guarden en la base de datos, si algo falla no hay cambios
            DB::beginTransaction();

            //Buscamos la Asesoria para tener los datos de la misma
            $Asesoria = Asesorias::find($request->IdAsesoria);
            if (!$Asesoria) {
                return response()->json(['error' => 'Asesoria no encontrada.'], 404);
            }

            // Actualizamos la calificacion en el registro en la tabla de asesorias
            $Asesoria->CalificacionAsesor = $request->CalificacionAsesor;
            $Asesoria->save();

            //Se hacen los cambios en la BD
            DB::commit();

            return response()->json([
                'mensaje' => 'El Asesor fue calificado exitosamente.',
                'Asesoria' => $Asesoria
            ], 201);
            //Si hay alguna excepcion se hace rollBack
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Error al calificar al Asesor.',
                'detalles' => $e->getMessage()
            ], 500);
        }
    }

    public function CalificarAsesorado(CalificarAsesoradoRequest $request)
    {
        try {
            //Se inicia una transaccion donde tiene que completarse todo para que los cambios se guarden en la base de datos, si algo falla no hay cambios
            DB::beginTransaction();

            //Buscamos la Asesoria para tener los datos de la misma
            $Asesoria = Asesorias::find($request->IdAsesoria);
            if (!$Asesoria) {
                return response()->json(['error' => 'Asesoria no encontrada.'], 404);
            }

            // Actualizamos la calificacion en el registro en la tabla de asesorias
            $Asesoria->CalificacionAsesorado = $request->CalificacionAsesorado;
            $Asesoria->save();

            //Se hacen los cambios en la BD
            DB::commit();

            return response()->json([
                'mensaje' => 'El Asesorado fue calificado exitosamente.',
                'Asesoria' => $Asesoria
            ], 201);
            //Si hay alguna excepcion se hace rollBack
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Error al calificar al Asesorado.',
                'detalles' => $e->getMessage()
            ], 500);
        }
    }

    //Procesos Confirmar/Subir Evidencia de la asesoria ---------------------------------------------------------------------------------------------------------------------

    public function ConfirmarEvidencia(ConfirmarEvidenciaRequest $request)
    {
        try {
            //Se inicia una transaccion donde tiene que completarse todo para que los cambios se guarden en la base de datos, si algo falla no hay cambios
            DB::beginTransaction();

            //Buscamos la Solicitud para tener los datos de la misma
            $Asesoria = Asesorias::find($request->IdAsesoria);
            if (!$Asesoria) {
                return response()->json(['error' => 'Asesoria no encontrada.'], 404);
            }

            // Actualizar registro en la tabla de asesorias como el encargado penso como correcto
            $Asesoria->EstadoEvidencia = $request->Estado;

            if ($request->Estado == 'R'){
                $Asesoria->MotivoCancelacionEvidencia = $request->Motivo;
            }
            $Asesoria->save();

            //Se hacen los cambios en la BD
            DB::commit();

            return response()->json([
                'mensaje' => 'La evidencia de la asesoria fue evaluada exitosamente.',
                'Asesoria' => $Asesoria
            ], 200);
            //Si hay alguna excepcion se hace rollBack
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Error al evaluar la evidencia de la asesoria.',
                'detalles' => $e->getMessage()
            ], 500);
        }
    }

    public function SubirEvidencia(SubirEvidenciaRequest $request)
    {

        try {
            //Se inicia una transaccion donde tiene que completarse todo para que los cambios se guarden en la base de datos, si algo falla no hay cambios
            DB::beginTransaction();

            // Obtener el archivo y guardarlo en 'public/evidencias'
            $rutaArchivo = $request->Archivo->store('evidencias', 'public');

            // Obtener la URL pública
            $url = Storage::url($rutaArchivo);

            // Guardar en la base de datos
            $asesoria = Asesorias::find($request->IdAsesoria);
            $asesoria->Evidencia = $url;
            $asesoria->EstadoEvidencia = 'P'; //Por si fue rechazada antes
            $asesoria->save();

            //Se hacen los cambios en la BD
            DB::commit();

            return response()->json([
                'mensaje' => 'Evidencia subida correctamente.',
                'url' => $url
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'error' => 'Error al subir la evidencia.',
                'detalle' => $e->getMessage()
            ], 500);
        }
    }
}

