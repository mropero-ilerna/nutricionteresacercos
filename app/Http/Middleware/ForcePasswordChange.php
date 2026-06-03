<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ForcePasswordChange
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        // Si el usuario está logueado y tiene el flag activo (debe cambiar pass)
        if ($user && $user->force_password_change) {
            
            // 🚫 EVITAR BUCLE INFINITO:
            // Permitimos el acceso si está intentando cambiar la contraseña o cerrar sesión
            if ($request->is('profile/password/force-change') || $request->is('profile/password/update-force') || $request->is('logout')) {
                return $next($request);
            }

            // Redirigimos forzosamente a la vista de cambio de contraseña
            return redirect()->route('profile.password.force-change');
        }

        return $next($request);
    }
}