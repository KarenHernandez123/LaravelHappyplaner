<?php

use Illuminate\Support\Facades\Route;


Route::get('/', fn() => view('Principal.index'))->name('inicio');
Route::get('/contacto', fn() => view('Principal.contacto'))->name('contacto');
Route::get('/registro', fn() => view('Principal.registro'))->name('registro');
Route::get('/bodas', fn() => view('Principal.bodas'))->name('bodas');
Route::get('/xv', fn() => view('Principal.xv'))->name('xv');
Route::get('/infantiles', fn() => view('Principal.infantiles'))->name('infantiles');


Route::get('/productos', fn() => view('Productos.index'))->name('productos');
Route::get('/productos/informacion', fn() => view('Productos.informacion'))->name('productos.informacion');
