<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Auth (manual, supaya middleware guest/auth presisi dan tidak bentrok)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    // Bisa diakses semua user yang login (admin maupun non-admin)
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/apps/{application}/launch/{environment?}', [App\Http\Controllers\AppLaunchController::class, 'launch'])->name('apps.launch');

    // Khusus admin
    Route::middleware('admin')->group(function () {
        Route::resource('users', App\Http\Controllers\UserController::class);
        Route::resource('companies', App\Http\Controllers\CompanyController::class);
        Route::resource('departments', App\Http\Controllers\DepartmentController::class);
        Route::resource('wilker', App\Http\Controllers\WilkerController::class);
        Route::resource('unit-kerja', App\Http\Controllers\UnitKerjaController::class);
        Route::resource('applications', App\Http\Controllers\ApplicationController::class);
    });
});
