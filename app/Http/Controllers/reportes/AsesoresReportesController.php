<?php

namespace App\Http\Controllers\reportes;
use App\Models\HorariosAsesor; 
use Illuminate\Http\Request;
use App\Models\Materias;
use App\Http\Controllers\Controller;
use App\Models\MateriasAsesor;

class AsesoresReportesController extends Controller
{
    public function VerMateriasAsesor($idAsesor)
    {
        $materias = MateriasAsesor::with('materia')
            ->where('IdAsesor', $idAsesor)
            ->get();
    
        if ($materias->isEmpty()) {
            return response()->json(['mensaje' => 'Este asesor no tiene materias registradas'], 404);
        }
    
        return response()->json(
            $materias->map(function ($registro) {
                return [
                    'IdMateria' => $registro->IdMateriaAsesor,
                    'NombreMateria' => $registro->materia->Nombre ?? 'Nombre no disponible'
                ];
            })
        );
    }

    public function VerHorariosAsesor($IdAsesor){

        $horarios = HorariosAsesor::where('IdAsesor',$IdAsesor)->get();

        if($horarios->isEmpty()){
            return response()->json(['mensaje'=>'Este asesor no tiene horarios registrados'],404);

        }

        $resultado = $horarios->map(function ($horario) {
            return [
                'IdHorario' => $horario->IdHorarioAsesor,
                'HoraInicio' => $horario->HoraInicial,
                'HoraFin' => $horario->HoraFinal,
            ];
        });
        return response()->json($resultado);
    }
}
