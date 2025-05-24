<?php

namespace App\Http\Controllers\reportes;
use App\Models\HorariosAsesor; 
use App\Models\SolicitudesAsesoria;
use App\Models\Materias;
use App\Models\MateriasAsesor;
use App\Models\Asesorados;
use App\Models\Asesores;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;


class SolicitudesReportesController extends Controller
{
    public function VerSolicitudes($IdAlumno,$TipoUsuario)
    {
        $query = DB::table('solicitudes_asesoria as sa')
            ->join('asesores as a','sa.IdAsesor','=','a.IdAsesor')
            ->join('asesorados as as','sa.IdAsesorado','=','as.IdAsesorado')
            ->join('materias_asesor as ma','sa.IdMateriaAsesor','=','ma.IdMateriaAsesor')
            ->join('materias as m','ma.IdMateria','=','m.IdMateria')
            ->join('horarios_asesor as ha','sa.IdHorarioAsesor','=','ha.IdHorarioAsesor')
            ->leftjoin('motivos_cancelacion_solicitud as mc','sa.IdSolicitudAsesoria','=','mc.IdSolicitudAsesoria');
        
        if($TipoUsuario == 1){
            $query->where('sa.IdAsesor',$IdAlumno);
        }elseif($TipoUsuario == 2){
            $query->where('sa.IdAsesorado',$IdAlumno);
        }else{
            return response()->json(['mensaje' => 'Debe proporcionar un Tipo de usuario'], 400);
        }
            
        $solicitudes = 
            $query->select([
            'a.Nombre as NombreAsesor',
            'as.Nombre as NombreAsesorado',
            'm.Nombre as NombreMateria',
            'ha.HoraInicial',
            'ha.HoraFinal',
            'sa.Dia',
            'sa.Modalidad',
            
            DB::raw("
                CASE sa.EstadoSolicitud
                    WHEN 'P' THEN 'Pendiente'
                    WHEN 'A' THEN 'Aceptada'
                    WHEN 'C' THEN 'Cancelada'
                    WHEN 'R' THEN 'Rechazada'
                    ELSE 'Desconocido'
                END as Estado"
            ),
            DB::raw("IF(sa.EstadoSolicitud = 'C', mc.Motivo, NULL) as MotivoCancelacion"),
            DB::raw("IF(sa.EstadoSolicitud = 'C', mc.Cancelador, NULL) as Cancelador")
            ])
            ->orderBy('sa.Dia')
            ->get();

        if ($solicitudes->isEmpty()) {
            if($TipoUsuario == 1){
                return response()->json(['mensaje' => 'Este asesor no tiene solicitudes registradas.'], 404);
            }elseif($TipoUsuario == 2){   
                return response()->json(['mensaje' => 'Este asesorado no tiene solicitudes registradas.'], 404);
            }
        }

        return response()->json($solicitudes);
    }

