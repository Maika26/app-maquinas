<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Maquina extends Model
{
    protected $fillable = ['nombre', 'coeficiente'];
    use HasFactory;
    //RELACION ENTRE MAQUINA Y TAREA, UNA MAQUINA TIENE MUCHAS TAREAS
    public function tareas(){
        return $this->hasMany(tarea::class);
    }

}
