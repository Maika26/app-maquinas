<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Maquina;

class MaquinaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() //PARA LISTAR TODAS LAS MAQUINAS
    {
        $maquinas = Maquina::all(); 
        return response()->json($maquinas);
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
    public function store(Request $request) //PARA CREAR UNA NUEVA MAQUINA
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'coeficiente' => 'required|numeric|min:1|max:3',
        ]);
        $maquina = Maquina::create($request->all());
        return response()->json([
            'message' => 'Máquina creada exitosamente',
            'data' => $maquina
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Maquina $maquina) //PARA MOSTRAR UNA MAQUINA ESPECIFICA
    {
        return response()->json([
            'message' => 'Detalles de la máquina',
            'data' => $maquina
        ]);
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
    public function update(Request $request, string $id) //PARA ACTUALIZAR UNA MAQUINA
    {
        $maquina = Maquina::findOrFail($id);
        $validated = $request->validate([
            'nombre' => 'sometimes|required|string|max:255',
            'coeficiente' => 'sometimes|required|numeric|min:1|max:3',
        ]);

        $maquina->update($validated);
        return response()->json([
            'message' => 'Máquina actualizada exitosamente',
            'data' => $maquina
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Maquina $maquina) //PARA ELIMINAR UNA MAQUINA
    {
        $maquina->delete();
        return response()->json([
            'message' => 'Máquina eliminada exitosamente'
        ], 204);
    }
    
}
