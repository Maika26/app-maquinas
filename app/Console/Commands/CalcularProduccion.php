<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Maquina;
use App\Models\Tarea;
use App\Models\Produccion;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CalcularProduccion extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    // FIRMA DEL COMANDO
    protected $signature = 'app:calcular-produccion';

    /**
     * The console command description.
     *
     * @var string
     */
    // DESCRIPCION DEL COMANDO
    protected $description = 'Calcular producción y periodo de inactividad';

    /**
     * Execute the console command.
     */
    // LOGICA DEL COMANDO
    public function handle()
    {
        $this->info('Ejecutando cálculo de producción...');
        // OBTENER TODAS LAS MAQUINAS CON SUS TAREAS EN ESTADO PENDIENTE
        $maquinas = Maquina::with(['tareas' => function($query){
            $query->where('estado', 'PENDIENTE')->orderBy('fecha_hora_inicio'); // ORDENAR POR FECHA DE INICIO
        }])->get();
        // RECORRER CADA MAQUINA
        foreach ($maquinas as $maquina) {
            $tareasPendientes = $maquina->tareas;
            // SI HAY 5 O MAS TAREAS
            if ($tareasPendientes->count() >= 5) {
                // TOMAR LAS TAREAS PENDIENTES
                $tareas = $tareasPendientes->take(5);
                // INICIAR CALCULO DE TIEMPO DE PRODUCCION
                $totalProduccion = 0;

                DB::beginTransaction();
                try {
                    //RECORRER LAS TAREAS Y CALCULAR TIEMPO EMPLEADO Y TIEMPO DE PRODUCCION
                    foreach ($tareas as $tarea){
                        $tiempo_empleado = round(Carbon::parse($tarea->fecha_hora_inicio)->floatDiffInHours(Carbon::parse($tarea->fecha_hora_termino)), 2);
                        $tiempo_produccion = round($tiempo_empleado * $maquina->coeficiente, 2);
                        // ACTUALIZAR CADA TAREA CAMBIANDO EL ESTADO A COMPLETADA
                        // Y ASIGNANDO TIEMPO EMPLEADO Y TIEMPO DE PRODUCCION
                        $tarea->update([
                            'tiempo_empleado' => $tiempo_empleado,
                            'tiempo_produccion' => $tiempo_produccion,
                            'estado' => 'COMPLETADA'
                        ]);
                        $totalProduccion += $tiempo_produccion;
                    }
                    // CREAR UN NUEVO REGISTRO EN TABLA PRODUCCION
                    $produccion = Produccion::create([
                        'tiempo_produccion' => $totalProduccion,
                        'tiempo_inactividad' => 0,
                        'fecha_hora_inicio_inactividad' => null,
                        'fecha_hora_termino_inactividad' => null,
                    ]);
                    // ASIGNAR ID PRODUCCION A TAREAS
                    foreach ($tareas as $tarea) {
                        $tarea->update(['id_produccion' => $produccion->id]);
                    }
                    // CALCULAR INACTIVIDAD LLAMANDO AL METODO CALCULAR INACTIVIDAD
                    $datosInactividad = $this->calcularInactividad($tareas->last()->fecha_hora_termino, $totalProduccion);
                    // ACTUALIZAR PRODUCCION
                    $produccion->update($datosInactividad);
                    DB::commit();

                    $this->info("Producción registrada correctamente para la máquina id {$maquina->id}.");


                } catch (\Exception $e) {
                    DB::rollBack();
                    $this->error("Error al registrar la producción para la máquina id {$maquina->id}: " . $e->getMessage());
                }
            } else {
                $this->info("Máquina ID {$maquina->id} no tiene suficientes tareas pendientes ({$tareasPendientes->count()}).");
            }  
        }
    }
    // METODO PARA CALCULAR INACTIVIDAD
    private function calcularInactividad($ultimaFecha, $totalProduccion){
        // INICIALIZAR VARIABLES, INICIO DE INACTIVIDAD DESDE EL SIGUIENTE DIA HABIL DESPUES DE LA ULTIMA TAREA
        $inicio = Carbon::parse($ultimaFecha)->nextWeekday();
        $acumulado = 0;
        $penalizacion = 0;
        $inicioInactividad = null;
        $terminoInactividad = null;

        while ($acumulado < $totalProduccion) {
            if (in_array($inicio->dayOfWeekIso, [6, 7])) { // SALTAR FIN DE SEMANA (SABADO Y DOMINGO)
                $inicio->addDay();
                continue;
            }

            $inicioDia = clone $inicio;
            $finDia = clone $inicio;

            if (!$inicioInactividad) {
                // DIA 1: HORA ALEATORIA ENTRE 09:00 y 14:00
                $horaInicio = rand(9, 14);
                $minutoInicio = [0, 15, 30, 45][rand(0, 3)];
                $inicioDia->setTime($horaInicio, $minutoInicio);
                $finDia->setTime(16, 0);
            } else {
                // DIA SIGUIENTE
                $inicioDia->setTime(9, 0);
                $finDia->setTime(16, 0);
            }

            $duracion = $inicioDia->floatDiffInHours($finDia);
            $horasEfectivas = $duracion;

            // PENALIZACIONES
            if ($inicio->dayOfWeekIso == 3) { // MIERCOLES
                $horasEfectivas -= 2.5;
                $penalizacion = 2.5;
            } elseif ($duracion < 5) { // MENOS DE 5 HORAS
                $horasEfectivas -= 1.5;
                $penalizacion = 1.5;
            }
            
            if (!$inicioInactividad) {
                $inicioInactividad = $inicioDia->copy();
            }

            $acumulado += $horasEfectivas;
            $terminoInactividad = $inicioDia->copy()->addHours($horasEfectivas);

            if ($totalProduccion - $acumulado <= $penalizacion) break;

            $inicio->addDay();
        }

        return [
            'fecha_hora_inicio_inactividad' => $inicioInactividad,
            'fecha_hora_termino_inactividad' => $terminoInactividad,
            'tiempo_inactividad' => round($acumulado, 2)
        ];

    }
}
