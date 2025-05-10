<?php

namespace App\Http\Controllers\reportes;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class asesoradoReportesController extends Controller
{
    public function VerAsesoresFavoritos(){

        $idAsesorado = Auth::user()->asesorado->IdAsesorado;

        $result = DB::table('asesores_favoritos as af')
            ->join('asesores as a','af.IdAsesor', '=', 'a.IdAsesor')
            ->where('IdAsesorado',$idAsesorado)
            ->select([
                'a.IdAsesor as ID',
                'a.Nombre as nombreAsesor'
            ])
            ->get();
        return response()->json($result);
    }
}
