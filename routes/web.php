<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\SuperAdmin\SuperAdminController;
use App\Http\Controllers\SuperAdmin\AdminManagementController;
use App\Http\Controllers\SuperAdmin\UserManagementController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\ListingController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\User\UserDashboardController;

Route::get('/', function () { return redirect()->route('login'); });

// ─── AUTH ────────────────────────────────────────────────────────
Route::get('/login',     [LoginController::class,    'showLogin'])->name('login');
Route::post('/login',    [LoginController::class,    'login'])->name('login.post');
Route::post('/logout',   [LoginController::class,    'logout'])->name('logout');
Route::get('/register',  [RegisterController::class, 'showRegister'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

// ─── SUPER ADMIN ─────────────────────────────────────────────────
Route::get('/superadmin/dashboard',        [SuperAdminController::class,     'dashboard'])->name('superadmin.dashboard');
Route::get('/superadmin/admins',           [AdminManagementController::class,'index'])->name('superadmin.admins.index');
Route::get('/superadmin/admins/create',    [AdminManagementController::class,'create'])->name('superadmin.admins.create');
Route::post('/superadmin/admins',          [AdminManagementController::class,'store'])->name('superadmin.admins.store');
Route::get('/superadmin/admins/{id}/edit', [AdminManagementController::class,'edit'])->name('superadmin.admins.edit');
Route::put('/superadmin/admins/{id}',      [AdminManagementController::class,'update'])->name('superadmin.admins.update');
Route::delete('/superadmin/admins/{id}',   [AdminManagementController::class,'destroy'])->name('superadmin.admins.destroy');
Route::get('/superadmin/users',            [UserManagementController::class, 'index'])->name('superadmin.users.index');
Route::get('/superadmin/users/create',     [UserManagementController::class, 'create'])->name('superadmin.users.create');
Route::post('/superadmin/users',           [UserManagementController::class, 'store'])->name('superadmin.users.store');
Route::get('/superadmin/users/{id}/edit',  [UserManagementController::class, 'edit'])->name('superadmin.users.edit');
Route::put('/superadmin/users/{id}',       [UserManagementController::class, 'update'])->name('superadmin.users.update');
Route::delete('/superadmin/users/{id}',    [UserManagementController::class, 'destroy'])->name('superadmin.users.destroy');

// ─── ADMIN ───────────────────────────────────────────────────────
Route::get('/admin/dashboard',             [AdminDashboardController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/users',                 [AdminUserController::class,      'index'])->name('admin.users.index');
Route::get('/admin/users/create',          [AdminUserController::class,      'create'])->name('admin.users.create');
Route::post('/admin/users',                [AdminUserController::class,      'store'])->name('admin.users.store');
Route::get('/admin/users/{id}/edit',       [AdminUserController::class,      'edit'])->name('admin.users.edit');
Route::put('/admin/users/{id}',            [AdminUserController::class,      'update'])->name('admin.users.update');
Route::delete('/admin/users/{id}',         [AdminUserController::class,      'destroy'])->name('admin.users.destroy');

// ─── LISTINGS ────────────────────────────────────────────────────
Route::get('/admin/listings',              [ListingController::class, 'index'])->name('admin.listings.index');
Route::get('/admin/listings/create',       [ListingController::class, 'create'])->name('admin.listings.create');
Route::post('/admin/listings',             [ListingController::class, 'store'])->name('admin.listings.store');
Route::get('/admin/listings/{id}',         [ListingController::class, 'show'])->name('admin.listings.show');
Route::get('/admin/listings/{id}/edit',    [ListingController::class, 'edit'])->name('admin.listings.edit');
Route::put('/admin/listings/{id}',         [ListingController::class, 'update'])->name('admin.listings.update');
Route::delete('/admin/listings/{id}',      [ListingController::class, 'destroy'])->name('admin.listings.destroy');

// ─── STUDENTS ────────────────────────────────────────────────────
Route::get('/admin/students',              [StudentController::class, 'index'])->name('admin.students.index');
Route::get('/admin/students/create',       [StudentController::class, 'create'])->name('admin.students.create');
Route::post('/admin/students',             [StudentController::class, 'store'])->name('admin.students.store');
Route::get('/admin/students/{id}',         [StudentController::class, 'show'])->name('admin.students.show');
Route::get('/admin/students/{id}/edit',    [StudentController::class, 'edit'])->name('admin.students.edit');
Route::put('/admin/students/{id}',         [StudentController::class, 'update'])->name('admin.students.update');
Route::delete('/admin/students/{id}',      [StudentController::class, 'destroy'])->name('admin.students.destroy');

// ─── TEACHERS ────────────────────────────────────────────────────
Route::get('/admin/teachers',              [TeacherController::class, 'index'])->name('admin.teachers.index');
Route::get('/admin/teachers/create',       [TeacherController::class, 'create'])->name('admin.teachers.create');
Route::post('/admin/teachers',             [TeacherController::class, 'store'])->name('admin.teachers.store');
Route::get('/admin/teachers/{id}',         [TeacherController::class, 'show'])->name('admin.teachers.show');
Route::get('/admin/teachers/{id}/edit',    [TeacherController::class, 'edit'])->name('admin.teachers.edit');
Route::put('/admin/teachers/{id}',         [TeacherController::class, 'update'])->name('admin.teachers.update');
Route::delete('/admin/teachers/{id}',      [TeacherController::class, 'destroy'])->name('admin.teachers.destroy');

// ─── GENERAL USER ────────────────────────────────────────────────
Route::get('/user/dashboard',              [UserDashboardController::class, 'dashboard'])->name('user.dashboard');
Route::get('/user/profile',                [UserDashboardController::class, 'profile'])->name('user.profile');
Route::put('/user/profile',                [UserDashboardController::class, 'updateProfile'])->name('user.profile.update');