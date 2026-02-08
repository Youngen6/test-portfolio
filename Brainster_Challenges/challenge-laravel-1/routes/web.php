<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

// Home page route
Route::get('/', [UserController::class, 'index'])->name('home');

// Form page route
Route::get('/form', [UserController::class, 'showForm'])->name('form');

// Process form submission
Route::post('/form', [UserController::class, 'submitForm'])->name('form.submit');

// Information page route
Route::get('/info', [UserController::class, 'showInfo'])->name('info');

// Clear session route
Route::post('/clear-session', [UserController::class, 'clearSession'])->name('clear.session');