<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Aquí se registran las rutas web de tu aplicación.
|
*/

// Ruta principal (puedes dejarla o cambiarla)
Route::get('/', function () {
    return view('welcome');
});

// Rutas para el controlador ProductController
Route::resource('products', 'ProductController');
