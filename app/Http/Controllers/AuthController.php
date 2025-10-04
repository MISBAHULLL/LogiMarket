<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\EmailVerificationCode;
use App\Mail\VerificationCodeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            // 'role' optional; only used if users.role column exists
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ];
        if (Schema::hasColumn('users', 'role')) {
            $data['role'] = $request->input('role', 'user');
        }

        $user = User::create($data);

        // Send OTP for email verification
        $this->sendVerificationCode($user);

        return response()->json([
            'success' => true,
            'message' => 'Account created. Please verify your email with the OTP sent.',
            'next' => url('/email/verify-code?email=' . urlencode($user->email)),
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $user = Auth::user();

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? response()->json(['message' => 'Reset link sent to your email'])
            : response()->json(['error' => 'Unable to send reset link'], 400);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ]);
                $user->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? response()->json(['message' => 'Password reset successfully'])
            : response()->json(['error' => 'Invalid token'], 400);
    }

    // ======================
    // Web form handlers
    // ======================

    public function webLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Coba login
        if (!Auth::attempt($request->only('email', 'password'))) {
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->withInput();
        }

        $user = Auth::user();

        // Determine role with fallback when users.role is missing
        $hasRoleColumn = Schema::hasColumn('users', 'role');
        $isAdmin = $hasRoleColumn ? ($user->role === 'admin') : (env('ADMIN_EMAIL') && strtolower($user->email) === strtolower(env('ADMIN_EMAIL')));

        // Kalau belum verifikasi (skip untuk admin)
        if (!$isAdmin && !$user->hasVerifiedEmail()) {
            Auth::logout();
            return back()->withErrors([
                'email' => 'Email kamu belum diverifikasi. Silakan cek inbox atau klik "Kirim ulang verifikasi".'
            ])->withInput();
        }

        // Redirect sesuai role
        switch ($hasRoleColumn ? $user->role : ($isAdmin ? 'admin' : 'user')) {
            case 'admin':
                return redirect('/admin/dashboard');
            case 'vendor':
                return redirect('/vendor/dashboard');
            default:
                return redirect('/user/dashboard');
        }
    }

    public function webRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8|confirmed',
            // Don't require role because some DBs don't have users.role; if present, we'll default to 'user'
        ]);


        $existingUser = User::where('email', $request->email)->first();

        if ($existingUser) {
            if (!$existingUser->hasVerifiedEmail()) {
                // Switch to OTP flow for existing unverified accounts
                $this->sendVerificationCode($existingUser);
                return redirect()->route('email.verify.form', ['email' => $existingUser->email])
                    ->with('info', 'Email sudah terdaftar tapi belum diverifikasi. Kode OTP baru sudah dikirim.');
            }

            return redirect('/login')->with('info', 'Email sudah terdaftar dan diverifikasi. Silakan login.');
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ];

        // If users.role column exists, set default role as 'user' unless provided
        if (Schema::hasColumn('users', 'role')) {
            $data['role'] = $request->input('role', 'user');
        }

        $user = User::create($data);

        // Kirim kode verifikasi email lalu arahkan ke halaman input OTP
        $this->sendVerificationCode($user);

        return redirect()->route('email.verify.form', ['email' => $user->email])
            ->with('success', 'Akun berhasil dibuat. Silakan masukkan kode OTP yang dikirim ke email Anda.');
    }

    public function webLogout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'You have been logged out.');
    }

    public function webForgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }

    public function webResetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect('/login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }

    private function sendVerificationCode(User $user)
    {
        // Hapus kode verifikasi lama yang belum used
        EmailVerificationCode::where('email', $user->email)
            ->where('used', false)
            ->delete();

        // Buat kode verifikasi baru
        $verificationCode = EmailVerificationCode::create([
            'email' => $user->email,
            'code' => EmailVerificationCode::generateCode(),
            'expires_at' => now()->addMinutes(15), // Kode berlaku 15 menit
            'used' => false,
        ]);

        // Kirim email
        try {
            Mail::to($user->email)->send(new VerificationCodeMail($verificationCode));
        } catch (\Exception $e) {
            // Log error jika gagal kirim email
            Log::error('Failed to send verification email: ' . $e->getMessage());
        }

        return $verificationCode;
    }
}
