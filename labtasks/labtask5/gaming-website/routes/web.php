<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

// Home Page Route
Route::get('/', [PageController::class, 'home'])->name('home');

// About Page Route
Route::get('/about', [PageController::class, 'about'])->name('about');

// Contact Page Route
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
