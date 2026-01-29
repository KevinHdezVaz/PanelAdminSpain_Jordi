<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\SessionsController;
use App\Http\Controllers\Admin\RouteController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\PendingStoryController; // ← Controlador de historias pendientes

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

    // Exportar reservas
    Route::get('reservations/export-csv', [ReservationController::class, 'exportCsv'])->name('reservations.export.csv');
    Route::get('reservations/export-pdf', [ReservationController::class, 'exportPdf'])->name('reservations.export.pdf');

    // === GESTIÓN DE RUTAS CICLISTAS ===
    Route::get('routes/{id}/destroy-image', [RouteController::class, 'destroyImage'])->name('routes.destroyImage');
    Route::resource('routes', RouteController::class)->names('routes');

    // === GESTIÓN DE PAQUETES ===
    Route::resource('packages', PackageController::class)->names('packages');

    // === GESTIÓN DE BLOG ===
    Route::resource('blog', BlogPostController::class)->names('blog');

    // === GESTIÓN DE HISTORIAS PENDIENTES ===
    Route::resource('pending-stories', PendingStoryController::class)
        ->only(['index', 'show', 'destroy'])
        ->names('pending-stories');

    // Rutas personalizadas para aprobar y rechazar
    Route::post('pending-stories/{id}/approve', [PendingStoryController::class, 'approve'])
        ->name('pending-stories.approve');

    Route::post('pending-stories/{id}/reject', [PendingStoryController::class, 'reject'])
        ->name('pending-stories.reject');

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