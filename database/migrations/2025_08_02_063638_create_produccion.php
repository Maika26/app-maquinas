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
        Schema::create('produccion', function (Blueprint $table) {
            $table->id(); //IDENTIFICADOR UNICO
            $table->decimal('tiempo_produccion', 5, 2); //SUMA TOTAL DEL TIEMPO_PRODUCCION DE 5 TAREAS
            $table->decimal('tiempo_inactividad', 5, 2); //TIEMPO DE INACTIVIDAD
            $table->dateTime('fecha_hora_inicio_inactividad')->nullable(); //FECHA Y HORA DE INICIO DEL PERIODO DE INACTIVIDAD
            $table->dateTime('fecha_hora_termino_inactividad')->nullable(); //FECHA Y HORA DE TERMINO DEL PERIODO DE INACTIVIDAD
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produccion');
    }
};
