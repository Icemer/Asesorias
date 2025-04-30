<?php

namespace App\Http\Controllers\reportes;
use App\Models\HorariosAsesor; 
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HorarioReportesController extends Controller
{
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
