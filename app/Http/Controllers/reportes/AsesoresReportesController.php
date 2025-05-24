<?php

namespace App\Http\Controllers\reportes;
use App\Models\HorariosAsesor; 
use App\Models\SolicitudesAsesoria;
use App\Models\Materias;
use App\Models\MateriasAsesor;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;


class AsesoresReportesController extends Controller
{
    public function VerMateriasAsesor($idAsesor)
    {
        $materias = DB::table('materias_asesor as ma')
            ->join('materias as m', 'ma.IdMateria', '=', 'm.IdMateria')
            ->where('ma.IdAsesor', $idAsesor)
            ->select([
                'ma.IdMateriaAsesor as IdMateria',
                'm.Nombre as NombreMateria'
            ])
            ->get();

        if ($materias->isEmpty()) {
            return response()->json(['mensaje' => 'Este asesor no tiene materias registradas'], 404);
        }

        return response()->json($materias);
    }

    public function VerHorariosAsesor($idAsesor)
    {
        $horarios = DB::table('horarios_asesor')
            ->where('IdAsesor', $idAsesor)
            ->select([
                'IdHorarioAsesor as IdHorario',
                'HoraInicial as HoraInicio',
                'HoraFinal as HoraFin'
            ])
            ->get();

        if ($horarios->isEmpty()) {
            return response()->json(['mensaje' => 'Este asesor no tiene horarios registrados'], 404);
        }

        return response()->json($horarios);
    }

    public function VerSolicitudesAsesor() {
        $idAsesor = Auth::user()->asesor->IdAsesor;

        $result = DB::table('solicitudes_asesoria as sa')
            ->join('asesores as a', 'sa.IdAsesor', '=', 'a.IdAsesor')
            ->join('asesorados as ad', 'sa.IdAsesorado', '=', 'ad.IdAsesorado')
            ->join('materias_asesor as ma', 'sa.IdMateriaAsesor', '=', 'ma.IdMateriaAsesor')
            ->join('materias as m', 'ma.IdMateria', '=', 'm.IdMateria')
            ->join('horarios_asesor as h', 'sa.IdHorarioAsesor', '=', 'h.IdHorarioAsesor')
            ->where('sa.IdAsesor', $idAsesor)
            ->select([
                'sa.IdSolicitudAsesoria as ID',
                'a.Nombre as nombreAsesor',
                'ad.Nombre as nombreAsesorado',
                'm.Nombre as materia',
                'sa.Dia',
                DB::raw("CONCAT(h.HoraInicial, ' - ', h.HoraFinal) as horario")
            ])
            ->get();

        return response()->json($result);
    }

    public function VerHistorialAsesorias(){

        $idAsesor = Auth::user()->asesor->IdAsesor;

        $result = DB::table('Asesorias as ase')
            ->join('asesores as a','ase.IdAsesor','=','a.IdAsesor')
            ->join('asesorados as ad','ase.IdAsesorado','=','ad.IdAsesorado')
            ->join('materias as m','ase.IdMateria','=','m.IdMateria')
            ->where('ase.IdAsesor',$idAsesor)
            ->select([
                'a.Nombre as nombreAsesor',
                'ad.Nombre as nombreAsesorado',
                'm.Nombre as materia',
                'ase.Fecha'
            ])
            ->get();

        return response()->json($result);
    }

    public function VerAsesoresPorCarrera($IdCarrera)
    {
        $asesores = DB::table('asesores as a')
            ->join('carreras as c', 'a.IdCarrera', '=', 'c.IdCarrera')
            ->where('a.IdCarrera', $IdCarrera)
            ->select([
                'a.IdAsesor',
                'a.NoCuenta',
                'a.Nombre',
                'a.Semestre',
                'c.Nombre as NombreCarrera'
            ])
            ->get();

        if ($asesores->isEmpty()) {
            return response()->json(['mensaje' => 'No hay asesores registrados en esta carrera.'], 404);
        }

        return response()->json($asesores);
    }

    public function VerAsesoresPorMateria($IdMateria)
    {
        $asesores = DB::table('materias_asesor as ma')
            ->join('asesores as a', 'ma.IdAsesor', '=', 'a.IdAsesor')
            ->join('materias as m', 'ma.IdMateria', '=', 'm.IdMateria')
            ->join('carreras as c', 'a.IdCarrera', '=', 'c.IdCarrera')
            ->where('ma.IdMateria', $IdMateria)
            ->select([
                'a.IdAsesor',
                'a.Nombre as NombreAsesor',
                'a.NoCuenta',
                'a.Semestre',
                'c.Nombre as NombreCarrera',
                'm.Nombre as NombreMateria'
            ])
            ->get();

        if ($asesores->isEmpty()) {
            return response()->json(['mensaje' => 'No hay asesores registrados para esta materia.'], 404);
        }

        return response()->json($asesores);
    }

    public function VerAsesoresPorHorario($HoraInicial, $HoraFinal)
    {
        $asesores = DB::table('horarios_asesor as ha')
            ->join('asesores as a', 'ha.IdAsesor', '=', 'a.IdAsesor')
            ->join('carreras as c', 'a.IdCarrera', '=', 'c.IdCarrera')
            ->where('ha.HoraFinal', '>', $HoraInicial)
            ->where('ha.HoraInicial', '<', $HoraFinal)
            ->select([
                'a.IdAsesor',
                'a.Nombre as NombreAsesor',
                'a.NoCuenta',
                'a.Semestre',
                'c.Nombre as NombreCarrera',
                DB::raw('MIN(ha.HoraInicial) as HoraInicial'),
                DB::raw('MAX(ha.HoraFinal) as HoraFinal')
            ])
            ->groupBy('a.IdAsesor', 'a.Nombre', 'a.NoCuenta', 'a.Semestre', 'c.Nombre')
            ->get();

        if ($asesores->isEmpty()) {
            return response()->json(['mensaje' => 'No hay asesores disponibles en ese rango horario.'], 404);
        }

        return response()->json($asesores);
    }
}