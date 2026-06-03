<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nota extends Model
{
    protected $table = 'notas';
    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'id_cita_FK',
        'id_profesional_FK',
        'contenido',
        'privada',
    ];

    protected $casts = [
        'privada' => 'boolean',
    ];

    // Relación con la cita
    public function cita()
    {
        return $this->belongsTo(Cita::class, 'id_cita_FK');
    }

    // Relación con el profesional que escribió la nota
    public function profesional()
    {
        return $this->belongsTo(User::class, 'id_profesional_FK');
    }
}