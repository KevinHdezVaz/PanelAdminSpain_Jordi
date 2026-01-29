<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\PendingStory;

class AdminController extends Controller
{
    /**
     * Dashboard principal del administrador
     */
    public function dashboard()
    {
        $admin = Auth::guard('admin')->user();

        // Estadísticas relevantes para Gravel Empordà 360º
        $stats = [
            'total_routes'     => DB::table('routes')->count(),
            'total_packages'   => DB::table('packages')->count(),
            'total_blog_posts' => DB::table('blog_posts')->count(),
            'total_reservations' => DB::table('reservations')->count(),
            'pending_reservations' => DB::table('reservations')->where('status', 'pendiente')->count(),
            'pending_stories' => PendingStory::where('status', 'pending')->count(),
        ];

        return view('admin.dashboard', compact('admin', 'stats'));
    }

    /**
     * Mostrar perfil del administrador
     */
    public function profile()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.profile', compact('admin'));
    }

    /**
     * Actualizar perfil del administrador
     */
    public function updateProfile(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $admin->id,
        ]);

        DB::table('users')
            ->where('id', $admin->id)
            ->update([
                'name'       => $request->name,
                'email'      => $request->email,
                'updated_at' => now(),
            ]);

        return redirect()->route('admin.profile')
            ->with('success', 'Perfil actualizado correctamente');
    }

    /**
     * Página de configuración general (por si quieres añadir algo después)
     */
    public function settings()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.settings', compact('admin'));
    }
}