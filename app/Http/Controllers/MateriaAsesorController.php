<?php

namespace App\Http\Controllers;
use App\Models\MateriasAsesor;
use Illuminate\Http\Request;

class MateriaAsesorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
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
    public function destroy($IdAsesor,$IdMateriaAsesor)
    {
        $materia = MateriasAsesor::find($IdMateriaAsesor);

        if(!$materia){
            return response()->json(['mensaje' => 'Materia no encontrada']);
        }

        $materia->delete();

        return response()->json(['mensaje' => 'Materia elimnada correctamente']);


    }
}
