<?php

namespace App\Http\Controllers\reportes;
use App\Models\HorariosAsesor; 
use App\Models\SolicitudesAsesoria;
use App\Models\Materias;
use App\Models\MateriasAsesor;
use App\Models\Asesorados;
use App\Models\Asesores;

use App\Http\Requests\VerSolicitudesPorDiaRequest;
use App\Http\Requests\VerSolicitudesPorMateriaRequest;
use App\Http\Requests\VerSolicitudesPorModalidadRequest;
use App\Http\Requests\VerSolicitudesPorHorarioRequest;
use App\Http\Requests\VerSolicitudesPorEstadoRequest;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;


class SolicitudesReportesController extends Controller
{
    public function VerSolicitudesPorAsesor($IdAsesor)
    {
        $solicitudes = DB::table('solicitudes_asesoria as sa')
            ->join('asesores as a', 'sa.IdAsesor', '=', 'a.IdAsesor')
            ->join('asesorados as ad', 'sa.IdAsesorado', '=', 'ad.IdAsesorado')
            ->join('materias_asesor as ma', 'sa.IdMateriaAsesor', '=', 'ma.IdMateriaAsesor')
            ->join('materias as m', 'ma.IdMateria', '=', 'm.IdMateria')
            ->join('horarios_asesor as h', 'sa.IdHorarioAsesor', '=', 'h.IdHorarioAsesor')
            ->leftJoin('motivos_cancelacion_solicitud as mc', 'sa.IdSolicitudAsesoria', '=', 'mc.IdSolicitudAsesoria')
            ->where('a.IdAsesor', $IdAsesor)
            ->select([
                'a.Nombre as NombreAsesor',
                'ad.Nombre as NombreAsesorado',
                'm.Nombre as NombreMateria',
                'h.HoraInicial',
                'h.HoraFinal',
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
            return response()->json(['mensaje' => 'Este asesor no tiene solicitudes registradas.'], 404);
        }

        return response()->json($solicitudes);
    }

    public function VerSolicitudesPorAsesorado($IdAsesorado)
    {
        $solicitudes = DB::table('solicitudes_asesoria as sa')
            ->join('asesores as a', 'sa.IdAsesor', '=', 'a.IdAsesor')
            ->join('asesorados as ad', 'sa.IdAsesorado', '=', 'ad.IdAsesorado')
            ->join('materias_asesor as ma', 'sa.IdMateriaAsesor', '=', 'ma.IdMateriaAsesor')
            ->join('materias as m', 'ma.IdMateria', '=', 'm.IdMateria')
            ->join('horarios_asesor as h', 'sa.IdHorarioAsesor', '=', 'h.IdHorarioAsesor')
            ->leftJoin('motivos_cancelacion_solicitud as mc', 'sa.IdSolicitudAsesoria', '=', 'mc.IdSolicitudAsesoria')
            ->where('ad.IdAsesorado', $IdAsesorado)
            ->select([
                'a.Nombre as NombreAsesor',
                'ad.Nombre as NombreAsesorado',
                'm.Nombre as NombreMateria',
                'h.HoraInicial',
                'h.HoraFinal',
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
            return response()->json(['mensaje' => 'Este asesorado no tiene solicitudes registradas.'], 404);
        }

        return response()->json($solicitudes);
    }

    public function VerSolicitudesPorDia(VerSolicitudesPorDiaRequest $request)
    {
        $idAsesor = $request->query('IdAsesor');
        $idAsesorado = $request->query('IdAsesorado');
        $dia = $request->query('Dia');

        $query = DB::table('solicitudes_asesoria as sa')
            ->join('asesores as a', 'sa.IdAsesor', '=', 'a.IdAsesor')
            ->join('asesorados as ad', 'sa.IdAsesorado', '=', 'ad.IdAsesorado')
            ->join('materias_asesor as ma', 'sa.IdMateriaAsesor', '=', 'ma.IdMateriaAsesor')
            ->join('materias as m', 'ma.IdMateria', '=', 'm.IdMateria')
            ->join('horarios_asesor as h', 'sa.IdHorarioAsesor', '=', 'h.IdHorarioAsesor')
            ->leftJoin('motivos_cancelacion_solicitud as mc', 'sa.IdSolicitudAsesoria', '=', 'mc.IdSolicitudAsesoria');

        if ($idAsesor) {
            $query->where('sa.IdAsesor', $idAsesor);
        } elseif ($idAsesorado) {
            $query->where('sa.IdAsesorado', $idAsesorado);
        } else {
            return response()->json(['mensaje' => 'Debe proporcionar idAsesor o idAsesorado'], 400);
        }

        if ($dia) {
            $query->whereDate('sa.Dia', $dia);
        }

        $solicitudes = $query->select([
            'a.Nombre as NombreAsesor',
            'ad.Nombre as NombreAsesorado',
            'm.Nombre as NombreMateria',
            'h.HoraInicial',
            'h.HoraFinal',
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
            return response()->json(['mensaje' => 'No se encontraron solicitudes con los filtros indicados.'], 404);
        }

        return response()->json($solicitudes);
    }

    public function VerSolicitudesPorMateria(VerSolicitudesPorMateriaRequest $request)
    {
        $idAsesor = $request->query('IdAsesor');
        $idAsesorado = $request->query('IdAsesorado');
        $idMateria = $request->query('IdMateria');

        $query = DB::table('solicitudes_asesoria as sa')
            ->join('asesores as a', 'sa.IdAsesor', '=', 'a.IdAsesor')
            ->join('asesorados as ad', 'sa.IdAsesorado', '=', 'ad.IdAsesorado')
            ->join('materias_asesor as ma', 'sa.IdMateriaAsesor', '=', 'ma.IdMateriaAsesor')
            ->join('materias as m', 'ma.IdMateria', '=', 'm.IdMateria')
            ->join('horarios_asesor as h', 'sa.IdHorarioAsesor', '=', 'h.IdHorarioAsesor')
            ->leftJoin('motivos_cancelacion_solicitud as mc', 'sa.IdSolicitudAsesoria', '=', 'mc.IdSolicitudAsesoria');

        if ($idAsesor) {
            $query->where('sa.IdAsesor', $idAsesor);
        } elseif ($idAsesorado) {
            $query->where('sa.IdAsesorado', $idAsesorado);
        } else {
            return response()->json(['mensaje' => 'Debe proporcionar idAsesor o idAsesorado'], 400);
        }

        if ($idMateria) {
            $query->where('ma.IdMateria', $idMateria);
        }

        $solicitudes = $query->select([
            'a.Nombre as NombreAsesor',
            'ad.Nombre as NombreAsesorado',
            'm.Nombre as NombreMateria',
            'h.HoraInicial',
            'h.HoraFinal',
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
            return response()->json(['mensaje' => 'No se encontraron solicitudes con los filtros indicados.'], 404);
        }

        return response()->json($solicitudes);
    }

    public function VerSolicitudesPorModalidad(VerSolicitudesPorModalidadRequest $request)
    {
        $idAsesor = $request->query('IdAsesor');
        $idAsesorado = $request->query('IdAsesorado');
        $modalidad = $request->query('Modalidad');

        if (!$modalidad) {
            return response()->json(['mensaje' => 'Debe proporcionar la modalidad'], 400);
        }

        $query = DB::table('solicitudes_asesoria as sa')
            ->join('asesores as a', 'sa.IdAsesor', '=', 'a.IdAsesor')
            ->join('asesorados as ad', 'sa.IdAsesorado', '=', 'ad.IdAsesorado')
            ->join('materias_asesor as ma', 'sa.IdMateriaAsesor', '=', 'ma.IdMateriaAsesor')
            ->join('materias as m', 'ma.IdMateria', '=', 'm.IdMateria')
            ->join('horarios_asesor as h', 'sa.IdHorarioAsesor', '=', 'h.IdHorarioAsesor')
            ->leftJoin('motivos_cancelacion_solicitud as mc', 'sa.IdSolicitudAsesoria', '=', 'mc.IdSolicitudAsesoria');

        if ($idAsesor) {
            $query->where('sa.IdAsesor', $idAsesor);
        } elseif ($idAsesorado) {
            $query->where('sa.IdAsesorado', $idAsesorado);
        } else {
            return response()->json(['mensaje' => 'Debe proporcionar idAsesor o idAsesorado'], 400);
        }

        $query->where('sa.Modalidad', $modalidad);

        $solicitudes = $query->select([
            'a.Nombre as NombreAsesor',
            'ad.Nombre as NombreAsesorado',
            'm.Nombre as NombreMateria',
            'h.HoraInicial',
            'h.HoraFinal',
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
            return response()->json(['mensaje' => 'No se encontraron solicitudes con los filtros indicados.'], 404);
        }

        return response()->json($solicitudes);
    }

    public function VerSolicitudesPorHorario(VerSolicitudesPorHorarioRequest $request)
    {
        $idAsesor = $request->query('IdAsesor');
        $idAsesorado = $request->query('IdAsesorado');
        $horaInicial = $request->query('HoraInicial');
        $horaFinal = $request->query('HoraFinal');

        if (!$horaInicial || !$horaFinal) {
            return response()->json(['mensaje' => 'Debe proporcionar HoraInicial y HoraFinal'], 400);
        }

        $query = DB::table('solicitudes_asesoria as sa')
            ->join('asesores as a', 'sa.IdAsesor', '=', 'a.IdAsesor')
            ->join('asesorados as ad', 'sa.IdAsesorado', '=', 'ad.IdAsesorado')
            ->join('materias_asesor as ma', 'sa.IdMateriaAsesor', '=', 'ma.IdMateriaAsesor')
            ->join('materias as m', 'ma.IdMateria', '=', 'm.IdMateria')
            ->join('horarios_asesor as h', 'sa.IdHorarioAsesor', '=', 'h.IdHorarioAsesor')
            ->leftJoin('motivos_cancelacion_solicitud as mc', 'sa.IdSolicitudAsesoria', '=', 'mc.IdSolicitudAsesoria');

        if ($idAsesor) {
            $query->where('sa.IdAsesor', $idAsesor);
        } elseif ($idAsesorado) {
            $query->where('sa.IdAsesorado', $idAsesorado);
        } else {
            return response()->json(['mensaje' => 'Debe proporcionar idAsesor o idAsesorado'], 400);
        }

        // Filtramos solicitudes cuyo horario se solapa con el rango dado
        $query->where(function($q) use ($horaInicial, $horaFinal) {
            $q->whereBetween('h.HoraInicial', [$horaInicial, $horaFinal])
            ->orWhereBetween('h.HoraFinal', [$horaInicial, $horaFinal])
            ->orWhere(function($q2) use ($horaInicial, $horaFinal) {
                // Casos donde el horario cubre completamente el rango buscado
                $q2->where('h.HoraInicial', '<=', $horaInicial)
                    ->where('h.HoraFinal', '>=', $horaFinal);
            });
        });

        $solicitudes = $query->select([
            'a.Nombre as NombreAsesor',
            'ad.Nombre as NombreAsesorado',
            'm.Nombre as NombreMateria',
            'h.HoraInicial',
            'h.HoraFinal',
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
            return response()->json(['mensaje' => 'No se encontraron solicitudes con los filtros indicados.'], 404);
        }

        return response()->json($solicitudes);
    }

    public function VerSolicitudesPorEstado(VerSolicitudesPorEstadoRequest $request)
    {
        $idAsesor = $request->query('IdAsesor');
        $idAsesorado = $request->query('IdAsesorado');
        $estado = $request->query('EstadoSolicitud'); // P, A, C, R

        $query = DB::table('solicitudes_asesoria as sa')
            ->join('asesores as a', 'sa.IdAsesor', '=', 'a.IdAsesor')
            ->join('asesorados as ad', 'sa.IdAsesorado', '=', 'ad.IdAsesorado')
            ->join('materias_asesor as ma', 'sa.IdMateriaAsesor', '=', 'ma.IdMateriaAsesor')
            ->join('materias as m', 'ma.IdMateria', '=', 'm.IdMateria')
            ->join('horarios_asesor as h', 'sa.IdHorarioAsesor', '=', 'h.IdHorarioAsesor')
            ->leftJoin('motivos_cancelacion_solicitud as mc', 'sa.IdSolicitudAsesoria', '=', 'mc.IdSolicitudAsesoria');

        if ($idAsesor) {
            $query->where('sa.IdAsesor', $idAsesor);
        } elseif ($idAsesorado) {
            $query->where('sa.IdAsesorado', $idAsesorado);
        } else {
            return response()->json(['mensaje' => 'Debe proporcionar IdAsesor o IdAsesorado'], 400);
        }

        if ($estado) {
            $query->where('sa.EstadoSolicitud', $estado);
        }

        $solicitudes = $query->select([
            'a.Nombre as NombreAsesor',
            'ad.Nombre as NombreAsesorado',
            'm.Nombre as NombreMateria',
            'h.HoraInicial',
            'h.HoraFinal',
            'sa.Dia',
            'sa.Modalidad',
            DB::raw("
                CASE sa.EstadoSolicitud
                    WHEN 'P' THEN 'Pendiente'
                    WHEN 'A' THEN 'Aceptada'
                    WHEN 'C' THEN 'Cancelada'
                    WHEN 'R' THEN 'Rechazada'
                    ELSE 'Desconocido'
                END as Estado
            "),
            DB::raw("IF(sa.EstadoSolicitud = 'C', mc.Motivo, NULL) as MotivoCancelacion"),
            DB::raw("IF(sa.EstadoSolicitud = 'C', mc.Cancelador, NULL) as Cancelador")
        ])
        ->orderBy('sa.Dia')
        ->get();

        if ($solicitudes->isEmpty()) {
            return response()->json(['mensaje' => 'No se encontraron solicitudes con los filtros indicados.'], 404);
        }

        return response()->json($solicitudes);
    }
}