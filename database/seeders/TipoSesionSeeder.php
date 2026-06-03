<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TipoSesionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    $tipos = [
        [
            'nombre' => 'Relación con la comida',
            'descripcion' => 'Espacio para entender y transformar cómo te relacionas con la comida, atendiendo emociones, conductas y pensamientos que pueden influir en tus elecciones alimentarias.',
            'area' => 'conjunta',
            'duracion_minutos' => 60,
            'activa' => true,
        ],
        [
            'nombre' => 'Alimentación emocional',
            'descripcion' => 'Sesión conjunta (psicóloga + nutricionista) para trabajar ansiedad, estrés y su influencia en hábitos alimentarios. Duración: 40 min. Frecuencia: 2 consultas/mes.',
            'area' => 'conjunta',
            'duracion_minutos' => 40,
            'activa' => true,
        ],
        [
            'nombre' => 'Alergias e intolerancias, SIBO',
            'descripcion' => 'Evaluación y manejo nutricional de alergias, intolerancias y sobrecrecimiento bacteriano.',
            'area' => 'nutricion',
            'duracion_minutos' => 40,
            'activa' => true,
        ],
        [
            'nombre' => 'Nutrición deportiva',
            'descripcion' => 'Planificación nutricional para optimizar rendimiento deportivo y recuperación.',
            'area' => 'nutricion',
            'duracion_minutos' => 40,
            'activa' => true,
        ],
        [
            'nombre' => 'Pérdida de peso',
            'descripcion' => 'Acompañamiento personalizado para alcanzar objetivos de peso de forma saludable.',
            'area' => 'nutricion',
            'duracion_minutos' => 40,
            'activa' => true,
        ],
        [
            'nombre' => 'Sesiones familiares',
            'descripcion' => 'Orientación nutricional para familias, incluyendo educación alimentaria infantil.',
            'area' => 'nutricion',
            'duracion_minutos' => 40,
            'activa' => true,
        ],
        [
            'nombre' => 'Nutrición clínica y patologías',
            'descripcion' => 'Manejo nutricional de condiciones médicas: diabetes, hipertensión, enfermedades digestivas, etc.',
            'area' => 'nutricion',
            'duracion_minutos' => 40,
            'activa' => true,
        ],
        [
            'nombre' => 'Psicología clínica',
            'descripcion' => 'Atención psicológica individual para manejo de emociones, ansiedad, depresión y bienestar mental.',
            'area' => 'psicologia',
            'duracion_minutos' => 50,
            'activa' => true,
        ],
    ];

    foreach ($tipos as $tipo) {
        \App\Models\TipoSesion::create($tipo);
    }
}
}
