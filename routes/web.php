<?php

use App\Http\Controllers\{
    DashboardController,
    ClasificacionController,
    PerfilController,
    Admin\AdminDashboardController,
    Admin\AdminUsuarioController,
    Admin\AdminPuntosController,
    Admin\AdminHistorialController,
    Admin\AdminCatalogoController,
    Admin\AdminConfigController,
    Admin\AdminAuditoriaController,
};
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register'])->name('register.post');

Route::get('/terminos-y-condiciones', function () {
    return view('terminos');
})->name('terminos');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/clasificar', [ClasificacionController::class, 'index'])->name('clasificar.index');
    Route::get('/clasificacion', [ClasificacionController::class, 'index'])->name('clasificacion.index');
    Route::post('/clasificar', [ClasificacionController::class, 'clasificar'])->name('clasificar.post');
    Route::post('/clasificacion/clasificar-imagen', [ClasificacionController::class, 'clasificarImagen'])->name('clasificacion.clasificar-imagen');
    Route::post('/clasificacion/procesar', [ClasificacionController::class, 'procesar'])->name('clasificacion.procesar');
    Route::get('/clasificacion/historial', [ClasificacionController::class, 'historial'])->name('clasificacion.historial');
    Route::get('/clasificacion/estadisticas', [ClasificacionController::class, 'estadisticas'])->name('clasificacion.estadisticas');
    Route::get('/perfil', [PerfilController::class, 'index'])->name('perfil.index');
    Route::get('/perfil/editar', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::put('/perfil', [PerfilController::class, 'update'])->name('perfil.update');
    Route::get('/historial', [PerfilController::class, 'historial'])->name('perfil.historial');
});

Route::middleware(['auth', 'role:root,auxiliar'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('usuarios', AdminUsuarioController::class)->except(['show']);
    Route::patch('usuarios/{usuario}/toggle', [AdminUsuarioController::class, 'toggleActive'])->name('usuarios.toggle');

    Route::get('puntos', [AdminPuntosController::class, 'index'])->name('puntos.index');
    Route::post('puntos/ajustar', [AdminPuntosController::class, 'ajustar'])->name('puntos.ajustar');
    Route::get('puntos/configuracion', [AdminPuntosController::class, 'configuracion'])->name('puntos.configuracion');
    Route::put('puntos/configuracion', [AdminPuntosController::class, 'updateConfig'])->name('puntos.config.update');

    Route::get('historial', [AdminHistorialController::class, 'index'])->name('historial.index');
    Route::get('historial/exportar', [AdminHistorialController::class, 'exportar'])->name('historial.exportar');

    Route::get('catalogos/tipos', [AdminCatalogoController::class, 'tipos'])->name('catalogos.tipos');
    Route::post('catalogos/tipos', [AdminCatalogoController::class, 'storeTipo'])->name('catalogos.tipos.store');
    Route::put('catalogos/tipos/{tipo}', [AdminCatalogoController::class, 'updateTipo'])->name('catalogos.tipos.update');
    Route::delete('catalogos/tipos/{tipo}', [AdminCatalogoController::class, 'destroyTipo'])->name('catalogos.tipos.destroy');
    Route::get('catalogos/contenedores', [AdminCatalogoController::class, 'contenedores'])->name('catalogos.contenedores');
    Route::post('catalogos/contenedores', [AdminCatalogoController::class, 'storeContenedor'])->name('catalogos.contenedores.store');
    Route::put('catalogos/contenedores/{contenedor}', [AdminCatalogoController::class, 'updateContenedor'])->name('catalogos.contenedores.update');
    Route::delete('catalogos/contenedores/{contenedor}', [AdminCatalogoController::class, 'destroyContenedor'])->name('catalogos.contenedores.destroy');
});

Route::middleware(['auth', 'role:root'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('configuracion', [AdminConfigController::class, 'index'])->name('configuracion.index');
    Route::put('configuracion', [AdminConfigController::class, 'update'])->name('configuracion.update');
    Route::get('auditoria', [AdminAuditoriaController::class, 'index'])->name('auditoria.index');
});
