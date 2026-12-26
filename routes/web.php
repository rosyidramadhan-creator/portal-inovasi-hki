<?php

use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DetailInovasiController;
use App\Http\Controllers\KatalogController;
use Illuminate\Support\Facades\Route;

Route::get('/', BerandaController::class)->name('home');
Route::get('/katalog', KatalogController::class)->name('katalog');
Route::get('/inovasi', KatalogController::class);
Route::get('/inovasi/{innovation:slug}', [DetailInovasiController::class, 'show'])->name('inovasi.show');
