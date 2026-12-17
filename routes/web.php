<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
    ->middleware('role:admin_hr')
    ->name('admin.dashboard');

Route::get('/employee/dashboard', [DashboardController::class, 'employee'])
    ->middleware('role:employee')
    ->name('employee.dashboard');
});
