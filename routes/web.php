<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Auth;

// 1. Root Route Redirect
Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->role === 'admin' 
            ? redirect('/admin/dashboard') 
            : redirect('/employee/dashboard');
    }
    return redirect('/login');
});

// 2. Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Employee Portal Routes (Karyawan)
Route::middleware(['auth'])->group(function () {
    Route::get('/employee/dashboard', [EmployeeController::class, 'dashboard'])->name('employee.dashboard');
    Route::post('/employee/clock-in', [EmployeeController::class, 'clockIn'])->name('employee.clockin');
    Route::post('/employee/clock-out', [EmployeeController::class, 'clockOut'])->name('employee.clockout');
    Route::get('/employee/cuti-lembur', [EmployeeController::class, 'cutiLemburIndex'])->name('employee.cutilembur.index');
    Route::post('/employee/cuti-lembur', [EmployeeController::class, 'storeCutiLembur'])->name('employee.cutilembur.store');
    Route::get('/employee/gaji', [EmployeeController::class, 'gajiIndex'])->name('employee.gaji.index');
    Route::get('/employee/gaji/{id}', [EmployeeController::class, 'gajiDetail'])->name('employee.gaji.slip');
});

// 4. HRD / Admin Portal Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Employee CRUD Management
    Route::get('/admin/karyawan', [AdminController::class, 'employeeIndex'])->name('admin.karyawan.index');
    Route::post('/admin/karyawan', [AdminController::class, 'employeeStore'])->name('admin.karyawan.store');
    Route::put('/admin/karyawan/{id}', [AdminController::class, 'employeeUpdate'])->name('admin.karyawan.update');
    Route::delete('/admin/karyawan/{id}', [AdminController::class, 'employeeDestroy'])->name('admin.karyawan.destroy');
    
    // Requests Verification
    Route::get('/admin/verifikasi', [AdminController::class, 'verificationIndex'])->name('admin.verifikasi.index');
    Route::post('/admin/verifikasi/{id}/approve', [AdminController::class, 'approveRequest'])->name('admin.verifikasi.approve');
    Route::post('/admin/verifikasi/{id}/reject', [AdminController::class, 'rejectRequest'])->name('admin.verifikasi.reject');
    
    // Attendance Recapitulation
    Route::get('/admin/rekap', [AdminController::class, 'rekapIndex'])->name('admin.rekap.index');
    
    // Payroll calculation & publishing
    Route::get('/admin/payroll', [AdminController::class, 'payrollIndex'])->name('admin.payroll.index');
    Route::post('/admin/payroll/process', [AdminController::class, 'processPayroll'])->name('admin.payroll.process');
    Route::post('/admin/payroll/{id}/publish', [AdminController::class, 'publishPayroll'])->name('admin.payroll.publish');
    Route::post('/admin/payroll/publish-all', [AdminController::class, 'publishAllPayroll'])->name('admin.payroll.publish_all');
    
    // Financial Reports
    Route::get('/admin/laporan', [AdminController::class, 'laporanIndex'])->name('admin.laporan.index');
});
