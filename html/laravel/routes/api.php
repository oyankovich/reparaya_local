<?php

use App\Http\Controllers\Api\ServicioZonaController;
use Illuminate\Support\Facades\Route;

// Servicio REST público que consumirá el bloque de WordPress del Producto 4
Route::get('/servicios/zonas', [ServicioZonaController::class, 'index'])->name('api.servicios.zonas');