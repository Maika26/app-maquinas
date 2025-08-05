<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tarea extends Model
{
    protected $fillable = [
        'maquina_id', 
        'id_produccion', 
        'fecha_hora_inicio', 
        'fecha_hora_termino', 
        'tiempo_empleado', 
        'tiempo_produccion', 
        'estado'
    ];
    use HasFactory;
    //RELACION ENTRE TAREA Y MAQUINA, UNA TAREA PERTENECE A UNA MAQUINA
    public function maquina(){
        return $this->belongsTo(Maquina::class);
    }

}
