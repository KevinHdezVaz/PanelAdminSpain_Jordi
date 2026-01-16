<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AdminAuthenticate
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        Log::info('🔒 AdminAuthenticate middleware', [
            'url' => $request->url(),
            'is_authenticated' => Auth::guard('admin')->check()
        ]);

        if (!Auth::guard('admin')->check()) {
            Log::warning('❌ No autenticado, redirigiendo a login');
            return redirect()->route('admin.login')
                ->with('error', 'Debes iniciar sesión para acceder al panel de administración.');
        }

        Log::info('✅ Autenticado, permitiendo acceso');
        return $next($request);
    }
}
