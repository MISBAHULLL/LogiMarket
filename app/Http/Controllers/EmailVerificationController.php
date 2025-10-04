<?php

namespace App\Http\Controllers;

use App\Mail\VerificationCodeMail;
use App\Models\EmailVerificationCode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class EmailVerificationController extends Controller
{
    public function sendCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Email not found or invalid',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        // Hapus kode verifikasi lama yang belum expired
        EmailVerificationCode::where('email', $request->email)
            ->where('used', false)
            ->delete();

        // Buat kode verifikasi baru
        $verificationCode = EmailVerificationCode::create([
            'email' => $user->email,
            'code' => EmailVerificationCode::generateCode(),
            'expires_at' => now()->addMinutes(15), // Kode berlaku 15 menit
            'used' => false,
        ]);

        try {
            // Cek apakah email configuration sudah benar
            $mailer = config('mail.default');
            $username = config("mail.mailers.{$mailer}.username");
            
            // Jika masih default atau log mode, berikan response khusus
            if ($mailer === 'log' || empty($username) || $username === 'your_gmail@gmail.com') {
                // Log kode untuk testing
                Log::info("Email Verification Code for {$user->email}: {$verificationCode->code}");
                
                return response()->json([
                    'success' => true,
                    'message' => 'Verification code generated (check logs for testing)',
                    'test_mode' => true,
                    'code' => $verificationCode->code, // Hanya untuk testing
                    'expires_at' => $verificationCode->expires_at
                ]);
            }
            
            // Kirim email dengan konfigurasi yang sudah benar
            Mail::to($user->email)->send(new VerificationCodeMail($verificationCode));

            return response()->json([
                'success' => true,
                'message' => 'Verification code has been sent to your email address',
                'expires_at' => $verificationCode->expires_at
            ]);
        } catch (\Exception $e) {
            // Log error untuk debugging
            Log::error("Failed to send verification email: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to send email. Please try again later.',
                'error_details' => config('app.debug') ? $e->getMessage() : 'Email service temporarily unavailable'
            ], 500);
        }
    }

    public function verifyCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'code' => 'required|string|size:6'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid input',
                'errors' => $validator->errors()
            ], 422);
        }

        $verificationCode = EmailVerificationCode::where('email', $request->email)
            ->where('code', $request->code)
            ->where('used', false)
            ->first();

        if (!$verificationCode) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid verification code'
            ], 422);
        }

        if ($verificationCode->isExpired()) {
            return response()->json([
                'success' => false,
                'message' => 'Verification code has expired'
            ], 422);
        }

        // Mark sebagai used
        $verificationCode->update(['used' => true]);

        // Update user email_verified_at
        $user = User::where('email', $request->email)->first();
        $user->update(['email_verified_at' => now()]);

        return response()->json([
            'success' => true,
            'message' => 'Email verified successfully',
            'user' => $user
        ]);
    }

    public function showVerificationForm(Request $request)
    {
        $email = $request->get('email');
        return view('auth.verify-email-code', compact('email'));
    }
}
