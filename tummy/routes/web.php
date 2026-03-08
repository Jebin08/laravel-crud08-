<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\InterviewStudentController;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Interview demo: simple CRUD with only AJAX POST calls.
Route::get('/interview-demo', [InterviewStudentController::class, 'index'])->name('interview.demo');
Route::post('/interview-demo/action', [InterviewStudentController::class, 'action'])->name('interview.demo.action');

Route::middleware('auth.admin')
     ->prefix('admin')
     ->name('admin.')
     ->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/{id}/edit', [CourseController::class, 'edit'])->name('courses.edit');
    Route::put('/courses/{id}', [CourseController::class, 'update'])->name('courses.update');
    Route::delete('/courses/{id}', [CourseController::class, 'destroy'])->name('courses.destroy');
    Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
    Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
    Route::get('/staff/{id}/edit', [StaffController::class, 'edit'])->name('staff.edit');
    Route::put('/staff/{id}', [StaffController::class, 'update'])->name('staff.update');
    Route::delete('/staff/{id}', [StaffController::class, 'destroy'])->name('staff.destroy');
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::post('/students', [StudentController::class, 'store'])->name('students.store');
    Route::get('/students/{id}/edit', [StudentController::class, 'edit'])->name('students.edit');
    Route::put('/students/{id}', [StudentController::class, 'update'])->name('students.update');
    Route::delete('/students/{id}', [StudentController::class, 'destroy'])->name('students.destroy');
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments/create-order', [PaymentController::class, 'createOrder'])->name('payments.create-order');
    Route::post('/payments/verify', [PaymentController::class, 'verifyPayment'])->name('payments.verify');
    Route::get('/payments/{id}/invoice', [PaymentController::class, 'downloadInvoice'])->name('payments.invoice');
    Route::post('/payments/{id}/resend-email', [PaymentController::class, 'resendEmail'])->name('payments.resend-email');
    Route::get('/payments/export/csv', [PaymentController::class, 'exportCsv'])->name('payments.export-csv');
    Route::get('/payments/stats', [PaymentController::class, 'stats'])->name('payments.stats');
    Route::get('/ajax/staff-list', [PaymentController::class, 'getStaffList'])->name('ajax.staff-list');
});
