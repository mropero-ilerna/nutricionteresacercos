<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                "nombre" => "Admin Principal",
                "apellidos" => "Sistema",
                "email" => "admin@ejemplo.com",
                "telefono" => null,
                "password" => Hash::make('12345678'), // Contraseña por defecto
                "rol" => "nutricionista",
                "puede_gestionar" => true,
                "fecha_registro" => null,
                "created_at" => "2026-06-01T07:08:54.000000Z",
                "updated_at" => "2026-06-01T07:08:54.000000Z",
                "is_admin" => true,
                "force_password_change" => false
            ],
            [
                "nombre" => "Laura",
                "apellidos" => "Nutrición",
                "email" => "nutri1@ejemplo.com",
                "telefono" => null,
                "password" => Hash::make('12345678'), // Contraseña por defecto
                "rol" => "nutricionista",
                "puede_gestionar" => false,
                "fecha_registro" => null,
                "created_at" => "2026-06-01T07:08:54.000000Z",
                "updated_at" => "2026-06-01T07:08:54.000000Z",
                "is_admin" => false,
                "force_password_change" => false
            ],
            [
                "nombre" => "Ana",
                "apellidos" => "Psicología",
                "email" => "psico1@ejemplo.com",
                "telefono" => null,
                "password" => Hash::make('12345678'), // Contraseña por defecto
                "rol" => "psicólogo",
                "puede_gestionar" => false,
                "fecha_registro" => null,
                "created_at" => "2026-06-01T07:08:54.000000Z",
                "updated_at" => "2026-06-01T07:08:54.000000Z",
                "is_admin" => false,
                "force_password_change" => false
            ],
            [
                "nombre" => "Carlos",
                "apellidos" => "Medicina",
                "email" => "medico1@ejemplo.com",
                "telefono" => null,
                "password" => Hash::make('12345678'), // Contraseña por defecto
                "rol" => "médico",
                "puede_gestionar" => false,
                "fecha_registro" => null,
                "created_at" => "2026-06-01T07:08:54.000000Z",
                "updated_at" => "2026-06-01T07:08:54.000000Z",
                "is_admin" => false,
                "force_password_change" => false
            ],
            [
                "nombre" => "Paciente",
                "apellidos" => "Uno",
                "email" => "paciente1@ejemplo.com",
                "telefono" => null,
                "password" => Hash::make('12345678'), // Contraseña por defecto
                "rol" => "paciente",
                "puede_gestionar" => false,
                "fecha_registro" => null,
                "created_at" => "2026-06-01T07:08:55.000000Z",
                "updated_at" => "2026-06-01T07:08:55.000000Z",
                "is_admin" => false,
                "force_password_change" => false
            ],
            [
                "nombre" => "Paciente",
                "apellidos" => "Dos",
                "email" => "paciente2@ejemplo.com",
                "telefono" => null,
                "password" => Hash::make('12345678'), // Contraseña por defecto
                "rol" => "paciente",
                "puede_gestionar" => false,
                "fecha_registro" => null,
                "created_at" => "2026-06-01T07:08:55.000000Z",
                "updated_at" => "2026-06-01T07:08:55.000000Z",
                "is_admin" => false,
                "force_password_change" => false
            ]
        ];

        foreach ($data as $item) {
            unset($item['id']);
            User::create($item);
        }
        
        $this->command->info("✅ Users: " . count($data) . " registros insertados");
        $this->command->info("🔑 Contraseña por defecto para todos: 12345678");
    }
}