<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

// Auth views
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

Route::get('/reset-password/{token}', function (Request $request, string $token) {
    return view('auth.reset-password', ['token' => $token, 'email' => $request->email]);
})->name('password.reset');

// User Dashboard
Route::get('/user/dashboard', function () {
    return view('user.dashboard');
})->middleware(['auth'])->name('user.dashboard');

// Vendor Routes
Route::get('/vendor/login', [App\Http\Controllers\VendorController::class, 'showLoginForm'])->name('vendor.login');
Route::post('/vendor/login', [App\Http\Controllers\VendorController::class, 'login'])->name('vendor.login.post');
Route::get('/vendor/dashboard', [App\Http\Controllers\VendorController::class, 'dashboard'])
    ->middleware(['auth', 'role:vendor'])->name('vendor.dashboard');

// Admin Routes (hidden URL)
Route::get('/admin/login', [App\Http\Controllers\AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [App\Http\Controllers\AdminController::class, 'login'])->name('admin.login.post');
Route::get('/admin/dashboard', [App\Http\Controllers\AdminController::class, 'dashboard'])
    ->middleware(['auth', 'role:admin'])->name('admin.dashboard');

// Redirect old dashboard path to role-specific dashboard
Route::get('/dashboard', function () {
    $user = Auth::user();
    if (!$user) {
        return redirect('/login');
    }
    $hasRole = Schema::hasColumn('users', 'role');
    if ($hasRole) {
        switch ($user->role) {
            case 'admin':
                return redirect('/admin/dashboard');
            case 'vendor':
                return redirect('/vendor/dashboard');
            default:
                return redirect('/user/dashboard');
        }
    }
    // No role column: treat ADMIN_EMAIL as admin, others as user
    if (env('ADMIN_EMAIL') && strtolower($user->email) === strtolower(env('ADMIN_EMAIL'))) {
        return redirect('/admin/dashboard');
    }
    return redirect('/user/dashboard');
})->middleware('auth');

// Web form handlers
Route::post('/login', [App\Http\Controllers\AuthController::class, 'webLogin'])->name('login.post');
Route::post('/register', [App\Http\Controllers\AuthController::class, 'webRegister'])->name('register.post');
Route::post('/forgot-password', [App\Http\Controllers\AuthController::class, 'webForgotPassword'])->name('password.email');
Route::post('/reset-password', [App\Http\Controllers\AuthController::class, 'webResetPassword'])->name('password.update');
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'webLogout'])->name('logout');

// Social auth routes
Route::middleware('web')->group(function () {
    Route::get('/auth/{provider}', [App\Http\Controllers\SocialAuthController::class, 'redirect'])->name('social.redirect');
    Route::get('/auth/{provider}/callback', [App\Http\Controllers\SocialAuthController::class, 'callback'])->name('social.callback');
});

// Legacy email verification routes removed; using OTP flow below

// New Email verification with code
Route::get('/email/verify-code', [App\Http\Controllers\EmailVerificationController::class, 'showVerificationForm'])->name('email.verify.form');
Route::post('/email/send-code', [App\Http\Controllers\EmailVerificationController::class, 'sendCode'])->name('email.send.code');
Route::post('/email/verify-code', [App\Http\Controllers\EmailVerificationController::class, 'verifyCode'])->name('email.verify.code');

Route::get('/', function () {
    return redirect('/login');
});

// SPA host for React under /app namespace (avoid clashing with existing routes)
Route::get('/app/{any?}', function () {
    return view('app');
})->where('any', '.*');

// Optional: send any unknown route to login
Route::fallback(function () {
    return redirect('/login');
});
