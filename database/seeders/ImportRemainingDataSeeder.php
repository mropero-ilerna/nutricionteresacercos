<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ImportRemainingDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1º HORARIOS (independientes)
        if (file_exists(database_path('seeders/horarios_data.json'))) {
            $horarios = json_decode(file_get_contents(database_path('seeders/horarios_data.json')), true);
            foreach ($horarios as $horario) {
                unset($horario['id']);
                if (isset($horario['activo'])) $horario['activo'] = (bool) $horario['activo'];
                DB::table('horarios')->insert($horario);
            }
            $this->command->info("✅ Horarios importados: " . count($horarios));
        }

        // 2º CITAS (antes que notas, porque las notas las referencian)
        if (file_exists(database_path('seeders/citas_data.json'))) {
            $citas = json_decode(file_get_contents(database_path('seeders/citas_data.json')), true);
            foreach ($citas as $cita) {
                unset($cita['id']);
                DB::table('citas')->insert($cita);
            }
            $this->command->info("✅ Citas importadas: " . count($citas));
        }

        // 3º NOTAS (último, porque referencian a citas)
        if (file_exists(database_path('seeders/notas_data.json'))) {
            $notas = json_decode(file_get_contents(database_path('seeders/notas_data.json')), true);
            foreach ($notas as $nota) {
                unset($nota['id']);
                if (isset($nota['privada'])) $nota['privada'] = (bool) $nota['privada'];
                DB::table('notas')->insert($nota);
            }
            $this->command->info("✅ Notas importadas: " . count($notas));
        }
    }
}