<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\SessionsController;
use App\Http\Controllers\Admin\RouteController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\ReservationController;

// ===================================================================
// RUTAS PÚBLICAS DE LOGIN ADMIN
// ===================================================================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [SessionsController::class, 'create'])->name('login');
    Route::post('/login', [SessionsController::class, 'store'])->name('login.post');
});

// ===================================================================
// RUTAS PROTEGIDAS PARA ADMINISTRADORES (con middleware auth.admin)
// ===================================================================
Route::prefix('admin')->name('admin.')->middleware('auth.admin')->group(function () {

    // Redirección raíz → dashboard
    Route::get('/', fn() => redirect()->route('admin.dashboard'));

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // === GESTIÓN DE RUTAS CICLISTAS ===
    Route::resource('routes', RouteController::class)->names('routes');

    // === GESTIÓN DE PAQUETES ===
    Route::resource('packages', PackageController::class)->names('packages');

    // === GESTIÓN DE BLOG ===
    Route::resource('blog', BlogPostController::class)->names('blog');

    // === GESTIÓN DE RESERVAS ===
    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::get('/reservations/{id}', [ReservationController::class, 'show'])->name('reservations.show');
    Route::put('/reservations/{id}/status', [ReservationController::class, 'updateStatus'])->name('reservations.updateStatus');
    Route::delete('/reservations/{id}', [ReservationController::class, 'destroy'])->name('reservations.destroy');

    // === PERFIL DEL ADMINISTRADOR ===
    Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
    Route::put('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');

    // === CERRAR SESIÓN ===
    Route::match(['get', 'post'], '/logout', [SessionsController::class, 'destroy'])->name('logout');
});