<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TipoSesion;
use Illuminate\Support\Facades\Auth;

class TipoSesionController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        $tipos = TipoSesion::orderBy('nombre')->get();
        return view('admin.tipos-sesion.index', compact('tipos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'area' => 'required|in:conjunta,nutricion,psicologia',  // ✅ AÑADIDO
            'duracion_minutos' => 'required|integer|min:5|max:180',
            'descripcion' => 'nullable|string|max:500',
        ]);

        TipoSesion::create([
            'nombre' => $request->nombre,
            'area' => $request->area,  // ✅ AÑADIDO
            'duracion_minutos' => $request->duracion_minutos,
            'descripcion' => $request->descripcion,
            'activa' => true,
        ]);

        return back()->with('success', '✅ Tipo de sesión creado correctamente.');
    }

    public function update(Request $request, $id)
    {
        $tipo = TipoSesion::findOrFail($id);
        
        $request->validate([
            'nombre' => 'required|string|max:255',
            'area' => 'required|in:conjunta,nutricion,psicologia',  // ✅ AÑADIDO
            'duracion_minutos' => 'required|integer|min:5|max:180',
            'descripcion' => 'nullable|string|max:500',
            'activa' => 'boolean',
        ]);

        $tipo->update([
            'nombre' => $request->nombre,
            'area' => $request->area,  // ✅ AÑADIDO
            'duracion_minutos' => $request->duracion_minutos,
            'descripcion' => $request->descripcion,
            'activa' => $request->has('activa'),
        ]);

        return back()->with('success', '✅ Tipo de sesión actualizado.');
    }

    public function destroy($id)
    {
        $tipo = TipoSesion::findOrFail($id);
        
        // No eliminar si tiene citas asociadas
        if ($tipo->citas()->exists()) {
            return back()->with('error', '❌ No se puede eliminar: tiene citas asociadas.');
        }
        
        $tipo->delete();
        return back()->with('success', '✅ Tipo de sesión eliminado.');
    }
}