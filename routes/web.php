<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pagina-segreta', function () {
    return view('secret');
})->middleware('auth');

Route::get('/termini', function () {
    return view('termini');
})->name('termini');