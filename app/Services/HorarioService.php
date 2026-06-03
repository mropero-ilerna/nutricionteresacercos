<?php

namespace App\Services;

use App\Models\Cita;
use App\Models\User;
use Carbon\Carbon;

class HorarioService
{
    // Servicio para gestionar la lógica de horarios y disponibilidad de citas.

    public function getHorarios()
    {
        return [

            // NUTRICIÓN Y ADMIN (mismo horario)
            'nutricionista' => [
                1 => [["10:00", "20:00"]], // Lunes
                2 => [["15:00", "20:00"]], // Martes
                3 => [["10:00", "20:00"]], // Miércoles
                4 => [["10:00", "20:00"]], // Jueves
                5 => [["10:00", "15:00"]], // Viernes
            ],

            // PSICOLOGÍA
            'psicólogo' => [
                1 => [["09:30", "10:30"], ["17:30", "20:00"]], // Lunes
                2 => [["09:30", "10:30"]], // Martes
                3 => [["09:30", "10:30"], ["17:30", "20:00"]], // Miércoles
            ],

            // MÉDICO (sin citas)
            'médico' => []
        ];
    }


    // HORAS DISPONIBLES

   public function horasDisponibles(Request $request)
{
    $profesional = User::find($request->id_profesional_FK);
    $fecha = $request->fecha; // Formato: Y-m-d

    if (!$profesional || $profesional->rol === 'médico') {
        return response()->json([]);
    }

    // 1️⃣ Obtener el horario del profesional para ese día de la semana
    $diaSemana = strtolower(\Carbon\Carbon::parse($fecha)->dayName); // ej: 'monday'
    
    // Mapeo de nombres en inglés a español
    $diasMap = [
        'monday' => 'lunes', 'tuesday' => 'martes', 'wednesday' => 'miercoles',
        'thursday' => 'jueves', 'friday' => 'viernes', 'saturday' => 'sabado', 'sunday' => 'domingo'
    ];
    $diaEs = $diasMap[$diaSemana] ?? null;

    $horario = \App\Models\Horario::where('id_profesional_FK', $profesional->id)
        ->where('dia_semana', $diaEs)
        ->where('activo', true)
        ->first();

    // Si no tiene horario configurado para ese día → no hay horas disponibles
    if (!$horario) {
        return response()->json([]);
    }

    // 2️⃣ Generar horas disponibles dentro de su horario
    $inicio = \Carbon\Carbon::parse($horario->hora_inicio);
    $fin = \Carbon\Carbon::parse($horario->hora_fin);
    $intervalo = 30; // minutos por cita

    $horas = [];
    $actual = clone $inicio;

    while ($actual < $fin) {
        // 🔒 No mostrar horas pasadas si es hoy
        if ($fecha === now()->format('Y-m-d') && $actual <= now()) {
            $actual->addMinutes($intervalo);
            continue;
        }

        // 🔒 Verificar si ya hay una cita en ese slot
        $existeCita = \App\Models\Cita::where('id_profesional_FK', $profesional->id)
            ->whereDate('fecha', $fecha)
            ->whereTime('fecha', '>=', $actual->format('H:i:00'))
            ->whereTime('fecha', '<', $actual->copy()->addMinutes($intervalo)->format('H:i:00'))
            ->where('estado', 'pendiente')
            ->exists();

        if (!$existeCita) {
            $horas[] = $actual->format('H:i');
        }

        $actual->addMinutes($intervalo);
    }

    return response()->json($horas);
}

    /*
    |--------------------------------------------------------------------------
    | DÍAS DISPONIBLES
    |--------------------------------------------------------------------------
    | - Devuelve próximos 14 días con al menos un hueco libre
    */

   public function diasDisponibles(User $profesional)
{
    $hoy = Carbon::today();
$fin = $hoy->copy()->addYear(2); // 1 año completo    $dias = [];
    
    $fechaActual = $hoy->copy();
    
    while ($fechaActual <= $fin) {
        // Solo días laborables (Lunes a Viernes)
        if ($fechaActual->dayOfWeek >= 1 && $fechaActual->dayOfWeek <= 5) {
            
            $horas = $this->horasDisponibles($profesional, $fechaActual->format('Y-m-d'));
            
            // Solo añadimos días con disponibilidad real
            if (count($horas) > 0) {
                $dias[] = $fechaActual->format('Y-m-d');
            }
        }
        
        $fechaActual->addDay();
    }
    
    return $dias;
}
}