    public function VerSolicitudesPorDia($IdAlumno,$TipoUsuario,$Dia)
    {
        $query = DB::table('solicitudes_asesoria as sa')
            ->join('asesores as a','sa.IdAsesor','=','a.IdAsesor')
            ->join('asesorados as as','sa.IdAsesorado','=','as.IdAsesorado')
            ->join('materias_asesor as ma','sa.IdMateriaAsesor','=','ma.IdMateriaAsesor')
            ->join('materias as m','ma.IdMateria','=','m.IdMateria')
            ->join('horarios_asesor as ha','sa.IdHorarioAsesor','=','ha.IdHorarioAsesor')
            ->leftjoin('motivos_cancelacion_solicitud as mc','sa.IdSolicitudAsesoria','=','mc.IdSolicitudAsesoria');

        if($TipoUsuario == 1){
            $query->where('sa.IdAsesor',$IdAlumno);
        }elseif($TipoUsuario == 2){
            $query->where('sa.IdAsesorado',$IdAlumno);
        }else{
            return response()->json(['mensaje' => 'Debe proporcionar un Tipo de usuario'], 400);
        }

        if ($Dia) {
            $query->where('sa.Dia', $Dia);
        }else{
            return response()->json(['mensaje' => 'Debe proporcionar un Dia'], 400);
        }

        $solicitudes = 
            $query->select([
            'a.Nombre as NombreAsesor',
            'as.Nombre as NombreAsesorado',
            'm.Nombre as NombreMateria',
            'ha.HoraInicial',
            'ha.HoraFinal',
            'sa.Dia',
            'sa.Modalidad',
            
            DB::raw("
                CASE sa.EstadoSolicitud
                    WHEN 'P' THEN 'Pendiente'
                    WHEN 'A' THEN 'Aceptada'
                    WHEN 'C' THEN 'Cancelada'
                    WHEN 'R' THEN 'Rechazada'
                    ELSE 'Desconocido'
                END as Estado"
            ),
            DB::raw("IF(sa.EstadoSolicitud = 'C', mc.Motivo, NULL) as MotivoCancelacion"),
            DB::raw("IF(sa.EstadoSolicitud = 'C', mc.Cancelador, NULL) as Cancelador")
            ])
            ->orderBy('sa.Dia')
            ->get();

        if ($solicitudes->isEmpty()) {
            if($TipoUsuario == 1){
                return response()->json(['mensaje' => 'Este asesor no tiene solicitudes registradas para ese Dia.'], 404);
            }elseif($TipoUsuario == 2){   
                return response()->json(['mensaje' => 'Este asesorado no tiene solicitudes registradas para ese Dia.'], 404);
            }
        }

        return response()->json($solicitudes);
    }

    public function VerSolicitudesPorMateria($IdAlumno,$TipoUsuario,$IdMateria)
    {
        $query = DB::table('solicitudes_asesoria as sa')
            ->join('asesores as a','sa.IdAsesor','=','a.IdAsesor')
            ->join('asesorados as as','sa.IdAsesorado','=','as.IdAsesorado')
            ->join('materias_asesor as ma','sa.IdMateriaAsesor','=','ma.IdMateriaAsesor')
            ->join('materias as m','ma.IdMateria','=','m.IdMateria')
            ->join('horarios_asesor as ha','sa.IdHorarioAsesor','=','ha.IdHorarioAsesor')
            ->leftjoin('motivos_cancelacion_solicitud as mc','sa.IdSolicitudAsesoria','=','mc.IdSolicitudAsesoria');

        if($TipoUsuario == 1){
            $query->where('sa.IdAsesor',$IdAlumno);
        }elseif($TipoUsuario == 2){
            $query->where('sa.IdAsesorado',$IdAlumno);
        }else{
            return response()->json(['mensaje' => 'Debe proporcionar un Tipo de usuario'], 400);
        }

        if ($IdMateria) {
            $query->where('m.IdMateria', $IdMateria);
        }else{
            return response()->json(['mensaje' => 'Debe proporcionar una Materia'], 400);
        }

        $solicitudes = 
            $query->select([
            'a.Nombre as NombreAsesor',
            'as.Nombre as NombreAsesorado',
            'm.Nombre as NombreMateria',
            'ha.HoraInicial',
            'ha.HoraFinal',
            'sa.Dia',
            'sa.Modalidad',
            
            DB::raw("
                CASE sa.EstadoSolicitud
                    WHEN 'P' THEN 'Pendiente'
                    WHEN 'A' THEN 'Aceptada'
                    WHEN 'C' THEN 'Cancelada'
                    WHEN 'R' THEN 'Rechazada'
                    ELSE 'Desconocido'
                END as Estado"
            ),
            DB::raw("IF(sa.EstadoSolicitud = 'C', mc.Motivo, NULL) as MotivoCancelacion"),
            DB::raw("IF(sa.EstadoSolicitud = 'C', mc.Cancelador, NULL) as Cancelador")
            ])
            ->orderBy('sa.Dia')
            ->get();

        if ($solicitudes->isEmpty()) {
            if($TipoUsuario == 1){
                return response()->json(['mensaje' => 'Este asesor no tiene solicitudes registradas para esa Materia.'], 404);
            }elseif($TipoUsuario == 2){   
                return response()->json(['mensaje' => 'Este asesorado no tiene solicitudes registradas para esa Materia.'], 404);
            }
        }

        return response()->json($solicitudes);
    }

