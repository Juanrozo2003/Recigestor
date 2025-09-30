<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ResiduoController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\PerfilController;

// ============================================
// PÁGINA DE INICIO
// ============================================

Route::get('/', [HomeController::class, 'index'])->name('home');


// ============================================
// AUTENTICACIÓN
// ============================================

// Login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Registro
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');


// ============================================
// RUTAS PROTEGIDAS (Solo usuarios autenticados)
// ============================================

Route::middleware(['auth'])->group(function () {

    // Perfil del usuario
    Route::get('/perfil', [PerfilController::class, 'index'])->name('perfil');

    // Clasificación de residuos
    Route::get('/clasificacion', function () {
        return view('clasificacion'); // Asegúrate de tener esta vista
    })->name('clasificacion');

    // Dashboard
    // Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard'); // Activa si tienes dashboard

    // Gestión de usuarios (admin u otros roles)
    Route::resource('usuarios', UsuarioController::class)->except(['create', 'store', 'show']);

    // Rutas específicas de usuarios (puedes eliminarlas si usas el resource completo)
    Route::get('/usuarios/{id}/edit', [UsuarioController::class, 'edit'])->name('usuarios.edit');
    Route::put('/usuarios/{id}', [UsuarioController::class, 'update'])->name('usuarios.update');

    // Registro de residuos
    Route::get('/residuos/crear', [ResiduoController::class, 'create'])->name('residuos.create');
    Route::post('/residuos', [ResiduoController::class, 'store'])->name('residuos.store');
});
