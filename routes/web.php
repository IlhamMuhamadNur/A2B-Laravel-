<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompetitionController;

Route::get('/', [CompetitionController::class, 'index'])->name('home');
Route::post('/register', [CompetitionController::class, 'register'])->name('register');
Route::get('/registrations', [CompetitionController::class, 'getRegistrations'])->name('registrations');
Route::post('/contact', [CompetitionController::class, 'contact'])->name('contact');

// API Health Check proxy endpoint
Route::get('/api/health', [CompetitionController::class, 'health'])->name('health');
