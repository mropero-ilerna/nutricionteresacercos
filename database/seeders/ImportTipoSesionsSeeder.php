<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ImportTipoSesionsSeeder extends Seeder
{
    public function run(): void
    {
        if (file_exists(database_path('seeders/tipo_sesions_data.json'))) {
            $tipoSesions = json_decode(file_get_contents(database_path('seeders/tipo_sesions_data.json')), true);
            
            foreach ($tipoSesions as $tipo) {
                DB::table('tipo_sesions')->insert([
                    'id' => $tipo['id'],
                    'nombre' => $tipo['nombre'],
                    'descripcion' => $tipo['descripcion'],
                    'area' => $tipo['area'],
                    'duracion_minutos' => $tipo['duracion_minutos'],
                    'activa' => (bool) $tipo['activa'],
                    'created_at' => $tipo['created_at'],
                    'updated_at' => $tipo['updated_at'],
                ]);
            }
            
            $this->command->info("✅ Tipo Sesiones importados: " . count($tipoSesions));
        }
    }
}