<?php

use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Route;

// Halaman utama absensi
Route::get('/', [AttendanceController::class, 'index'])->name('attendance.index');

// API untuk ambil data employee (AJAX optional)
Route::get('/api/employees/{id}', [AttendanceController::class, 'getEmployee'])->name('employees.show');

// Submit absensi
Route::post('/api/attendance', [AttendanceController::class, 'store'])->name('attendance.store');

// Cek status shift
Route::get('/api/attendance/status', [AttendanceController::class, 'checkStatus'])->name('attendance.status');