    public function VerSolicitudesPorModalidad($IdAlumno,$TipoUsuario,$Modalidad)
    {
        $query = DB::table('solicitudes_asesoria as sa')
            ->join('asesores as a','sa.IdAsesor','=','a.IdAsesor')
            ->join('asesorados as as','sa.IdAsesorado','=','as.IdAsesorado')
            ->join('materias_asesor as ma','sa.IdMateriaAsesor','=','ma.IdMateriaAsesor')
            ->join('materias as m','ma.IdMateria','=','m.IdMateria')
            ->join('horarios_asesor as ha','sa.IdHorarioAsesor','=','ha.IdHorarioAsesor')
            ->leftjoin('motivos_cancelacion_solicitud as mc','sa.IdSolicitudAsesoria','=','mc.IdSolicitudAsesoria');

        if($TipoUsuario == 1){
            $query->where('sa.IdAsesor',$IdAlumno);
        }elseif($TipoUsuario == 2){
            $query->where('sa.IdAsesorado',$IdAlumno);
        }else{
            return response()->json(['mensaje' => 'Debe proporcionar un Tipo de usuario'], 400);
        }

        if ($Modalidad) {
            $query->where('sa.Modalidad', $Modalidad);
        }else{
            return response()->json(['mensaje' => 'Debe proporcionar una Modalidad'], 400);
        }

        $solicitudes = 
            $query->select([
            'a.Nombre as NombreAsesor',
            'as.Nombre as NombreAsesorado',
            'm.Nombre as NombreMateria',
            'ha.HoraInicial',
            'ha.HoraFinal',
            'sa.Dia',
            'sa.Modalidad',
            
            DB::raw("
                CASE sa.EstadoSolicitud
                    WHEN 'P' THEN 'Pendiente'
                    WHEN 'A' THEN 'Aceptada'
                    WHEN 'C' THEN 'Cancelada'
                    WHEN 'R' THEN 'Rechazada'
                    ELSE 'Desconocido'
                END as Estado"
            ),
            DB::raw("IF(sa.EstadoSolicitud = 'C', mc.Motivo, NULL) as MotivoCancelacion"),
            DB::raw("IF(sa.EstadoSolicitud = 'C', mc.Cancelador, NULL) as Cancelador")
            ])
            ->orderBy('sa.Dia')
            ->get();

        if ($solicitudes->isEmpty()) {
            if($TipoUsuario == 1){
                return response()->json(['mensaje' => 'Este asesor no tiene solicitudes registradas para esta Modalidad.'], 404);
            }elseif($TipoUsuario == 2){   
                return response()->json(['mensaje' => 'Este asesorado no tiene solicitudes registradas para esta Modalidad.'], 404);
            }
        }

        return response()->json($solicitudes);
    }

    public function VerSolicitudesPorHorario($IdAlumno,$TipoUsuario,$HoraInicial,$HoraFinal)
    {

        if (!$HoraInicial || !$HoraFinal) {
            return response()->json(['mensaje' => 'Debe proporcionar HoraInicial y HoraFinal'], 400);
        }

        $query = DB::table('solicitudes_asesoria as sa')
            ->join('asesores as a','sa.IdAsesor','=','a.IdAsesor')
            ->join('asesorados as as','sa.IdAsesorado','=','as.IdAsesorado')
            ->join('materias_asesor as ma','sa.IdMateriaAsesor','=','ma.IdMateriaAsesor')
            ->join('materias as m','ma.IdMateria','=','m.IdMateria')
            ->join('horarios_asesor as ha','sa.IdHorarioAsesor','=','ha.IdHorarioAsesor')
            ->leftjoin('motivos_cancelacion_solicitud as mc','sa.IdSolicitudAsesoria','=','mc.IdSolicitudAsesoria')
            ->where('ha.HoraInicial','>=',$HoraInicial)
            ->where('ha.HoraFinal', '<=', $HoraFinal);

        if($TipoUsuario == 1){
            $query->where('sa.IdAsesor',$IdAlumno);
        }elseif($TipoUsuario == 2){
            $query->where('sa.IdAsesorado',$IdAlumno);
        }else{
            return response()->json(['mensaje' => 'Debe proporcionar un Tipo de usuario'], 400);
        }

        $solicitudes = 
            $query->select([
            'a.Nombre as NombreAsesor',
            'as.Nombre as NombreAsesorado',
            'm.Nombre as NombreMateria',
            'ha.HoraInicial',
            'ha.HoraFinal',
            'sa.Dia',
            'sa.Modalidad',
            
            DB::raw("
                CASE sa.EstadoSolicitud
                    WHEN 'P' THEN 'Pendiente'
                    WHEN 'A' THEN 'Aceptada'
                    WHEN 'C' THEN 'Cancelada'
                    WHEN 'R' THEN 'Rechazada'
                    ELSE 'Desconocido'
                END as Estado"
            ),
            DB::raw("IF(sa.EstadoSolicitud = 'C', mc.Motivo, NULL) as MotivoCancelacion"),
            DB::raw("IF(sa.EstadoSolicitud = 'C', mc.Cancelador, NULL) as Cancelador")
            ])
            ->orderBy('sa.Dia')
            ->get();

        if ($solicitudes->isEmpty()) {
            if($TipoUsuario == 1){
                return response()->json(['mensaje' => 'Este asesor no tiene solicitudes registradas entre estos horarios.'], 404);
            }elseif($TipoUsuario == 2){   
                return response()->json(['mensaje' => 'Este asesorado no tiene solicitudes registradas entre estos horarios.'], 404);
            }
        }

        return response()->json($solicitudes);
    }

