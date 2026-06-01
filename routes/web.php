<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\TareaController;

// Redirige la raíz a la lista de proyectos
Route::get('/', function () {
    return redirect('/proyectos');
});

// Lista y detalle de proyectos
Route::get('/proyectos', [ProyectoController::class, 'index']);
Route::get('/proyectos/{id}', [ProyectoController::class, 'show']);

// Lista y detalle de tareas
Route::get('/tareas', [TareaController::class, 'index']);
Route::get('/tareas/{id}', [TareaController::class, 'show']);