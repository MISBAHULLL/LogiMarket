<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\EmailVerificationCode;
use App\Mail\VerificationCodeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

/**
 * Inertia Auth Controller
 * 
 * Handles authentication with Inertia.js responses
 * Returns React components instead of Blade views
 * 
 * Flow:
 * 1. User requests page (e.g., /login)
 * 2. Controller returns Inertia::render('Auth/Login')
 * 3. Inertia loads React component from resources/js/Pages/Auth/Login.tsx
 * 4. User submits form
 * 5. Controller processes and returns Inertia response or redirect
 */
class InertiaAuthController extends Controller
{
    /**
     * Show login page
     */
    public function showLogin()
    {
        return Inertia::render('Auth/Login', [
            'canResetPassword' => true,
            'status' => session('status'),
        ]);
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Attempt authentication
        if (!Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'The provided credentials are incorrect.',
            ]);
        }

        $user = Auth::user();

        // Check email verification (skip for admin)
        $hasRoleColumn = Schema::hasColumn('users', 'role');
        $isAdmin = $hasRoleColumn 
            ? ($user->role === 'admin') 
            : (env('ADMIN_EMAIL') && strtolower($user->email) === strtolower(env('ADMIN_EMAIL')));

        if (!$isAdmin && !$user->hasVerifiedEmail()) {
            Auth::logout();
            throw ValidationException::withMessages([
                'email' => 'Please verify your email before logging in.',
            ]);
        }

        $request->session()->regenerate();

        // Redirect based on role
        $role = $hasRoleColumn ? ($user->role ?? 'user') : ($isAdmin ? 'admin' : 'user');
        
        return match($role) {
            'admin' => redirect()->intended('/admin/dashboard'),
            'vendor' => redirect()->intended('/vendor/dashboard'),
            default => redirect()->intended('/dashboard'),
        };
    }

    /**
     * Show registration page
     */
    public function showRegister()
    {
        return Inertia::render('Auth/Register');
    }

    /**
     * Handle registration request
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Create user
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ];

        if (Schema::hasColumn('users', 'role')) {
            $data['role'] = 'user';
        }

        $user = User::create($data);

        // Send verification code
        $this->sendVerificationCode($user);

        // Redirect to verification page
        return redirect()->route('verification.notice', ['email' => $user->email])
            ->with('success', 'Account created! Please check your email for verification code.');
    }

    /**
     * Show email verification page
     */
    public function showVerifyEmail(Request $request)
    {
        $email = $request->query('email');

        if (!$email) {
            return redirect()->route('login');
        }

        return Inertia::render('Auth/VerifyEmail', [
            'email' => $email,
        ]);
    }

    /**
     * Handle email verification
     */
    public function verifyEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|string|size:6',
        ]);

        // Find verification code
        $verificationCode = EmailVerificationCode::where('email', $request->email)
            ->where('code', $request->code)
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->first();

        if (!$verificationCode) {
            throw ValidationException::withMessages([
                'code' => 'Invalid or expired verification code.',
            ]);
        }

        // Mark code as used
        $verificationCode->update(['used' => true]);

        // Verify user email
        $user = User::where('email', $request->email)->first();
        if ($user && !$user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }

        // Log user in
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Email verified successfully!');
    }

    /**
     * Resend verification code
     */
    public function resendVerification(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            throw ValidationException::withMessages([
                'email' => 'User not found.',
            ]);
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('login')
                ->with('info', 'Email already verified.');
        }

        $this->sendVerificationCode($user);

        return back()->with('success', 'Verification code sent!');
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Logged out successfully.');
    }

    /**
     * Send verification code to user email
     * 
     * @param User $user
     * @return EmailVerificationCode
     */
    private function sendVerificationCode(User $user)
    {
        // Delete old unused codes
        EmailVerificationCode::where('email', $user->email)
            ->where('used', false)
            ->delete();

        // Create new verification code
        $verificationCode = EmailVerificationCode::create([
            'email' => $user->email,
            'code' => EmailVerificationCode::generateCode(),
            'expires_at' => now()->addMinutes(15),
            'used' => false,
        ]);

        // Send email
        try {
            Mail::to($user->email)->send(new VerificationCodeMail($verificationCode));
        } catch (\Exception $e) {
            Log::error('Failed to send verification email: ' . $e->getMessage());
        }

        return $verificationCode;
    }
}
