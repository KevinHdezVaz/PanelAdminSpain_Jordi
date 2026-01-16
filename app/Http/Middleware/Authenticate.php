<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if ($request->expectsJson()) {
            return null;
        }

        // Verificar si la ruta es para admin
        if ($request->is('admin') || $request->is('admin/*')) {
            return route('admin.login');
        }

        // Si tienes usuarios normales, redirigir a su login
        // return route('user.login');

        // Por defecto, redirigir a admin login
        return route('admin.login');
    }
}
