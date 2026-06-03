<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin'); // Solo admins pueden entrar
    }

    // Mostrar lista de roles
    public function index()
    {
        $roles = Role::all();
        return view('admin.roles.index', compact('roles'));
    }

    // Guardar nuevo rol
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'slug' => 'required|string|unique:roles,slug|max:100',
        ]);

        Role::create([
            'nombre' => $request->nombre,
            'slug' => $request->slug,
            'puede_gestionar_citas' => $request->has('puede_gestionar_citas'),
            'puede_ver_historial' => $request->has('puede_ver_historial'),
            'puede_gestionar_pacientes' => $request->has('puede_gestionar_pacientes'),
        ]);

        return back()->with('success', '✅ Rol creado correctamente.');
    }

    // Editar rol existente
    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'slug' => 'required|string|unique:roles,slug,' . $id,
        ]);

        $role->update([
            'nombre' => $request->nombre,
            'slug' => $request->slug,
            'puede_gestionar_citas' => $request->has('puede_gestionar_citas'),
            'puede_ver_historial' => $request->has('puede_ver_historial'),
            'puede_gestionar_pacientes' => $request->has('puede_gestionar_pacientes'),
        ]);

        return back()->with('success', '✅ Rol actualizado.');
    }

    // Eliminar rol
    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        
        // Evitar borrar si hay usuarios con ese rol
        $tieneUsuarios = \App\Models\User::where('rol', $role->slug)->exists();
        if ($tieneUsuarios) {
            return back()->with('error', '❌ No se puede eliminar: hay usuarios asignados a este rol.');
        }

        $role->delete();
        return back()->with('success', '✅ Rol eliminado.');
    }
}