<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\OtpPasswordResetController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {

    // Registration + Email OTP Verification
    Route::get('register',         [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register',        [RegisteredUserController::class, 'store']);
    Route::get('register/verify',  [RegisteredUserController::class, 'showVerifyForm'])->name('register.verify.form');
    Route::post('register/verify', [RegisteredUserController::class, 'verifyAndRegister'])->name('register.verify');

    // Login
    Route::get('login',  [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    // Forgot Password via OTP
    Route::get('forgot-password',      [OtpPasswordResetController::class, 'showForgotForm'])->name('password.request');
    Route::post('forgot-password',     [OtpPasswordResetController::class, 'sendOtp'])->name('password.email');
    Route::get('verify-otp',           [OtpPasswordResetController::class, 'showVerifyForm'])->name('password.otp.verify.form');
    Route::post('verify-otp',          [OtpPasswordResetController::class, 'verifyOtp'])->name('password.otp.verify');
    Route::get('reset-password-otp',   [OtpPasswordResetController::class, 'showResetForm'])->name('password.otp.reset.form');
    Route::post('reset-password-otp',  [OtpPasswordResetController::class, 'resetPassword'])->name('password.otp.reset');

});

Route::middleware('auth')->group(function () {

    Route::get('confirm-password',  [ConfirmablePasswordController::class, 'show'])->name('password.confirm');
    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

});