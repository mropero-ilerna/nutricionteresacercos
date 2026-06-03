<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Cita;
use App\Models\Horario;
use App\Models\Nota;
use App\Models\Role;
use App\Models\Servicio;
use App\Models\TipoSesion;

class ExportToSeeders extends Command
{
    protected $signature = 'export:to-seeders';
    protected $description = 'Export data from MySQL to seeders for PostgreSQL';

    public function handle()
    {
        $this->info('Exportando datos...');
        
        $this->exportModel(User::class, 'Users');
        $this->exportModel(Role::class, 'Roles');
        $this->exportModel(Servicio::class, 'Servicios');
        $this->exportModel(TipoSesion::class, 'TipoSesions');
        $this->exportModel(Cita::class, 'Citas');
        $this->exportModel(Horario::class, 'Horarios');
        $this->exportModel(Nota::class, 'Notas');
        
        $this->info('✅ Datos exportados correctamente a database/seeders/');
    }

    private function exportModel($model, $name)
    {
        $this->info("📦 Exportando {$name}...");
        
        $collection = $model::all();
        $data = $collection->toArray();
        
        if (count($data) === 0) {
            $this->warn("  ⚠️  {$name} está vacío");
            return;
        }
        
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        
        $content = "<?php\n\nnamespace Database\Seeders;\n\nuse Illuminate\Database\Seeder;\nuse {$model};\n\nclass {$name}Seeder extends Seeder\n{\n    /**\n     * Run the database seeds.\n     */\n    public function run(): void\n    {\n        \$data = {$json};\n\n        foreach (\$data as \$item) {\n            // Eliminar 'id' para evitar conflictos de autoincremento en PostgreSQL\n            unset(\$item['id']);\n            \n            // Convertir booleanos si es necesario\n            if (isset(\$item['activa']) || isset(\$item['activo'])) {\n                \$item['activa'] = (bool) \$item['activa'];\n            }\n            \n            {$model}::create(\$item);\n        }\n        \n        \$this->command->info(\"  ✅ {$name}: \" . count(\$data) . \" registros insertados\");\n    }\n}\n";
        
        $path = database_path("seeders/{$name}Seeder.php");
        file_put_contents($path, $content);
    }
}