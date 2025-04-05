<?php

namespace App\Http\Controllers;

use App\Models\Asesores;
use Illuminate\Http\Request;
use App\Http\Requests\StoreAsesoresRequest;
use App\Http\Requests\UpdateAsesoresRequest;
use Illuminate\Support\Facades\DB;
//HOLA SOY ACABO DE COMENTAR ESTO
    class AsesoresController extends Controller
{


    public function materiasAprobadas(Request $request)
    {
        $noCuenta = $request->query('Nocuenta');

        //verificar si el alumno existe
        $alumno = DB::table('alumnos')->where('NoCuenta',$noCuenta)->First();

        if (!$alumno) {
            return response()->json([
                'error' => 'Alumno no encontrado.'
            ], 404);
        }

        $materias = DB::table('calificaciones')
            ->join('materias', 'calificaciones.IdMateria', '=', 'materias.IdMateria')
            ->where('calificaciones.NoCuenta', $noCuenta)
            ->where('calificaciones.Calificacion', '>=', 9)
            ->where('materias.IdCarrera', $alumno->IdCarrera)
            ->select('materias.IdMateria as id', 'materias.Nombre')
            ->distinct()
            ->get();

            return response()->json($materias);
}
   
    public function index()
    {
        return response()->json(Asesores::all(),200);
    }

    public function store(StoreAsesoresRequest $request)
    {
        return response()->json(Asesores::create($request->all()),201);
    }

    public function show(Asesores $asesore)
    {
        return response()->json($asesore,200);
    }

    public function update(UpdateAsesoresRequest $request, Asesores $asesore)
    {
        return response()->json($asesore->update($request->all()),200);
    }

    public function destroy(Asesores $asesore)
    {
        return response()->json($asesore->delete(),200);
    }
}
