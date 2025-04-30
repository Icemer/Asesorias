<?php

namespace App\Http\Controllers\reportes;
use App\Models\Materias;
use App\Models\MateriasAsesor;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class MateriasReportesController extends Controller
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

}
