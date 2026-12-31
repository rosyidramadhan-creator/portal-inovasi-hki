<?php

use App\Http\Controllers\Admin\InnovationController as AdminInnovationController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DetailInovasiController;
use App\Http\Controllers\KatalogController;
use Illuminate\Support\Facades\Route;

Route::get('/', BerandaController::class)->name('home');
Route::get('/katalog', KatalogController::class)->name('katalog');
Route::get('/inovasi', KatalogController::class);
Route::get('/inovasi/{innovation:slug}', [DetailInovasiController::class, 'show'])->name('inovasi.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/innovations');
    Route::resource('innovations', AdminInnovationController::class)->except('show');
});
