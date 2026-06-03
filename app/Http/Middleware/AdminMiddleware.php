<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

// Middleware para restringir acceso a rutas solo a administradores.
class AdminMiddleware
{
    public function handle($request, Closure $next)
    {
        if (!auth()->check() || !auth()->user()->is_admin) {
            abort(403);
        }

        return $next($request);
    }
}
