<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Horario;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class HorarioController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function getHorarios($profesionalId)
    {
        $horarios = Horario::where('id_profesional_FK', $profesionalId)
            ->orderByRaw("CASE dia_semana 
                WHEN 'lunes' THEN 1 
                WHEN 'martes' THEN 2 
                WHEN 'miercoles' THEN 3 
                WHEN 'jueves' THEN 4 
                WHEN 'viernes' THEN 5 
                WHEN 'sabado' THEN 6 
                WHEN 'domingo' THEN 7 
                ELSE 8 END")
            ->get();
        
        return response()->json($horarios);
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_profesional_FK' => 'required|exists:users,id',
            'horarios' => 'required|array',
        ]);

        // 1️⃣ Eliminar horarios anteriores
        Horario::where('id_profesional_FK', $request->id_profesional_FK)->delete();

        // 2️⃣ Guardar nuevos horarios
        foreach ($request->horarios as $dia => $datos) {
            \Log::info("Procesando día: $dia", $datos); // Debug
            
            if (!empty($datos['hora_inicio']) && !empty($datos['hora_fin'])) {
                Horario::create([
                    'id_profesional_FK' => $request->id_profesional_FK,
                    'dia_semana' => $dia,
                    'hora_inicio' => $datos['hora_inicio'],
                    'hora_fin' => $datos['hora_fin'],
                    'activo' => isset($datos['activo']) ? 1 : 0,
                ]);
            }
        }

        return response()->json(['success' => '✅ Horario guardado correctamente.']);
    }
}