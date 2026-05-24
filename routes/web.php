<?php

use App\Http\Controllers\PersonajeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [UserController::class, "login"]);

Route::post('/auth',[UserController::class, "authenticate"]);
Route::get('/registro',[UserController::class, "registro"]);
Route::post('/registro',[UserController::class, "store"]);
Route::get('/salir',[UserController::class, "logout"]);

Route::get("/agregar-personaje", [PersonajeController::class,"create"]);
Route::post("/personaje", [PersonajeController::class,"store"]);
Route::get("/personaje", [PersonajeController::class,"index"]);
Route::get("/personaje/{id}", [PersonajeController::class,"show"]);
Route::delete("/personaje/{id}", [PersonajeController::class,"destroy"]);
Route::get("/editar-personaje/{id}", [PersonajeController::class,"edit"]);
Route::put("/personaje/{id}", [PersonajeController::class,"update"]);
