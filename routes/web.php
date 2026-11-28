<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/perpus/info', function () {
    return "<h1>Informasi Layanan E-Perpustakaan Kampus</h1><p>Jam Operasional: Senin - Jumat, Pukul 08.00 - 16.00 WIB.</p>";
});
