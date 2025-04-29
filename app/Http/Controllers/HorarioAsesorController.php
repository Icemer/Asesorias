<?php
namespace App\Http\Controllers;
use App\Models\HorariosAsesor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class HorarioAsesorController extends Controller
{
   
    public function index($IdAsesor){
        $horarios = HorariosAsesor::where('IdAsesor',$IdAsesor)->get();

        if($horarios->isEmpty()){
            return response()->json(['mensaje' => 'No hay horarios registrados'], 404);
        }
        return response()->json($horarios);
    }



    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($IdAsesor, $horarioId)
    {

        $horario = HorariosAsesor::find($horarioId);
        
        if (!$horario){
            return response()->json(['mensaje' => 'Horario no encontrado'], 404);
        }

        if ($horario->IdAsesor !== (int)$IdAsesor){
            return response()->json(['mensaje' => 'No tienes permiso para eliminar este horario'],404);

        } 

        if ($horario->solicitudes()->exists()) {
            return response()->json(['mensaje' => 'No puedes eliminar este horario porque ya tiene solicitudes registradas'], 409);
        }
        

        $horario->delete();

        return response()->json(['mensaje' => 'Horario eliminado correctamente'],200);
    }

    
}