<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarea;

class TareaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() //PARA LISTAR TODAS LAS TAREAS
    { //INCLUYE DATOS DE LA MAQUINA ASOCIADA A CADA TAREA
        $tareas = Tarea::with('maquina')->get();
        return response()->json($tareas);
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
    public function store(Request $request) //PARA CREAR UNA NUEVA TAREA
    {
        $request->validate([
            'maquina_id' => 'required|exists:maquinas,id',
            'fecha_hora_inicio' => 'required|date',
            'fecha_hora_termino' => 'required|date|after:fecha_hora_inicio',
            'estado' => 'required|in:PENDIENTE, COMPLETADA',
        ]);
        $tiempo_empleado = now()->parse($request->fecha_hora_inicio)->diffInMinutes(now()->parse($request->fecha_hora_termino));

        $tarea = Tarea::create([
            'maquina_id' => $request->maquina_id,
            'fecha_hora_inicio' => $request->fecha_hora_inicio,
            'fecha_hora_termino' => $request->fecha_hora_termino,
            'estado' => $request->estado,
            'tiempo_empleado' => $tiempo_empleado,
            'tiempo_produccion' => null,
            'id_produccion' => null
        ]);

        $tarea = Tarea::create($request->all());
        
        return response()->json([
            'message' => 'Tarea creada exitosamente',
            'data' => $tarea
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) //PARA MOSTRAR UNA TAREA ESPECIFICA
    {
        $tarea = Tarea::with('maquina')->findOrFail($id);

        return response()->json([
            'message' => 'Detalles de la tarea',
            'data' => $tarea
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
    public function update(Request $request, string $id) //PARA ACTUALIZAR UNA TAREA
    {
        $tarea = Tarea::findOrFail($id);

        $request->validate([
            'fecha_hora_inicio' => 'sometimes|required|date',
            'fecha_hora_termino' => 'sometimes|required|date|after:fecha_hora_inicio',
            'estado' => 'sometimes|required|in:PENDIENTE,COMPLETADA',
            'maquina_id' => 'sometimes|required|exists:maquinas,id',
        ]);

        $tarea->fill($request->all());

        if ($request->has(['fecha_hora_inicio', 'fecha_hora_termino'])) {
            $tarea->tiempo_empleado = now()->parse($request->fecha_hora_inicio)->diffInMinutes(now()->parse($request->fecha_hora_termino));
        }

        $tarea->save();

        return response()->json([
            'message' => 'Tarea actualizada exitosamente.',
            'data' => $tarea
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id) //PARA ELIMINAR UNA TAREA
    {
        $tarea = Tarea::findOrFail($id);
        $tarea->delete();

        return response()->json([
            'message' => 'Tarea eliminada exitosamente.'
        ], 204);
    }
}
