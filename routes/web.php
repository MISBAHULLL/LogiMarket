<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InertiaAuthController;
use App\Http\Controllers\SocialAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes - Inertia.js
|--------------------------------------------------------------------------
| 
| Routes menggunakan Inertia.js untuk render React components
| Semua route mengembalikan Inertia::render() bukan view()
|
*/

/*
|--------------------------------------------------------------------------
| Guest Routes (Unauthenticated)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    // Home redirect to login
    Route::get('/', [InertiaAuthController::class, 'showLogin'])->name('home');
    
    // Authentication Pages
    Route::get('/login', [InertiaAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [InertiaAuthController::class, 'login']);
    
    Route::get('/register', [InertiaAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [InertiaAuthController::class, 'register']);
    
    // Email Verification
    Route::get('/verify-email', [InertiaAuthController::class, 'showVerifyEmail'])->name('verification.notice');
    Route::post('/verify-email', [InertiaAuthController::class, 'verifyEmail'])->name('verification.verify');
    Route::post('/resend-verification', [InertiaAuthController::class, 'resendVerification'])->name('verification.resend');
    
    // Social Authentication
    Route::get('/auth/{provider}', [SocialAuthController::class, 'redirect'])->name('auth.redirect');
    Route::get('/auth/callback/{provider}', [SocialAuthController::class, 'callback'])->name('auth.callback');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [InertiaAuthController::class, 'logout'])->name('logout');
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');
    
    // Admin Routes
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/orders', function () {
            return inertia('Admin/Orders');
        })->name('orders');
        Route::get('/reports', function () {
            return inertia('Admin/Reports');
        })->name('reports');
        Route::get('/logs', function () {
            return inertia('Admin/Logs');
        })->name('logs');
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    });
});

// Fallback untuk route yang tidak ditemukan
Route::fallback(function () {
    return redirect()->route('login');
});
