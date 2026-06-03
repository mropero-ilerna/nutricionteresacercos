<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    protected $table = 'horarios';
    
    protected $fillable = [
        'id_profesional_FK',
        'dia_semana',
        'hora_inicio',
        'hora_fin',
        'activo'
    ];
    
    protected $casts = [
        'activo' => 'boolean',
        'hora_inicio' => 'datetime:H:i',
        'hora_fin' => 'datetime:H:i'
    ];
    
    public function profesional()
    {
        return $this->belongsTo(User::class, 'id_profesional_FK');
    }
}