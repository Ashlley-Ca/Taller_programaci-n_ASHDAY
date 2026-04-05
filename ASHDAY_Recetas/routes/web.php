<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaginaController;
Route::get('/', [PaginaController::class, 'inicio'])->name('inicio');
Route::get('/contacto', [PaginaController::class, 'contacto'])->name('contacto'); 
Route::get('/mensajes', [PaginaController::class, 'mensajes'])->name('mensajes');
Route::get('/menu', [PaginaController::class, 'menu'])->name('menu');
Route::get('/nosotros', [PaginaController::class, 'nosotros'])->name('nosotros');
Route::get('/videos', [PaginaController::class, 'videos'])->name('videos');

use App\Http\Controllers\PqrsController;

Route::get('/pqrs', [PqrsController::class, 'index'])->name('pqrs.index');
Route::post('/pqrs', [PqrsController::class, 'store'])->name('pqrs.store');

