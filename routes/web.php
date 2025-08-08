<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\TareaController;

// Redirige al listado de proyectos
Route::get('/', function () {
    return redirect()->route('proyectos.index');
});
// Redirige al listado de tareas
Route::get('/', function () {
    return redirect()->route('tareas.index');
});

// Rutas del módulo de proyectos
Route::get('/proyectos', [ProyectoController::class, 'index'])->name('proyectos.index');
Route::get('/proyectos/create', [ProyectoController::class, 'create'])->name('proyectos.create');
Route::post('/proyectos', [ProyectoController::class, 'store'])->name('proyectos.store');

// Rutas del módulo de tareas
Route::get('/tareas', [TareaController::class, 'index'])->name('tareas.index');
Route::get('/tareas/create', [TareaController::class, 'create'])->name('tareas.create');
Route::post('/tareas', [TareaController::class, 'store'])->name('tareas.store');

// Rutas temporales para evitar errores de rutas no definidas
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/users', function () {
    return 'Página de usuarios (en construcción)';
})->name('users.index');

