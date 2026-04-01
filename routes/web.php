<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsUser;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

/* Admin */
Route::get('/login', [AdminController::class, 'index'])->name('admin_login');
Route::post('/login_submit', [AdminController::class, 'login_submit'])->name('login_submit');
Route::get('/verify', [AdminController::class, 'ShowVerification'])->name('custom.verification.form');
Route::post('/verify', [AdminController::class, 'VerificationVerify'])->name('custom.verification.verify');


Route::prefix('admin')->middleware(['auth', 'verified',IsAdmin::class])->group(function () {
    Route::get('dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    Route::get('logout', [AdminController::class, 'AdminLogout'])
        ->name('adminlogout');
});

Route::prefix('user')->middleware(['auth', 'verified',IsUser::class])->group(function () {
    Route::get('dashboard', function () {
        return view('admin.dashboard');
    })->name('user.dashboard');
    Route::get('logout', [AdminController::class, 'AdminLogout'])
        ->name('adminlogout');
});