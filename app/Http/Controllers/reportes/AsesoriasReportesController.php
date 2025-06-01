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


class AsesoriasReportesController extends Controller
{
    public function VerAsesorias($IdAlumno,$TipoUsuario)
    {
        $query = DB::table('asesorias as ase')
            ->join('solicitudes_asesoria as sa','ase.IdSolicitudAsesoria','=','sa.IdSolicitudAsesoria')
            ->join('asesores as a','sa.IdAsesor','=','a.IdAsesor')
            ->join('asesorados as as','sa.IdAsesorado','=','as.IdAsesorado')
            ->join('materias_asesor as ma','sa.IdMateriaAsesor','=','ma.IdMateriaAsesor')
            ->join('materias as m','ma.IdMateria','=','m.IdMateria')
            ->join('horarios_asesor as ha','sa.IdHorarioAsesor','=','ha.IdHorarioAsesor')
            ->leftjoin('motivo_cancelacion_asesoria as mc','ase.IdAsesoria','=','mc.IdAsesoria');
        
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
            'ase.CalificacionAsesoria',
            'ase.CalificacionAsesor',
            'ase.CalificacionAsesorado',
            
            DB::raw("
                CASE ase.EstadoAsesoria
                    WHEN 'P' THEN 'Pendiente'
                    WHEN 'T' THEN 'Terminada'
                    WHEN 'C' THEN 'Cancelada'
                    ELSE 'Desconocido'
                END as EstadoAsesoria"
            ),
            DB::raw("IF(ase.EstadoAsesoria = 'C', mc.Motivo, NULL) as MotivoCancelacionAsesoria"),
            DB::raw("IF(ase.EstadoAsesoria = 'C', mc.Cancelador, NULL) as Cancelador"),
            
            'ase.Evidencia',
            
            DB::raw("
                CASE ase.EstadoEvidencia
                    WHEN 'P' THEN 'Pendiente'
                    WHEN 'A' THEN 'Aceptada'
                    WHEN 'R' THEN 'Rechazada'
                    ELSE 'Desconocido'
                END as EstadoEvidencia"
            ),
            
            DB::raw("IF(ase.EstadoEvidencia = 'R', ase.MotivoCancelacionEvidencia, NULL) as MotivoRechazoEvidencia"),
            ])
            ->orderBy('sa.Dia')
            ->get();

        if ($solicitudes->isEmpty()) {
            if($TipoUsuario == 1){
                return response()->json(['mensaje' => 'Este asesor no tiene asesorias registradas.'], 404);
            }elseif($TipoUsuario == 2){   
                return response()->json(['mensaje' => 'Este asesorado no tiene asesorias registradas.'], 404);
            }
        }

        return response()->json($solicitudes);
    }

    public function VerAsesoriasPorDia($IdAlumno,$TipoUsuario,$Dia)
    {
        $query = DB::table('asesorias as ase')
            ->join('solicitudes_asesoria as sa','ase.IdSolicitudAsesoria','=','sa.IdSolicitudAsesoria')
            ->join('asesores as a','sa.IdAsesor','=','a.IdAsesor')
            ->join('asesorados as as','sa.IdAsesorado','=','as.IdAsesorado')
            ->join('materias_asesor as ma','sa.IdMateriaAsesor','=','ma.IdMateriaAsesor')
            ->join('materias as m','ma.IdMateria','=','m.IdMateria')
            ->join('horarios_asesor as ha','sa.IdHorarioAsesor','=','ha.IdHorarioAsesor')
            ->leftjoin('motivo_cancelacion_asesoria as mc','ase.IdAsesoria','=','mc.IdAsesoria');
        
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
            'ase.CalificacionAsesoria',
            'ase.CalificacionAsesor',
            'ase.CalificacionAsesorado',
            
            DB::raw("
                CASE ase.EstadoAsesoria
                    WHEN 'P' THEN 'Pendiente'
                    WHEN 'T' THEN 'Terminada'
                    WHEN 'C' THEN 'Cancelada'
                    ELSE 'Desconocido'
                END as EstadoAsesoria"
            ),
            DB::raw("IF(ase.EstadoAsesoria = 'C', mc.Motivo, NULL) as MotivoCancelacionAsesoria"),
            DB::raw("IF(ase.EstadoAsesoria = 'C', mc.Cancelador, NULL) as Cancelador"),
            
            'ase.Evidencia',
            
            DB::raw("
                CASE ase.EstadoEvidencia
                    WHEN 'P' THEN 'Pendiente'
                    WHEN 'A' THEN 'Aceptada'
                    WHEN 'R' THEN 'Rechazada'
                    ELSE 'Desconocido'
                END as EstadoEvidencia"
            ),
            
            DB::raw("IF(ase.EstadoEvidencia = 'R', ase.MotivoCancelacionEvidencia, NULL) as MotivoRechazoEvidencia"),
            ])
            ->orderBy('sa.Dia')
            ->get();

        if ($solicitudes->isEmpty()) {
            if($TipoUsuario == 1){
                return response()->json(['mensaje' => 'Este asesor no tiene asesorias registradas este dia.'], 404);
            }elseif($TipoUsuario == 2){   
                return response()->json(['mensaje' => 'Este asesorado no tiene asesorias registradas este dia.'], 404);
            }
        }

        return response()->json($solicitudes);
    }

    public function VerAsesoriasPorMateria($IdAlumno,$TipoUsuario,$IdMateria)
    {
        $query = DB::table('asesorias as ase')
            ->join('solicitudes_asesoria as sa','ase.IdSolicitudAsesoria','=','sa.IdSolicitudAsesoria')
            ->join('asesores as a','sa.IdAsesor','=','a.IdAsesor')
            ->join('asesorados as as','sa.IdAsesorado','=','as.IdAsesorado')
            ->join('materias_asesor as ma','sa.IdMateriaAsesor','=','ma.IdMateriaAsesor')
            ->join('materias as m','ma.IdMateria','=','m.IdMateria')
            ->join('horarios_asesor as ha','sa.IdHorarioAsesor','=','ha.IdHorarioAsesor')
            ->leftjoin('motivo_cancelacion_asesoria as mc','ase.IdAsesoria','=','mc.IdAsesoria');
        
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
            'ase.CalificacionAsesoria',
            'ase.CalificacionAsesor',
            'ase.CalificacionAsesorado',
            
            DB::raw("
                CASE ase.EstadoAsesoria
                    WHEN 'P' THEN 'Pendiente'
                    WHEN 'T' THEN 'Terminada'
                    WHEN 'C' THEN 'Cancelada'
                    ELSE 'Desconocido'
                END as EstadoAsesoria"
            ),
            DB::raw("IF(ase.EstadoAsesoria = 'C', mc.Motivo, NULL) as MotivoCancelacionAsesoria"),
            DB::raw("IF(ase.EstadoAsesoria = 'C', mc.Cancelador, NULL) as Cancelador"),
            
            'ase.Evidencia',
            
            DB::raw("
                CASE ase.EstadoEvidencia
                    WHEN 'P' THEN 'Pendiente'
                    WHEN 'A' THEN 'Aceptada'
                    WHEN 'R' THEN 'Rechazada'
                    ELSE 'Desconocido'
                END as EstadoEvidencia"
            ),
            
            DB::raw("IF(ase.EstadoEvidencia = 'R', ase.MotivoCancelacionEvidencia, NULL) as MotivoRechazoEvidencia"),
            ])
            ->orderBy('sa.Dia')
            ->get();

        if ($solicitudes->isEmpty()) {
            if($TipoUsuario == 1){
                return response()->json(['mensaje' => 'Este asesor no tiene asesorias registradas con esta materia.'], 404);
            }elseif($TipoUsuario == 2){   
                return response()->json(['mensaje' => 'Este asesorado no tiene asesorias registradas con esta materia.'], 404);
            }
        }

        return response()->json($solicitudes);
    }

    public function VerAsesoriasPorModalidad($IdAlumno,$TipoUsuario,$Modalidad)
    {
        $query = DB::table('asesorias as ase')
            ->join('solicitudes_asesoria as sa','ase.IdSolicitudAsesoria','=','sa.IdSolicitudAsesoria')
            ->join('asesores as a','sa.IdAsesor','=','a.IdAsesor')
            ->join('asesorados as as','sa.IdAsesorado','=','as.IdAsesorado')
            ->join('materias_asesor as ma','sa.IdMateriaAsesor','=','ma.IdMateriaAsesor')
            ->join('materias as m','ma.IdMateria','=','m.IdMateria')
            ->join('horarios_asesor as ha','sa.IdHorarioAsesor','=','ha.IdHorarioAsesor')
            ->leftjoin('motivo_cancelacion_asesoria as mc','ase.IdAsesoria','=','mc.IdAsesoria');
        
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
            'ase.CalificacionAsesoria',
            'ase.CalificacionAsesor',
            'ase.CalificacionAsesorado',
            
            DB::raw("
                CASE ase.EstadoAsesoria
                    WHEN 'P' THEN 'Pendiente'
                    WHEN 'T' THEN 'Terminada'
                    WHEN 'C' THEN 'Cancelada'
                    ELSE 'Desconocido'
                END as EstadoAsesoria"
            ),
            DB::raw("IF(ase.EstadoAsesoria = 'C', mc.Motivo, NULL) as MotivoCancelacionAsesoria"),
            DB::raw("IF(ase.EstadoAsesoria = 'C', mc.Cancelador, NULL) as Cancelador"),
            
            'ase.Evidencia',
            
            DB::raw("
                CASE ase.EstadoEvidencia
                    WHEN 'P' THEN 'Pendiente'
                    WHEN 'A' THEN 'Aceptada'
                    WHEN 'R' THEN 'Rechazada'
                    ELSE 'Desconocido'
                END as EstadoEvidencia"
            ),
            
            DB::raw("IF(ase.EstadoEvidencia = 'R', ase.MotivoCancelacionEvidencia, NULL) as MotivoRechazoEvidencia"),
            ])
            ->orderBy('sa.Dia')
            ->get();

        if ($solicitudes->isEmpty()) {
            if($TipoUsuario == 1){
                return response()->json(['mensaje' => 'Este asesor no tiene asesorias registradas con esta modalidad.'], 404);
            }elseif($TipoUsuario == 2){   
                return response()->json(['mensaje' => 'Este asesorado no tiene asesorias registradas con esta modalidad.'], 404);
            }
        }

        return response()->json($solicitudes);
    }

    public function VerAsesoriasPorHorario($IdAlumno,$TipoUsuario,$HoraInicial,$HoraFinal)
    {

        if (!$HoraInicial || !$HoraFinal) {
            return response()->json(['mensaje' => 'Debe proporcionar HoraInicial y HoraFinal'], 400);
        }

        $query = DB::table('asesorias as ase')
            ->join('solicitudes_asesoria as sa','ase.IdSolicitudAsesoria','=','sa.IdSolicitudAsesoria')
            ->join('asesores as a','sa.IdAsesor','=','a.IdAsesor')
            ->join('asesorados as as','sa.IdAsesorado','=','as.IdAsesorado')
            ->join('materias_asesor as ma','sa.IdMateriaAsesor','=','ma.IdMateriaAsesor')
            ->join('materias as m','ma.IdMateria','=','m.IdMateria')
            ->join('horarios_asesor as ha','sa.IdHorarioAsesor','=','ha.IdHorarioAsesor')
            ->leftjoin('motivo_cancelacion_asesoria as mc','ase.IdAsesoria','=','mc.IdAsesoria')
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
            'ase.CalificacionAsesoria',
            'ase.CalificacionAsesor',
            'ase.CalificacionAsesorado',
            
            DB::raw("
                CASE ase.EstadoAsesoria
                    WHEN 'P' THEN 'Pendiente'
                    WHEN 'T' THEN 'Terminada'
                    WHEN 'C' THEN 'Cancelada'
                    ELSE 'Desconocido'
                END as EstadoAsesoria"
            ),
            DB::raw("IF(ase.EstadoAsesoria = 'C', mc.Motivo, NULL) as MotivoCancelacionAsesoria"),
            DB::raw("IF(ase.EstadoAsesoria = 'C', mc.Cancelador, NULL) as Cancelador"),
            
            'ase.Evidencia',
            
            DB::raw("
                CASE ase.EstadoEvidencia
                    WHEN 'P' THEN 'Pendiente'
                    WHEN 'A' THEN 'Aceptada'
                    WHEN 'R' THEN 'Rechazada'
                    ELSE 'Desconocido'
                END as EstadoEvidencia"
            ),
            
            DB::raw("IF(ase.EstadoEvidencia = 'R', ase.MotivoCancelacionEvidencia, NULL) as MotivoRechazoEvidencia"),
            ])
            ->orderBy('sa.Dia')
            ->get();

        if ($solicitudes->isEmpty()) {
            if($TipoUsuario == 1){
                return response()->json(['mensaje' => 'Este asesor no tiene asesorias registradas entre estos horarios.'], 404);
            }elseif($TipoUsuario == 2){   
                return response()->json(['mensaje' => 'Este asesorado no tiene asesorias registradas entre estos horarios.'], 404);
            }
        }

        return response()->json($solicitudes);
    }

    public function VerAsesoriasPorEstado($IdAlumno,$TipoUsuario,$Estado)
    {
        $query = DB::table('asesorias as ase')
            ->join('solicitudes_asesoria as sa','ase.IdSolicitudAsesoria','=','sa.IdSolicitudAsesoria')
            ->join('asesores as a','sa.IdAsesor','=','a.IdAsesor')
            ->join('asesorados as as','sa.IdAsesorado','=','as.IdAsesorado')
            ->join('materias_asesor as ma','sa.IdMateriaAsesor','=','ma.IdMateriaAsesor')
            ->join('materias as m','ma.IdMateria','=','m.IdMateria')
            ->join('horarios_asesor as ha','sa.IdHorarioAsesor','=','ha.IdHorarioAsesor')
            ->leftjoin('motivo_cancelacion_asesoria as mc','ase.IdAsesoria','=','mc.IdAsesoria');
        
        if($TipoUsuario == 1){
            $query->where('sa.IdAsesor',$IdAlumno);
        }elseif($TipoUsuario == 2){
            $query->where('sa.IdAsesorado',$IdAlumno);
        }else{
            return response()->json(['mensaje' => 'Debe proporcionar un Tipo de usuario'], 400);
        }

        if ($Estado) {
            $query->where('ase.EstadoAsesoria', $Estado);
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
            'ase.CalificacionAsesoria',
            'ase.CalificacionAsesor',
            'ase.CalificacionAsesorado',
            
            DB::raw("
                CASE ase.EstadoAsesoria
                    WHEN 'P' THEN 'Pendiente'
                    WHEN 'T' THEN 'Terminada'
                    WHEN 'C' THEN 'Cancelada'
                    ELSE 'Desconocido'
                END as EstadoAsesoria"
            ),
            DB::raw("IF(ase.EstadoAsesoria = 'C', mc.Motivo, NULL) as MotivoCancelacionAsesoria"),
            DB::raw("IF(ase.EstadoAsesoria = 'C', mc.Cancelador, NULL) as Cancelador"),
            
            'ase.Evidencia',
            
            DB::raw("
                CASE ase.EstadoEvidencia
                    WHEN 'P' THEN 'Pendiente'
                    WHEN 'A' THEN 'Aceptada'
                    WHEN 'R' THEN 'Rechazada'
                    ELSE 'Desconocido'
                END as EstadoEvidencia"
            ),
            
            DB::raw("IF(ase.EstadoEvidencia = 'R', ase.MotivoCancelacionEvidencia, NULL) as MotivoRechazoEvidencia"),
            ])
            ->orderBy('sa.Dia')
            ->get();

        if ($solicitudes->isEmpty()) {
            if($TipoUsuario == 1){
                return response()->json(['mensaje' => 'Este asesor no tiene asesorias registradas con este estado.'], 404);
            }elseif($TipoUsuario == 2){   
                return response()->json(['mensaje' => 'Este asesorado no tiene asesorias registradas con este estado.'], 404);
            }
        }

        return response()->json($solicitudes);
    }

    public function VerAsesoriasPorEstadoEvidencia($IdAlumno,$TipoUsuario,$Estado)
    {
        $query = DB::table('asesorias as ase')
            ->join('solicitudes_asesoria as sa','ase.IdSolicitudAsesoria','=','sa.IdSolicitudAsesoria')
            ->join('asesores as a','sa.IdAsesor','=','a.IdAsesor')
            ->join('asesorados as as','sa.IdAsesorado','=','as.IdAsesorado')
            ->join('materias_asesor as ma','sa.IdMateriaAsesor','=','ma.IdMateriaAsesor')
            ->join('materias as m','ma.IdMateria','=','m.IdMateria')
            ->join('horarios_asesor as ha','sa.IdHorarioAsesor','=','ha.IdHorarioAsesor')
            ->leftjoin('motivo_cancelacion_asesoria as mc','ase.IdAsesoria','=','mc.IdAsesoria');
        
        if($TipoUsuario == 1){
            $query->where('sa.IdAsesor',$IdAlumno);
        }elseif($TipoUsuario == 2){
            $query->where('sa.IdAsesorado',$IdAlumno);
        }else{
            return response()->json(['mensaje' => 'Debe proporcionar un Tipo de usuario'], 400);
        }

        if ($Estado) {
            $query->where('ase.EstadoEvidencia', $Estado);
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
            'ase.CalificacionAsesoria',
            'ase.CalificacionAsesor',
            'ase.CalificacionAsesorado',
            
            DB::raw("
                CASE ase.EstadoAsesoria
                    WHEN 'P' THEN 'Pendiente'
                    WHEN 'T' THEN 'Terminada'
                    WHEN 'C' THEN 'Cancelada'
                    ELSE 'Desconocido'
                END as EstadoAsesoria"
            ),
            DB::raw("IF(ase.EstadoAsesoria = 'C', mc.Motivo, NULL) as MotivoCancelacionAsesoria"),
            DB::raw("IF(ase.EstadoAsesoria = 'C', mc.Cancelador, NULL) as Cancelador"),
            
            'ase.Evidencia',
            
            DB::raw("
                CASE ase.EstadoEvidencia
                    WHEN 'P' THEN 'Pendiente'
                    WHEN 'A' THEN 'Aceptada'
                    WHEN 'R' THEN 'Rechazada'
                    ELSE 'Desconocido'
                END as EstadoEvidencia"
            ),
            
            DB::raw("IF(ase.EstadoEvidencia = 'R', ase.MotivoCancelacionEvidencia, NULL) as MotivoRechazoEvidencia"),
            ])
            ->orderBy('sa.Dia')
            ->get();

        if ($solicitudes->isEmpty()) {
            if($TipoUsuario == 1){
                return response()->json(['mensaje' => 'Este asesor no tiene asesorias registradas con este estado de evidencia.'], 404);
            }elseif($TipoUsuario == 2){   
                return response()->json(['mensaje' => 'Este asesorado no tiene asesorias registradas con este estado de evidencia.'], 404);
            }
        }

        return response()->json($solicitudes);
    }

    public function VerAsesoriasPorCarrera($IdCarrera)
    {
        $query = DB::table('asesorias as ase')
            ->join('solicitudes_asesoria as sa','ase.IdSolicitudAsesoria','=','sa.IdSolicitudAsesoria')
            ->join('asesores as a','sa.IdAsesor','=','a.IdAsesor')
            ->join('asesorados as as','sa.IdAsesorado','=','as.IdAsesorado')
            ->join('materias_asesor as ma','sa.IdMateriaAsesor','=','ma.IdMateriaAsesor')
            ->join('materias as m','ma.IdMateria','=','m.IdMateria')
            ->join('horarios_asesor as ha','sa.IdHorarioAsesor','=','ha.IdHorarioAsesor')
            ->leftjoin('motivo_cancelacion_asesoria as mc','ase.IdAsesoria','=','mc.IdAsesoria');

        if ($IdCarrera) {
            $query->where('m.IdCarrera', $IdCarrera);
        }else{
            return response()->json(['mensaje' => 'Debe proporcionar una Carrera'], 400);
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
            'ase.CalificacionAsesoria',
            'ase.CalificacionAsesor',
            'ase.CalificacionAsesorado',
            
            DB::raw("
                CASE ase.EstadoAsesoria
                    WHEN 'P' THEN 'Pendiente'
                    WHEN 'T' THEN 'Terminada'
                    WHEN 'C' THEN 'Cancelada'
                    ELSE 'Desconocido'
                END as EstadoAsesoria"
            ),
            DB::raw("IF(ase.EstadoAsesoria = 'C', mc.Motivo, NULL) as MotivoCancelacionAsesoria"),
            DB::raw("IF(ase.EstadoAsesoria = 'C', mc.Cancelador, NULL) as Cancelador"),
            
            'ase.Evidencia',
            
            DB::raw("
                CASE ase.EstadoEvidencia
                    WHEN 'P' THEN 'Pendiente'
                    WHEN 'A' THEN 'Aceptada'
                    WHEN 'R' THEN 'Rechazada'
                    ELSE 'Desconocido'
                END as EstadoEvidencia"
            ),
            
            DB::raw("IF(ase.EstadoEvidencia = 'R', ase.MotivoCancelacionEvidencia, NULL) as MotivoRechazoEvidencia"),
            ])
            ->orderBy('sa.Dia')
            ->get();

        if ($solicitudes->isEmpty()) {
            return response()->json(['mensaje' => 'No hay asesorias registradas en esta carrera.'], 404);
        }

        return response()->json($solicitudes);
    }
}