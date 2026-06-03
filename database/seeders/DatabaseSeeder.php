<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Servicio;
use App\Models\Cita;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // LIMPIEZA SEGURA (IMPORTANTE)
        
        Cita::query()->delete();
        Servicio::query()->delete();
        User::query()->delete();

        
        // ADMIN
        
        $admin = User::create([
            'nombre' => 'Admin Principal',
            'apellidos' => 'Sistema',
            'email' => 'admin@ejemplo.com',
            'password' => Hash::make('12345678'),
            'rol' => 'nutricionista', // solo para compatibilidad de lógica actual
            'puede_gestionar' => true,
            'is_admin' => true,
        ]);


        // PROFESIONALES

        $nutri = User::create([
            'nombre' => 'Laura',
            'apellidos' => 'Nutrición',
            'email' => 'nutri1@ejemplo.com',
            'password' => Hash::make('12345678'),
            'rol' => 'nutricionista',
            'puede_gestionar' => false,
            'is_admin' => false,
        ]);

        $psico = User::create([
            'nombre' => 'Ana',
            'apellidos' => 'Psicología',
            'email' => 'psico1@ejemplo.com',
            'password' => Hash::make('12345678'),
            'rol' => 'psicólogo',
            'puede_gestionar' => false,
            'is_admin' => false,
        ]);

        $medico = User::create([
            'nombre' => 'Carlos',
            'apellidos' => 'Medicina',
            'email' => 'medico1@ejemplo.com',
            'password' => Hash::make('12345678'),
            'rol' => 'médico',
            'puede_gestionar' => false,
            'is_admin' => false,
        ]);


        // PACIENTES

        User::create([
            'nombre' => 'Paciente',
            'apellidos' => 'Uno',
            'email' => 'paciente1@ejemplo.com',
            'password' => Hash::make('12345678'),
            'rol' => 'paciente',
        ]);

        User::create([
            'nombre' => 'Paciente',
            'apellidos' => 'Dos',
            'email' => 'paciente2@ejemplo.com',
            'password' => Hash::make('12345678'),
            'rol' => 'paciente',
        ]);


        // SERVICIOS (1 por profesional)


         Servicio::create([
            'nombre' => 'Consulta Nutrición',
            'id_profesional_FK' => $admin->id,
            'tipo' => 'nutricionista',
        ]);

        Servicio::create([
            'nombre' => 'Consulta Nutrición',
            'id_profesional_FK' => $nutri->id,
            'tipo' => 'nutricionista',
        ]);

        Servicio::create([
            'nombre' => 'Consulta Psicología',
            'id_profesional_FK' => $psico->id,
            'tipo' => 'psicólogo',
        ]);

        Servicio::create([
            'nombre' => 'Consulta Médica',
            'id_profesional_FK' => $medico->id,
            'tipo' => 'médico',
        ]);
    }
}