<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

// Dashboard umum
Route::get('/', [DashboardController::class, 'umum'])
    ->name('dashboard.umum');

// Dashboard login
Route::get('/dashboard', [DashboardController::class, 'login'])
    ->middleware('auth') 
    ->name('dashboard.login');

// Login
Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Logout (TIDAK PAKE VIEW)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

