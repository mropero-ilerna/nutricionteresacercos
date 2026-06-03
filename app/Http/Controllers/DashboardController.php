<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Cita;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // BASE QUERY SEGÚN TIPO DE USUARIO
        if ($user->is_admin) {
            $query = Cita::query();
        } elseif ($user->rol === 'paciente') {
            $query = Cita::where('id_usuario_FK', $user->id);
        } else {
            // profesional
            $query = Cita::where('id_profesional_FK', $user->id);
        }

        // KPIs
        $citasTotal = (clone $query)->count();
        $citasPendientes = (clone $query)->where('estado', 'pendiente')->count();
        $citasCompletadas = (clone $query)->where('estado', 'completada')->count();
        $citasHoy = (clone $query)->whereDate('fecha', now()->toDateString())->count();

        // PRÓXIMAS CITAS (con relaciones)
        $proximasCitas = (clone $query)
            ->with(['paciente', 'profesional', 'servicio'])
            ->where('estado', 'pendiente')
            ->where('fecha', '>=', now())
            ->orderBy('fecha')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'citasTotal',
            'citasPendientes',
            'citasCompletadas',
            'citasHoy',
            'proximasCitas'
        ));
    }
}