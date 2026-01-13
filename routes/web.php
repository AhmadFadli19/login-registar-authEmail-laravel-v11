<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

// Landing
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Verify Email
Route::get('/verify', [AuthController::class, 'showVerify'])->name('verify.show');
Route::post('/verify', [AuthController::class, 'verify'])->name('verify');
Route::post('/verify/resend', [AuthController::class, 'resendCode'])->name('verify.resend');

// Login (Split)
Route::get('/login/admin', [AuthController::class, 'showLoginAdmin'])->name('login.admin');
Route::post('/login/admin', [AuthController::class, 'loginAdmin']);

Route::get('/login/user', [AuthController::class, 'showLoginUser'])->name('login.user');
Route::post('/login/user', [AuthController::class, 'loginUser']);

// Forgot Password
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('forgot.password');
Route::post('/forgot-password', [AuthController::class, 'sendResetCode']);
Route::get('/reset/verify', [AuthController::class, 'showResetVerify'])->name('reset.verify.show');
Route::post('/reset/verify', [AuthController::class, 'verifyResetCode'])->name('reset.verify');
Route::get('/reset/password', [AuthController::class, 'showResetPassword'])->name('reset.password.show');
Route::post('/reset/password', [AuthController::class, 'resetPassword'])->name('reset.password');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard (Protected)
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->middleware('role:admin')
        ->name('admin.dashboard');

    Route::get('/user/dashboard', [DashboardController::class, 'user'])
        ->middleware('role:user')
        ->name('user.dashboard');

    Route::get('/developer/dashboard', [DashboardController::class, 'developer'])
        ->middleware('role:developer')
        ->name('developer.dashboard');
});
