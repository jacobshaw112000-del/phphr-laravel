<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\SalaryController;

Route::get('/', function () { return view('welcome'); });

// Dashboard
use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// AJAX & Extra routes
Route::get('/employees/ajax', [EmployeeController::class, 'ajax'])->name('employees.ajax');
Route::get('/employees/export', [EmployeeController::class, 'export'])->name('employees.export');
Route::get('/employees/profile', [EmployeeController::class, 'profile'])->name('employees.profile');

// Resource routes (index, create, store, edit, update, destroy)
Route::resource('employees', EmployeeController::class);

Route::get('/employees/{id}/pdf', [EmployeeController::class, 'downloadPdf'])
    ->name('employees.pdf');

// Attendance Routes
Route::get('/attendance/ajax', [AttendanceController::class, 'ajax'])->name('attendance.ajax');
Route::resource('attendance', AttendanceController::class);

// Salary Routes
Route::get('/salary', [SalaryController::class, 'index'])->name('salary.index');
Route::get('/salary/payslip/{id}', [SalaryController::class, 'downloadPayslip'])
    ->name('salary.payslip');
    
// Advance Salaries Routes
Route::resource('advances', App\Http\Controllers\AdvanceController::class);