<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produccion;

class ProduccionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() //PARA LISTAR TODAS LAS PRODUCCIONES
    { 
        $producciones = Produccion::all();
        return response()->json($producciones);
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
    public function show(string $id) //PARA MOSTRAR UNA PRODUCCION ESPECIFICA
    {
        $produccion = Produccion::findOrFail($id);
        return response()->json($produccion);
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
    public function destroy(string $id) //PARA ELIMINAR UNA PRODUCCION ESPECIFICA
    {
        $produccion = Produccion::findOrFail($id);
        $produccion->delete();
        return response()->json([
            'message' => 'Producción eliminada exitosamente'
        ]);
    }
}
