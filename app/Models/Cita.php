<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Servicio;
use Carbon\Carbon;

class Cita extends Model
{
    // Modelo para representar las citas en la aplicación.
    use HasFactory;

    protected $table = 'citas';

    protected $fillable = [
    'id_usuario_FK',
    'id_profesional_FK',
    'id_servicio_FK',
    'id_tipo_sesion_FK',  
    'fecha',
    'tipo',
    'estado',
];


protected $casts = [
    'fecha' => 'datetime',  // ← Esto es importante para que Laravel maneje la conversión
    'id_usuario_FK' => 'integer',
    'id_profesional_FK' => 'integer',
    'id_servicio_FK' => 'integer',
    'id_tipo_sesion_FK' => 'integer',
];

    // Relación con TipoSesion
public function tipoSesion()
{
    return $this->belongsTo(TipoSesion::class, 'id_tipo_sesion_FK');
}

    // Relación con paciente
   public function paciente()
    {
        return $this->belongsTo(User::class, 'id_usuario_FK')
            ->withDefault([
                'email' => 'Paciente eliminado',
                'nombre' => '---',
            ]);
    }

    // Relación con profesional
    public function profesional()
    {
        return $this->belongsTo(User::class, 'id_profesional_FK');
    }

    // Relación con servicio
    public function servicio()
    {
        return $this->belongsTo(Servicio::class, 'id_servicio_FK');
    }


    // Accessor para formato de fecha y hora completo 

    public function getFormatoCompletoAttribute()
    {
        $inicio = Carbon::parse($this->fecha);

        $duracion = $this->servicio?->duracion ?? 30; // Duración dinámica (si no hay servicio → fallback 30 min)

        $fin = $inicio->copy()->addMinutes($duracion);

        return $inicio->format('d/m/Y') . ' · ' .
            $inicio->format('H:i') . ' - ' .
            $fin->format('H:i');
    }
}
