<?php

// routes/web.php
use App\Http\Controllers\TraductorController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/contacto', 'contacto')->name('contacto');
Route::view('/register', 'register')->name('register');
Route::view('/login', 'login')->name('login');
Route::view('/traductor', 'traductor')->name('traductor');

Route::get('/traducir', fn () => redirect()->route('traductor'));
Route::post('/traducir', [TraductorController::class, 'traducir'])->name('traducir');
