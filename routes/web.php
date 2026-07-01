<?php

use App\Http\Controllers\SistemaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| INICIO
|--------------------------------------------------------------------------
*/

Route::get('/', [SistemaController::class, 'inicio']);

/*
|--------------------------------------------------------------------------
| CRUD DE ESTUDIANTES
|--------------------------------------------------------------------------
*/

// Mostrar todos los estudiantes
Route::get('/estudiantes', [SistemaController::class, 'estudiantes']);

// Mostrar formulario de registro
Route::get('/estudiantes/crear', [SistemaController::class, 'crearEstudiante']);

// Guardar estudiante
Route::post('/estudiantes', [SistemaController::class, 'guardarEstudiante']);

// Mostrar formulario de edición
Route::get('/estudiantes/{id}/editar', [SistemaController::class, 'editarEstudiante']);

// Actualizar estudiante
Route::put('/estudiantes/{id}', [SistemaController::class, 'actualizarEstudiante']);

// Eliminar estudiante
Route::delete('/estudiantes/{id}', [SistemaController::class, 'eliminarEstudiante']);

/*
|--------------------------------------------------------------------------
| CRUD DE PROFESORES
|--------------------------------------------------------------------------
*/

// Mostrar todos los profesores
Route::get('/profesores', [SistemaController::class, 'profesores']);

// Mostrar formulario de registro
Route::get('/profesores/crear', [SistemaController::class, 'crearProfesor']);

// Guardar profesor
Route::post('/profesores', [SistemaController::class, 'guardarProfesor']);

// Mostrar formulario de edición
Route::get('/profesores/{id}/editar', [SistemaController::class, 'editarProfesor']);

// Actualizar profesor
Route::put('/profesores/{id}', [SistemaController::class, 'actualizarProfesor']);

// Eliminar profesor
Route::delete('/profesores/{id}', [SistemaController::class, 'eliminarProfesor']);

/*
|--------------------------------------------------------------------------
| CRUD DE MATERIAS
|--------------------------------------------------------------------------
*/

// Mostrar todas las materias
Route::get('/materias', [SistemaController::class, 'materias']);

// Mostrar formulario de registro
Route::get('/materias/crear', [SistemaController::class, 'crearMateria']);

// Guardar materia
Route::post('/materias', [SistemaController::class, 'guardarMateria']);

// Mostrar formulario de edición
Route::get('/materias/{id}/editar', [SistemaController::class, 'editarMateria']);

// Actualizar materia
Route::put('/materias/{id}', [SistemaController::class, 'actualizarMateria']);

// Eliminar materia
Route::delete('/materias/{id}', [SistemaController::class, 'eliminarMateria']);
