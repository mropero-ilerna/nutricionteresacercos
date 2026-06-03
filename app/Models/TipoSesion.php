<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoSesion extends Model
{
    protected $table = 'tipo_sesions';

    protected $fillable = [
        'nombre',
        'descripcion',
        'area',
        'duracion_minutos',
        'precio',
        'activa',
    ];

    protected $casts = [
        'activa' => 'boolean',
        'duracion_minutos' => 'integer',
    ];

    // ✅ AÑADIR ESTA RELACIÓN
    public function citas()
    {
        return $this->hasMany(Cita::class, 'id_tipo_sesion_FK');
    }
}