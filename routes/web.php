<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveRequestController;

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

    // --- Admin HR ---
    Route::middleware('role:admin_hr')->prefix('admin')->name('admin.')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'admin'])
            ->name('dashboard');

        // Departemen
        Route::get('/departments', [DepartmentController::class, 'index'])
            ->name('departments.index');
        Route::post('/departments', [DepartmentController::class, 'store'])
            ->name('departments.store');
        Route::put('/departments/{department}', [DepartmentController::class, 'update'])
            ->name('departments.update');
        Route::delete('/departments/{department}', [DepartmentController::class, 'destroy'])
            ->name('departments.destroy');

        // Karyawan
        Route::get('/employees', [EmployeeController::class, 'index'])
            ->name('employees.index');
        Route::get('/employees/create', [EmployeeController::class, 'create'])
            ->name('employees.create');
        Route::post('/employees', [EmployeeController::class, 'store'])
            ->name('employees.store');
        Route::get('/employees/{employee}', [EmployeeController::class, 'show'])
            ->name('employees.show');
        Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])
            ->name('employees.edit');
        Route::put('/employees/{employee}', [EmployeeController::class, 'update'])
            ->name('employees.update');
        Route::patch('/employees/{employee}/toggle-status', [EmployeeController::class, 'toggleStatus'])
            ->name('employees.toggleStatus');
        // Data Absensi (Admin)
        Route::get('/attendances', [AttendanceController::class, 'index'])
            ->name('attendances.index');

        // Pengajuan Cuti (Admin)
        Route::get('/leave-requests', [LeaveRequestController::class, 'adminIndex'])
            ->name('leave-requests.index');
        Route::patch('/leave-requests/{leaveRequest}/approve', [LeaveRequestController::class, 'approve'])
            ->name('leave-requests.approve');
        Route::patch('/leave-requests/{leaveRequest}/reject', [LeaveRequestController::class, 'reject'])
            ->name('leave-requests.reject');
    });

    // --- Employee ---
    Route::middleware('role:employee')->prefix('employee')->name('employee.')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'employee'])
            ->name('dashboard');

        // Absensi
        Route::get('/attendance', [AttendanceController::class, 'today'])
            ->name('attendance.today');
        Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])
            ->name('attendance.checkIn');
        Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut'])
            ->name('attendance.checkOut');
        Route::get('/attendance/history', [AttendanceController::class, 'history'])
            ->name('attendance.history');

        // Pengajuan Cuti (Employee)
        Route::get('/leave', [LeaveRequestController::class, 'index'])
            ->name('leave.index');
        Route::get('/leave/create', [LeaveRequestController::class, 'create'])
            ->name('leave.create');
        Route::post('/leave', [LeaveRequestController::class, 'store'])
            ->name('leave.store');
    });
});
