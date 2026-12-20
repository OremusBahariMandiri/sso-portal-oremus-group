<?php

use App\Http\Controllers\Auth\AccountSetupController;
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

// Setup wajib untuk user baru (ganti password + isi email)
Route::middleware('auth')->group(function () {
    Route::get('/account/setup', [AccountSetupController::class, 'show'])->name('account.setup');
    Route::put('/account/setup', [AccountSetupController::class, 'update'])->name('account.setup.update');
});

Route::middleware(['auth', 'account.setup'])->group(function () {
    // Bisa diakses semua user yang login (admin maupun non-admin)
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/apps/{application}/launch/{environment?}', [App\Http\Controllers\AppLaunchController::class, 'launch'])->name('apps.launch');
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile/password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])
        ->middleware('throttle:6,1')
        ->name('profile.password');

    // Khusus admin
    Route::middleware('admin')->group(function () {
        Route::resource('users', App\Http\Controllers\UserController::class);
        Route::resource('companies', App\Http\Controllers\CompanyController::class);
        Route::resource('departments', App\Http\Controllers\DepartmentController::class);
        Route::resource('wilker', App\Http\Controllers\WilkerController::class);
        Route::resource('unit-kerja', App\Http\Controllers\UnitKerjaController::class);
        Route::resource('applications', App\Http\Controllers\ApplicationController::class);
        Route::get('activity-logs', [App\Http\Controllers\ActivityLogController::class, 'index'])->name('activity-logs.index');
    });
});
