<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [HomeController::class, 'about'])->name('about');
Route::get('/keunggulan', [HomeController::class, 'features'])->name('features');
Route::get('/menu', [HomeController::class, 'menu'])->name('menu');
Route::get('/galeri', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/reservasi', [HomeController::class, 'reservation'])->name('reservation');
Route::get('/lokasi', [HomeController::class, 'location'])->name('location');
