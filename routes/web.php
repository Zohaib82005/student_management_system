<?php

use App\Http\Controllers\Admin\CourseManagementController;
use App\Http\Controllers\Admin\DepartmentManagementController;
use App\Http\Controllers\Admin\EnrollmentManagementController;
use App\Http\Controllers\Admin\FeePaymentController;
use App\Http\Controllers\Admin\FeeStructureController;
use App\Http\Controllers\Admin\ClassScheduleController;
use App\Http\Controllers\Admin\CourseAllocationController;
use App\Http\Controllers\Admin\StudentManagementController;
use App\Http\Controllers\Admin\TeacherManagementController;
use App\Http\Controllers\Admin\TeachingAssignmentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
Route::get('admin/login', function () {
     return view('auth.admin-login');
})->name('admin.login');
Route::post('admin/login', [AdminController::class, 'adminLogin'])->name('admin.login.submit');

Route::get('/', [StudentController::class, 'showAll']);
Route::get('/dashboard', [StudentController::class, 'showAll'])->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__ . '/auth.php';

Route::middleware(['auth:admin'])->group(function () {
     Route::get('/profile/edit/{id}', [RegisteredUserController::class, 'edit'])->name('profile.edit');
     Route::post('/profile/update/{id}', [RegisteredUserController::class, 'update'])->name('profile.update');
     Route::get('student/create', [RegisteredUserController::class, 'create']);
     Route::post('student/create', [RegisteredUserController::class, 'store']);
     Route::get('student/del/{id}', [RegisteredUserController::class, 'destroy']);

     Route::resource('admin/students', StudentManagementController::class)->except(['show'])->names('admin.students');
     Route::resource('admin/courses', CourseManagementController::class)->except(['show'])->names('admin.courses');
     Route::resource('admin/enrollments', EnrollmentManagementController::class)->except(['show'])->names('admin.enrollments');
     Route::resource('admin/teachers', TeacherManagementController::class)->except(['show'])->names('admin.teachers');
     Route::resource('admin/teaching-assignments', TeachingAssignmentController::class)->except(['show'])->names('admin.teaching-assignments');
     Route::resource('admin/departments', DepartmentManagementController::class)->except(['show'])->names('admin.departments');
     Route::get('admin/course-allocations', [CourseAllocationController::class, 'index'])->name('admin.course-allocations.index');

     Route::resource('admin/fee-structures', FeeStructureController::class)->except(['show'])->names('admin.fee-structures');
     Route::resource('admin/fee-payments', FeePaymentController::class)->except(['show'])->names('admin.fee-payments');
     Route::get('admin/fee-payments/{fee_payment}/receipt', [FeePaymentController::class, 'receipt'])->name('admin.fee-payments.receipt');

     Route::resource('admin/schedules', ClassScheduleController::class)->except(['show'])->names('admin.schedules');

     Route::get('admin/logout', [AdminController::class, 'adminLogOut'])->name('admin.logout');
     Route::post('admin/logout', [AdminController::class, 'adminLogOut'])->name('admin.logout.post');
});

 

 