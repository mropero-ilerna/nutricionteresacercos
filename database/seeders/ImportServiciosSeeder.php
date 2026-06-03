<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ImportServiciosSeeder extends Seeder
{
    public function run(): void
    {
        if (file_exists(database_path('seeders/servicios_data.json'))) {
            $servicios = json_decode(file_get_contents(database_path('seeders/servicios_data.json')), true);
            
            foreach ($servicios as $servicio) {
                DB::table('servicios')->insert([
                    'id' => $servicio['id'],
                    'nombre' => $servicio['nombre'],
                    'tipo' => $servicio['tipo'],
                    'descripcion' => $servicio['descripcion'],
                    'id_profesional_FK' => $servicio['id_profesional_FK'],
                    'created_at' => $servicio['created_at'],
                    'updated_at' => $servicio['updated_at'],
                ]);
            }
            
            $this->command->info("✅ Servicios importados: " . count($servicios));
        }
    }
}