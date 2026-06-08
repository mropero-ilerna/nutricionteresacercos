<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Nota;
use Illuminate\Support\Facades\Auth;

class NotaController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'id_cita_FK' => 'required|exists:citas,id',
        'contenido' => 'required|min:3',
    ]);

    Nota::create([
        'id_cita_FK' => $request->id_cita_FK,
        'id_profesional_FK' => Auth::id(),
        'contenido' => $request->contenido,
        'privada' => $request->has('privada'),
    ]);

    // Si es AJAX, devolver JSON
    if ($request->expectsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Nota guardada correctamente.'
        ]);
    }

    return back()->with('success', 'Nota guardada correctamente.');
}

    public function destroy($id)
{
    $nota = Nota::findOrFail($id);
    
    if ($nota->id_profesional_FK !== Auth::id() && !Auth::user()->is_admin) {
        // Si es AJAX, devolver JSON
        if (request()->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permiso para eliminar esta nota.'
            ], 403);
        }
        return back()->with('error', 'No tienes permiso para eliminar esta nota.');
    }
    
    $nota->delete();
    
    // Si es AJAX, devolver JSON
    if (request()->expectsJson()) {
        return response()->json([
            'success' => true,
            'message' => 'Nota eliminada correctamente'
        ]);
    }
    
    return back()->with('success', 'Nota eliminada.');
}
}