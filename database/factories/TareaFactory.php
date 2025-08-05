<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Maquina;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tarea>
 */
class TareaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $inicio = Carbon::instance($this->faker->dateTimeBetween('-1 week', 'now'));
        $termino = (clone $inicio)->addMinutes(rand(30, 120));
        $minutos = $inicio->diffInMinutes($termino);

        return [
            'maquina_id' => Maquina::inRandomOrder()->first()->id,
            'fecha_hora_inicio' => $inicio,
            'fecha_hora_termino' => $termino,
            'tiempo_empleado' => round($minutos / 60, 2),
            'tiempo_produccion' => null,
            //'estado' => 'PENDIENTE',  LINEA USADA PARA PRUEBAS
            'estado' => $this->faker->randomElement(['PENDIENTE', 'COMPLETADA']),
            'id_produccion' => null,
        ];
    }

}
