<?php

use Illuminate\Support\Facades\Route;
// Tambahkan dua baris ini di atas
use App\Http\Controllers\InfoController;
use App\Http\Controllers\BukuController;

Route::get('/halo', [InfoController::class, 'halo']);
Route::get('/koleksi', [BukuController::class, 'index']);