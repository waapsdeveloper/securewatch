<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\OperationsController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [OperationsController::class, 'dashboard'])->name('dashboard');
    Route::get('/personnel', [OperationsController::class, 'personnel'])->name('personnel');
    Route::get('/sites', [OperationsController::class, 'sites'])->name('sites');
    Route::get('/assets', [OperationsController::class, 'assets'])->name('assets');
    Route::get('/incidents', [OperationsController::class, 'incidents'])->name('incidents');
    Route::get('/reports', [OperationsController::class, 'reports'])->name('reports');
    Route::get('/settings', [OperationsController::class, 'settings'])->name('settings');

    Route::middleware('superadmin')->group(function () {
        Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
        Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
        Route::patch('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');
    });
});
