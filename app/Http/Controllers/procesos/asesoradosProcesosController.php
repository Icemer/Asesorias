<?php

namespace App\Http\Controllers\procesos;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistroUsuarioRequest;
use App\Http\Requests\RegistrarHorarioAsesorRequest;
use App\Http\Requests\RegistrarSolicitarAsesoriaRequest;
use App\Http\Requests\ConfirmarSolicitudAsesoriaRequest;
use App\Models\User;
use App\Models\Alumnos;
use App\Models\Asesores;
use App\Models\Asesorados;
use App\Models\HorariosAsesor;
use App\Models\SolicitudesAsesoria;
use App\Models\Materias;
use App\Models\Asesorias;
use App\Models\Carreras;
use App\Models\AsesoresFavoritos;
use App\Notifications\SolicitudAsesoriaRecibida;
use App\Models\MateriasAsesor;
use App\Traits\NombreCompletoTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Notifications\RegistroExitoso;

class asesoradosProcesosController extends Controller
{
    public function AgregarUsuarioFavorito(Request $request)
{
    $request->validate([
        'IdAsesor' => 'required|exists:asesores,IdAsesor',
    ]);

    $asesorado = Auth::user()->asesorado;
    $IdAsesorado = $asesorado->IdAsesorado;
    $IdAsesor = $request->IdAsesor;

    $existe = AsesoresFavoritos::where('IdAsesorado', $IdAsesorado)
        ->where('IdAsesor', $IdAsesor)
        ->exists();

    if ($existe) {
        return response()->json([
            'mensaje' => 'Ya has agregado a este asesor como favorito.',
        ], 200);
    }

    $asesorFavorito = AsesoresFavoritos::create([
        'IdAsesorado' => $IdAsesorado,
        'IdAsesor' => $IdAsesor,
    ]);

    return response()->json([
        'mensaje' => 'Asesor agregado a favoritos correctamente.',
        'favorito' => $asesorFavorito
    ], 201);
}


    public function eliminarFavorito($asesorId)
{
    // Obtener el asesorado logeado
    $asesorado = Auth::user()->asesorado;

    // Eliminar el asesor favorito
    $asesorado->favoritos()->detach($asesorId);

    return response()->json(['message' => 'Asesor eliminado de favoritos'], 200);
}

}
