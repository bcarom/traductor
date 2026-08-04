<?php

// routes/web.php
use App\Http\Controllers\TraductorController;

Route::view('/', 'traductor')->name('home');
Route::get('/traducir', fn () => redirect()->route('home'));
Route::post('/traducir', [TraductorController::class, 'traducir'])->name('traducir');
