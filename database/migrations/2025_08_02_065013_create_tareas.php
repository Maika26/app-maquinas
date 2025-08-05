<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tareas', function (Blueprint $table) {
            $table->id(); //IDENTIFICADOR UNICO

            //RELACION CON MAQUINAS
            $table->unsignedBigInteger('maquina_id'); // Relación con máquina (requerida)
            $table->foreign('maquina_id')->references('id')->on('maquinas')->onDelete('cascade');

            //RELACION CON PRODUCCION
            $table->unsignedBigInteger('id_produccion')->nullable();
            $table->foreign('id_produccion')->references('id')->on('produccion')->onDelete('set null');

            $table->dateTime('fecha_hora_inicio'); //FECHA Y HORA DE UNUCIO DE LA TAREA
            $table->dateTime('fecha_hora_termino'); //FECHA Y HORA DE TERMINO DE LA TAREA
            $table->decimal('tiempo_empleado', 5, 2); //TIEMPO TRANSCURRIDO ENTRE INICIO Y TERMINO EN HORAS
            $table->decimal('tiempo_produccion', 4, 2)->nullable(); //TIEMPO EMPLEADO X COEFICIENTE
            $table->enum('estado', ['PENDIENTE', 'COMPLETADA'])->default('PENDIENTE');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tareas');
    }
};
