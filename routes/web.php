<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
});

Route::get('/contacto', function () {
    return view('contacto');
});

Route::get('/acerca', function () {
    return view('acerca');
});
// D. Pregunta adicional (opcional): Laravel puede trabajar con vistas sin base de datos porque las vistas 
// son simplemente plantillas que se renderizan y devuelven al cliente, y no requieren datos provenientes 
// de un modelo o consultas SQL para funcionar.