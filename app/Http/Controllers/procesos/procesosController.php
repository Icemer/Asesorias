<?php

namespace App\Http\Controllers\procesos;

use App\Http\Requests\RegistroUsuarioRequest;
use App\Http\Requests\RegistrarHorarioAsesorRequest;
use App\Http\Requests\RegistrarSolicitarAsesoriaRequest;
use App\Http\Requests\ConfirmarSolicitudAsesoriaRequest;
use App\Models\User;
use App\Models\Alumnos;
use App\Models\Asesores;
use App\Models\Asesorados;
use App\Models\HorariosAsesor;
use App\Models\SolicitudesAsesoria;
use App\Models\Materias;
use App\Models\Asesorias;
use App\Models\Carreras;
use App\Notifications\SolicitudAsesoriaRecibida;
use App\Models\MateriasAsesor;
use App\Traits\NombreCompletoTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Notifications\RegistroExitoso;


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

            // Confirmar o Rechazar asesoria
            if ($request->boolean('Confirmar')) {

                //Buscamos la Solicitud para tener los datos de la misma
                $SolicitudAsesoria = SolicitudesAsesoria::find($request->IdSolicitudAsesoria);
                if (!$SolicitudAsesoria) {
                    return response()->json(['error' => 'Solicitud no encontrada.'], 404);
                }

                $SolicitudAsesoria = SolicitudesAsesoria::where('IdSolicitudAsesoria', $request->IdSolicitudAsesoria)->first();

                //Buscamos la Carrera de la Asesoria
                $Asesor = Asesores::where('IdAsesor', $SolicitudAsesoria->IdAsesor)->first();
                $IdCarrera = $Asesor->IdCarrera;

                //Buscamos la Materia de la Asesoria
                $MateriaAsesor = MateriasAsesor::where('IdMateriaAsesor', $SolicitudAsesoria->IdMateriaAsesor)->first();
                $IdMateria = $MateriaAsesor->IdMateria;

                //Creamos la Fecha
                $Hora = HorariosAsesor::where('IdHorarioAsesor', $SolicitudAsesoria->IdHorarioAsesor)->first();
                //$Fecha = Carbon::parse("$SolicitudAsesoria->Dia $Hora->HoraInicial");
                $Fecha = Carbon::parse($SolicitudAsesoria->Dia . ' ' . $Hora->HoraInicial);
                $Fecha = $Fecha->toDateTimeString();

                $asesoria = Asesorias::create([
                    'IdAsesor' => $SolicitudAsesoria->IdAsesor,
                    'IdAsesorado' => $SolicitudAsesoria->IdAsesorado,
                    'IdCarrera' => $IdCarrera,
                    'IdMateria' => $IdMateria,
                    'Fecha' => $Fecha
                ]);
            }
            elseif ($request->boolean('Rechazar')) {
                $asesoria = null;
            }

            //Se hacen los cambios en la BD
            DB::commit();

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
}
