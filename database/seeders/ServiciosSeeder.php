<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Servicio;

class ServiciosSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                "nombre" => "Consulta Nutrición",
                "descripcion" => null,
                "id_profesional_FK" => 1,
                "created_at" => null,
                "updated_at" => null,
                "tipo" => "nutricionista"
            ],
            [
                "nombre" => "Consulta Nutrición",
                "descripcion" => null,
                "id_profesional_FK" => 2,
                "created_at" => null,
                "updated_at" => null,
                "tipo" => "nutricionista"
            ],
            [
                "nombre" => "Consulta Psicología",
                "descripcion" => null,
                "id_profesional_FK" => 3,
                "created_at" => null,
                "updated_at" => null,
                "tipo" => "psicólogo"
            ],
            [
                "nombre" => "Consulta Médica",
                "descripcion" => null,
                "id_profesional_FK" => 4,
                "created_at" => null,
                "updated_at" => null,
                "tipo" => "médico"
            ]
        ];

        foreach ($data as $item) {
            unset($item['id']);
            Servicio::create($item);
        }
        
        $this->command->info("✅ Servicios: " . count($data) . " registros insertados");
    }
}