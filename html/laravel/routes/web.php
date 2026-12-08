<?php

use App\Http\Controllers\Admin\ZonaController;
use App\Http\Controllers\Admin\ComunidadController;
use App\Http\Controllers\Admin\EmpresaGestoraController;
use App\Http\Controllers\Admin\TecnicoController;
use App\Http\Controllers\Admin\EspecialidadController;
use App\Http\Controllers\Admin\IncidenciaController;
use App\Http\Controllers\Admin\LiquidacionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClienteIncidenciaController;
use App\Http\Controllers\GestoraController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\TecnicoIncidenciaController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check() ? redirect()->route('login') : view('auth.login');
});

// Rutas públicas de autenticación
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Mi perfil: cualquier usuario autenticado, sea cual sea su rol (CRUD 1)
Route::middleware('auth')->group(function () {
    Route::get('/perfil', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::put('/perfil', [PerfilController::class, 'update'])->name('perfil.update');
});

// Rutas Cliente Particular
Route::middleware(['auth', 'role:particular'])->prefix('cliente')->name('cliente.')->group(function () {
    Route::get('/', [ClienteIncidenciaController::class, 'index'])->name('dashboard');
    Route::get('/incidencias/crear', [ClienteIncidenciaController::class, 'create'])->name('incidencias.create');
    Route::post('/incidencias', [ClienteIncidenciaController::class, 'store'])->name('incidencias.store');
    Route::get('/incidencias/{incidencia}', [ClienteIncidenciaController::class, 'show'])->name('incidencias.show');
    Route::patch('/incidencias/{incidencia}/cancelar', [ClienteIncidenciaController::class, 'cancelar'])->name('incidencias.cancelar');
});

// Rutas Técnico
Route::middleware(['auth', 'role:tecnico'])->prefix('tecnico')->name('tecnico.')->group(function () {
    Route::get('/', [TecnicoIncidenciaController::class, 'index'])->name('dashboard');
    Route::get('/incidencias/{incidencia}', [TecnicoIncidenciaController::class, 'show'])->name('incidencias.show');
    Route::patch('/incidencias/{incidencia}/estado', [TecnicoIncidenciaController::class, 'actualizarEstado'])->name('incidencias.actualizarEstado');
});

// Rutas Administrador (Persona 2)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    //Portada del panel de administración, solo muestra una vista y que no necesita el controlador
    Route::view('/', 'admin.dashboard')->name('dashboard');

    //CRUD maestro de tipos de servicios y precios base.
    //El Route::resource genera automáticamente las rutas REST
    //Indicamos que el parámetro se llame 'especialidad'.
    Route::resource('especialidades', EspecialidadController::class)
        ->except(['show']) // Excluye la ruta 'show' para especialidades
        ->parameters(['especialidades' => 'especialidad']); // Define el parámetro de ruta para especialidades

    //CRUD maestro de técnicos, con sus especialidades asociadas.
    //El Route::resource genera automáticamente las rutas REST
    Route::resource('tecnicos', TecnicoController::class)->except(['show']);

    //Panel de incidencias: listado con filtros y detalle
    Route::resource('incidencias', IncidenciaController::class)->except(['destroy']);
    //Acciones sobre las incidencias: se utiliza patch porque solo modifica una parte
    Route::patch('incidencias/{incidencia}/asignar', [IncidenciaController::class, 'asignar'])->name('incidencias.asignar');
    Route::patch('incidencias/{incidencia}/cancelar', [IncidenciaController::class, 'cancelar'])->name('incidencias.cancelar');

    //Calendario diario, semanal, mensual de las incidencias
    Route::get('calendario', [IncidenciaController::class, 'calendario'])->name('calendario');

    //CRUD de zonas y comunidades
    Route::resource('zonas', ZonaController::class)->except(['show']);
    Route::resource('comunidades', ComunidadController::class)->except(['show'])->parameters(['comunidades' => 'comunidad']);
    Route::resource('gestoras', EmpresaGestoraController::class)->except(['show']);
    
    //Liquidaciones: servicios finalizados de cada gestora y total a liquidar por mes
    Route::get('liquidaciones', [LiquidacionController::class, 'index'])->name('liquidaciones.index');

});

// Rutas Empresa Gestora B2B (Persona 3)
Route::middleware(['auth', 'role:gestora'])->prefix('gestora')->name('gestora.')->group(function () {
    Route::get('/', [GestoraController::class, 'dashboard'])->name('dashboard');
    Route::get('/comunidades', [GestoraController::class, 'comunidades'])->name('comunidades');
    Route::get('/liquidaciones', [GestoraController::class, 'liquidaciones'])->name('liquidaciones');
    Route::get('/incidencias', [GestoraController::class, 'incidencias'])->name('incidencias.index');
    Route::get('/incidencias/crear', [GestoraController::class, 'crearIncidencia'])->name('incidencias.create');
    Route::post('/incidencias', [GestoraController::class, 'guardarIncidencia'])->name('incidencias.store');
    Route::get('/incidencias/{incidencia}', [GestoraController::class, 'verIncidencia'])->name('incidencias.show');
    Route::patch('/incidencias/{incidencia}/cancelar', [GestoraController::class, 'cancelarIncidencia'])->name('incidencias.cancelar');
});