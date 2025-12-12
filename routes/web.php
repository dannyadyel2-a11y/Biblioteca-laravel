<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\PrestamoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ReporteController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rutas protegidas por roles

    // Libros - Accesible para ver por todos, gestionar por Admin/Bibliotecario
    Route::resource('libros', LibroController::class);

    // Solicitar préstamo (estudiantes)
    Route::post('/libros/{libro}/solicitar', [PrestamoController::class, 'solicitar'])->name('prestamos.solicitar');

    // Préstamos
    Route::resource('prestamos', PrestamoController::class);

    // Solicitudes de préstamo (admin/bibliotecario)
    Route::get('/solicitudes', [PrestamoController::class, 'indexSolicitudes'])->name('solicitudes.index');
    Route::post('/solicitudes/{prestamo}/aprobar', [PrestamoController::class, 'aprobar'])->name('solicitudes.aprobar');
    Route::post('/solicitudes/{prestamo}/rechazar', [PrestamoController::class, 'rechazar'])->name('solicitudes.rechazar');

    // Usuarios - Solo Admin
    Route::middleware(['role:ADMIN'])->group(function () {
        Route::resource('usuarios', UsuarioController::class);
    });

    // Reportes - Admin y Bibliotecario
    Route::middleware(['role:ADMIN,BIBLIOTECARIO'])->group(function () {
        Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
        Route::get('/reportes/exportar', [ReporteController::class, 'exportar'])->name('reportes.exportar');
    });
});

require __DIR__ . '/auth.php';
