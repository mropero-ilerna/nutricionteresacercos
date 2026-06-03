<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\Cita;

class ProfileController extends Controller
{
// Mostrar perfil del usuario
public function edit(Request $request): View
{
    $user = $request->user();

    // HISTORIAL DE CITAS COMPLETADAS (SOLO del usuario actual)
    $historialCitas = Cita::with(['paciente', 'servicio'])
        ->where('id_profesional_FK', $user->id)
        ->where('estado', 'completada')
        ->orderBy('fecha', 'desc')
        ->limit(10)
        ->get();

    // CITAS PENDIENTES (SOLO del usuario actual)
    if ($user->rol === 'paciente') {
        $citas = Cita::with(['profesional', 'servicio'])
            ->where('id_usuario_FK', $user->id)
            ->orderBy('fecha', 'desc')
            ->get();
    } else {
        // PROFESIONAL o ADMIN
        $citas = Cita::with(['paciente', 'servicio'])
            ->where('id_profesional_FK', $user->id)
            ->orderBy('fecha', 'desc')
            ->get();
    }

    return view('profile.edit', [
        'user' => $user,
        'citas' => $citas,
        'historialCitas' => $historialCitas,
    ]);
}

    // Actualizar perfil
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')
            ->with('status', 'profile-updated');
    }

    // Eliminar cuenta
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /*
|--------------------------------------------------------------------------
| MOSTRAR FORMULARIO DE CAMBIO FORZOSO
|--------------------------------------------------------------------------
*/
public function showForceChange()
{
    return view('profile.force-password-change');
}

/*
|--------------------------------------------------------------------------
| PROCESAR CAMBIO FORZOSO DE CONTRASEÑA
|--------------------------------------------------------------------------
*/
public function updateForceChange(Request $request)
{
    $request->validate([
        'password' => 'required|string|min:8|confirmed',
    ]);

    $user = Auth::user();

    $user->update([
        'password' => Hash::make($request->password),
        'force_password_change' => false,
    ]);

    return redirect()->route('dashboard')
        ->with('success', '✅ Contraseña actualizada correctamente. Ya puedes usar la aplicación.');
}
}