<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckCitaPermission
{

// Gestionar una solicitud entrante.
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (!$user->is_admin && !$user->puede_gestionar) {
            return redirect()->route('citas.index');
        }

        return $next($request);
    }
}
