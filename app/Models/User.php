<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Cita;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'nombre',
        'apellidos',
        'email',
        'password',
        'telefono',
        'rol',
        'puede_gestionar',
        'is_admin', // IMPORTANTE
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_admin' => 'boolean', // CLAVE
         'force_password_change' => 'boolean',
    ];

    // Relación con servicios (solo para profesionales)

    public function servicio()
    {
        return $this->hasOne(Servicio::class, 'id_profesional_FK');
    }
    

    // =========================
    // RELACIONES
    // =========================

    public function citasPaciente()
    {
        return $this->hasMany(Cita::class, 'id_usuario_FK');
    }

    public function citasProfesional()
    {
        return $this->hasMany(Cita::class, 'id_profesional_FK');
    }

    // =========================
    // ACCESSORS
    // =========================

    public function getNombreCompletoAttribute()
    {
        return trim($this->nombre . ' ' . $this->apellidos);
    }

    // =========================
    // PERMISOS
    // =========================

    public function esAdmin()
    {
        return $this->is_admin;
    }
}