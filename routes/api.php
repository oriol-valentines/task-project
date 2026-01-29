<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//ruta api.php
Route::get('/saludo', function () {
    return response()->json([
        'mensaje' => 'Hola desde la API'
    ]);
});

//ejemplo ruta parametro
Route::get('/saludo/{nombre}', function ($nombre) {
    return response()->json([
        'mensaje' => "Hola, $nombre"
    ]);
});


//mostrar usuarios y tareas
use App\Http\Controllers\UserController;
use App\Http\Controllers\TaskController;
Route::get('/users', [UserController::class, 'index']);
Route::get('/tasks', [TaskController::class, 'index']);
Route::get('/users/{id}/tasks', [UserController::class, 'tasks']);
Route::get('/tasks/{id}/user', [TaskController::class, 'user']);