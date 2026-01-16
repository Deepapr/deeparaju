<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;



// Authentication Routes
Route::get('/', [AuthController::class, 'showLogin'])->name('auth.login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/signup', [AuthController::class, 'showSignup'])->name('auth.signup');
Route::post('/signup', [AuthController::class, 'signup']);

Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');
