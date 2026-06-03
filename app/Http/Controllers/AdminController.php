<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LISTA DE PROFESIONALES PARA GESTIÓN DE PERMISOS
    |--------------------------------------------------------------------------
    */
    public function permisos()
    {
        // Solo admin puede acceder
        if (!Auth::user()->is_admin) {
            abort(403, 'Acceso denegado.');
        }

        $profesionales = User::whereIn('rol', ['nutricionista', 'psicólogo', 'médico'])
            ->where('is_admin', false)
            ->orderBy('apellidos')
            ->get();

        return view('admin.permisos', compact('profesionales'));
    }

    /*
    |--------------------------------------------------------------------------
    | ACTIVAR / DESACTIVAR PERMISO INDIVIDUAL (TOGGLE)
    |--------------------------------------------------------------------------
    */
    public function cambiarPermiso($id)
    {
        // Solo admin puede modificar permisos
        if (!Auth::user()->is_admin) {
            return back()->with('error', 'Acceso denegado.');
        }

        $profesional = User::findOrFail($id);

        // 🔒 PROTECCIÓN: nunca modificar admins
        if ($profesional->is_admin) {
            return back()->with('error', 'No se puede modificar un administrador.');
        }

        // 🔒 PROTECCIÓN: solo roles profesionales válidos
        if (!in_array($profesional->rol, ['nutricionista', 'psicólogo', 'médico'])) {
            return back()->with('error', 'Este usuario no es un profesional válido.');
        }

        // Alternar el valor: si está activo → desactivar, y viceversa
        $profesional->puede_gestionar = !$profesional->puede_gestionar;
        $profesional->save();

        $estado = $profesional->puede_gestionar ? 'activado' : 'desactivado';
        return back()->with('success', "✅ Permiso de gestión {$estado} para {$profesional->nombre}.");
    }

    /*
|--------------------------------------------------------------------------
| RESETEAR CONTRASEÑA DE PROFESIONAL
|--------------------------------------------------------------------------
*/
public function resetPassword($id)
{
    // 🔒 Solo admin puede resetear contraseñas
    if (!Auth::user()->is_admin) {
        return back()->with('error', 'Acceso denegado.');
    }

    $profesional = User::findOrFail($id);
    
    // 🔒 No permitir resetear admins
    if ($profesional->is_admin) {
        return back()->with('error', 'No se puede resetear la contraseña de un administrador.');
    }

    // 🔒 Solo profesionales válidos
    if (!in_array($profesional->rol, ['nutricionista', 'psicólogo', 'médico'])) {
        return back()->with('error', 'Este usuario no es un profesional válido.');
    }

    // Generar contraseña temporal aleatoria (8 caracteres)
    $passwordTemporal = \Illuminate\Support\Str::random(8);
    
    // Actualizar contraseña y forzar cambio al próximo login
    $profesional->update([
        'password' => Hash::make($passwordTemporal),
        'force_password_change' => true
    ]);

    return back()->with('success', "✅ Contraseña de {$profesional->nombre} reseteada. Nueva contraseña temporal: **{$passwordTemporal}** (El profesional deberá cambiarla al iniciar sesión)");
}

public function updatePassword(Request $request, $id)
{
    if (!Auth::user()->is_admin) {
        return back()->with('error', 'Acceso denegado.');
    }

    $request->validate([
        'password' => 'required|string|min:8|confirmed',
    ]);

    $profesional = User::findOrFail($id);

    if ($profesional->is_admin) {
        return back()->with('error', 'No se puede modificar un administrador.');
    }

    $profesional->update([
        'password' => Hash::make($request->password),
        'force_password_change' => true, // Obligará a cambiarla al entrar
    ]);

    return back()->with('success', "✅ Contraseña actualizada para {$profesional->nombre}.");
}
}