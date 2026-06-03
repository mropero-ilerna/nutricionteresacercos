<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = [
        'nombre',
        'slug',
        'puede_gestionar_citas',
        'puede_ver_historial',
        'puede_gestionar_pacientes'
    ];

    protected $casts = [
        'puede_gestionar_citas' => 'boolean',
        'puede_ver_historial' => 'boolean',
        'puede_gestionar_pacientes' => 'boolean',
    ];
}