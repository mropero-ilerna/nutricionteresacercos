<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Cita;
use Carbon\Carbon;

class CompletarCitasPasadas extends Command
{
    protected $signature = 'citas:completar-pasadas';
    protected $description = 'Actualiza automáticamente el estado de las citas cuya hora ya pasó a "completada"';

    public function handle()
    {
        // Busca citas pendientes cuya fecha/hora sea menor a AHORA MISMO
        $actualizadas = Cita::where('estado', 'pendiente')
            ->where('fecha', '<', now())
            ->update(['estado' => 'completada']);

        if ($actualizadas > 0) {
            $this->info("✅ Se completaron automáticamente {$actualizadas} cita(s) pasada(s).");
        } else {
            $this->info("ℹ️ No hay citas pendientes que hayan pasado su horario.");
        }

        return Command::SUCCESS;
    }
}