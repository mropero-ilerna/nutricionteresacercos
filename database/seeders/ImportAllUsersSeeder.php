<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ImportAllUsersSeeder extends Seeder
{
    public function run(): void
    {
        if (file_exists(database_path('seeders/all_users_data.json'))) {
            $users = json_decode(file_get_contents(database_path('seeders/all_users_data.json')), true);
            
            foreach ($users as $user) {
                DB::table('users')->insert([
                    'id' => $user['id'],
                    'nombre' => $user['nombre'],
                    'apellidos' => $user['apellidos'],
                    'email' => $user['email'],
                    'telefono' => $user['telefono'],
                    'password' => $user['password'],
                    'rol' => $user['rol'],
                    'puede_gestionar' => (bool) $user['puede_gestionar'],
                    'fecha_registro' => $user['fecha_registro'],
                    'created_at' => $user['created_at'],
                    'updated_at' => $user['updated_at'],
                    'is_admin' => (bool) $user['is_admin'],
                    'force_password_change' => (bool) $user['force_password_change'],
                ]);
            }
            
            $this->command->info("✅ Todos los usuarios importados: " . count($users));
        }
    }
}