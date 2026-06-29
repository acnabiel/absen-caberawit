<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SantriController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\AgendaController;

Route::get('/', [WelcomeController::class, 'index']);

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/chart-data', [DashboardController::class, 'chartData'])->name('dashboard.chartData');
    
    // User CRUD
    Route::resource('users', UserController::class);
    
    // Santri CRUD
    Route::resource('santris', SantriController::class);
    
    // Attendance CRUD
    Route::resource('attendances', AttendanceController::class);
    
    // Agenda CRUD
    Route::resource('agendas', AgendaController::class);
});
