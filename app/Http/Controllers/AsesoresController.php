<?php

namespace App\Http\Controllers;

use App\Models\Asesores;
use Illuminate\Http\Request;
use App\Http\Requests\StoreAsesoresRequest;
use App\Http\Requests\UpdateAsesoresRequest;
//HOLA SOY ACABO DE COMENTAR ESTO
    class AsesoresController extends Controller
{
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
