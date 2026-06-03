<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    use HasFactory;

    protected $table = 'servicios';

    protected $fillable = [
        'nombre',
        'descripcion',
        'tipo',
        'id_profesional_FK'
    ];

    public $timestamps = false;

    public function citas()
    {
        return $this->hasMany(Cita::class, 'id_servicio_FK');
    }

    public function profesional()
    {
        return $this->belongsTo(User::class, 'id_profesional_FK');
    }
}
    