    public function VerSolicitudesPorEstado($IdAlumno,$TipoUsuario,$Estado)
    {
        $query = DB::table('solicitudes_asesoria as sa')
            ->join('asesores as a','sa.IdAsesor','=','a.IdAsesor')
            ->join('asesorados as as','sa.IdAsesorado','=','as.IdAsesorado')
            ->join('materias_asesor as ma','sa.IdMateriaAsesor','=','ma.IdMateriaAsesor')
            ->join('materias as m','ma.IdMateria','=','m.IdMateria')
            ->join('horarios_asesor as ha','sa.IdHorarioAsesor','=','ha.IdHorarioAsesor')
            ->leftjoin('motivos_cancelacion_solicitud as mc','sa.IdSolicitudAsesoria','=','mc.IdSolicitudAsesoria');

        if($TipoUsuario == 1){
            $query->where('sa.IdAsesor',$IdAlumno);
        }elseif($TipoUsuario == 2){
            $query->where('sa.IdAsesorado',$IdAlumno);
        }else{
            return response()->json(['mensaje' => 'Debe proporcionar un Tipo de usuario'], 400);
        }

        if ($Estado) {
            $query->where('sa.EstadoSolicitud', $Estado);
        }else{
            return response()->json(['mensaje' => 'Debe proporcionar un Estado'], 400);
        }

        $solicitudes = 
            $query->select([
            'a.Nombre as NombreAsesor',
            'as.Nombre as NombreAsesorado',
            'm.Nombre as NombreMateria',
            'ha.HoraInicial',
            'ha.HoraFinal',
            'sa.Dia',
            'sa.Modalidad',
            
            DB::raw("
                CASE sa.EstadoSolicitud
                    WHEN 'P' THEN 'Pendiente'
                    WHEN 'A' THEN 'Aceptada'
                    WHEN 'C' THEN 'Cancelada'
                    WHEN 'R' THEN 'Rechazada'
                    ELSE 'Desconocido'
                END as Estado"
            ),
            DB::raw("IF(sa.EstadoSolicitud = 'C', mc.Motivo, NULL) as MotivoCancelacion"),
            DB::raw("IF(sa.EstadoSolicitud = 'C', mc.Cancelador, NULL) as Cancelador")
            ])
            ->orderBy('sa.Dia')
            ->get();

        if ($solicitudes->isEmpty()) {
            if($TipoUsuario == 1){
                return response()->json(['mensaje' => 'Este asesor no tiene solicitudes registradas con este Estado.'], 404);
            }elseif($TipoUsuario == 2){   
                return response()->json(['mensaje' => 'Este asesorado no tiene solicitudes registradas con este Estado.'], 404);
            }
        }

        return response()->json($solicitudes);
    }
}