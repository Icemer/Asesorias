<?php

namespace App\Http\Controllers\procesos;
use App\Models\HorariosAsesor; 
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class HorariosProcesosController extends Controller
{
    public function EliminarHorario($IdHorario){

        $IdAsesor = Auth::user()->asesor->IdAsesor;

        $horario = HorariosAsesor::find($IdHorario);

        if (!$horario){
            return response()->json(['mensaje' => 'Horario no encontrado'],404);
        }
        
        if ((int) $horario->IdAsesor !== (int) $IdAsesor){
            return response()->json(['mensaje' => 'No tienes permiso para eliminar este usuario'],403);
        }

        try
        {
            $horario->delete();
            return response()->json(['mensaje' => 'Horario eliminado correctamente'],200);

        }
        catch(\Exception $e){
            return response()->json(['mensaje' => 'Ocurrió un error al eliminar el horario',
            'error' => $e->getMessage()],500);
        }
        

        

    }
}
