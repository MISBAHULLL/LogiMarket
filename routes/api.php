<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SocialAuthController;
use App\Http\Controllers\InertiaAuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Auth routes (API endpoints for AJAX calls)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

// Email verification routes (API endpoints)
Route::post('/email/send-code', [InertiaAuthController::class, 'sendVerificationCode']);
Route::post('/email/verify-code', [InertiaAuthController::class, 'verifyEmail']);
Route::post('/email/resend-code', [InertiaAuthController::class, 'resendVerificationCode']);

// Social auth routes
Route::get('/auth/{provider}', [SocialAuthController::class, 'redirect']);
Route::get('/auth/callback/{provider}', [SocialAuthController::class, 'callback']);


Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});
