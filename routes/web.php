<?php

use App\Http\Controllers\CtrPlantillas;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', [CtrPlantillas::class, 'mostrarPaginaInicio'])->name('inicio');

Route::get('/home', [CtrPlantillas::class, 'mostrarPaginaInicio'])->name('inicio.home');

Route::get('/p/ed', [CtrPlantillas::class, 'mostrarFormilario'])->name('p.ediciones');

Route::post('/p/ed', [CtrPlantillas::class, 'guardarPlantilla'])->name('guardar.plantilla');

Route::post('/p/agreelem', [CtrPlantillas::class, 'agergarElementos'])->name('agregar.elemento.nosotros');

Route::delete('/p/elemelem/{indice}', [CtrPlantillas::class, 'eliminarElemento'])->name('eliminar.elemento.nosotros');
