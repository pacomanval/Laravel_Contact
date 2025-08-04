<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

// Ruta raíz que muestra el formulario
Route::get('/', fn() => view('index'));

// Ruta accesible como index.html (para cumplir con el requisito)
Route::view('/index.html', 'index');

// Ruta para ver los mensajes guardados
Route::view('/registros.html', 'registros');

// Ruta para guardar mensajes (por AJAX)
Route::post('/guardar_mensaje', [ContactController::class, 'guardar']);
