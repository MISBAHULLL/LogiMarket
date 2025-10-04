<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    public function redirect(Request $request, $provider)
    {
        $validProviders = ['google', 'facebook', 'linkedin'];
        
        if (!in_array($provider, $validProviders)) {
            return redirect('/')->with('error', 'Invalid provider');
        }

        // Cek apakah credentials dikonfigurasi
        $clientId = config("services.{$provider}.client_id");
        if (!$clientId || $clientId === 'null' || str_starts_with($clientId, 'demo_')) {
            return $this->simulateOAuth($request, $provider);
        }

        try {
            // Ask Google to show the account picker and request offline access (refresh token)
            return Socialite::driver($provider)
                ->with([
                    'prompt' => 'select_account',
                    'access_type' => 'offline',
                ])
                ->redirect();
        } catch (\Exception $e) {
            return redirect('/')->with('error', ucfirst($provider) . ' login failed: ' . $e->getMessage());
        }
    }

    private function simulateOAuth(Request $request, $provider)
    {
        $defaults = [
            'name' => ucfirst($provider) . ' Demo User',
            'provider' => $provider,
            'provider_id' => 'demo_' . $provider . '_123',
            'email_verified_at' => now(),
        ];
        if (Schema::hasColumn('users', 'role')) {
            $defaults['role'] = 'user';
        }
        $user = User::firstOrCreate(['email' => "demo_{$provider}@example.com"], $defaults);

        Auth::login($user);
        $request->session()->regenerate();
        return redirect('/user/dashboard')->with('success', 'Successfully logged in with ' . ucfirst($provider) . ' (Demo)');
    }

    public function callback(Request $request, $provider)
    {
        try {
            // Use stateless() for callback to avoid state mismatch when using API clients
            $socialUser = Socialite::driver($provider)->stateless()->user();
            
            $user = User::where('email', $socialUser->getEmail())->first();
            
            if ($user) {
                // Update existing user with provider info
                $user->update([
                    'provider' => $provider,
                    'provider_id' => $socialUser->getId(),
                ]);
            } else {
                // Create new user
                $attrs = [
                    'name' => $socialUser->getName(),
                    'email' => $socialUser->getEmail(),
                    'provider' => $provider,
                    'provider_id' => $socialUser->getId(),
                    'email_verified_at' => now(),
                ];
                if (Schema::hasColumn('users', 'role')) {
                    $attrs['role'] = 'user';
                }
                $user = User::create($attrs);
            }

            Auth::login($user);
            $request->session()->regenerate();
            $hasRole = Schema::hasColumn('users', 'role');
            $effectiveRole = $hasRole ? ($user->role ?? 'user') : ((env('ADMIN_EMAIL') && strtolower($user->email) === strtolower(env('ADMIN_EMAIL'))) ? 'admin' : 'user');

            switch ($effectiveRole) {
                case 'admin':
                    return redirect('/admin/dashboard');
                case 'vendor':
                    return redirect('/vendor/dashboard');
                case 'user':
                default:
                    return redirect('/user/dashboard');
            }
            
        } catch (\Exception $e) {
            return redirect('/')->with('error', 'Social login failed: ' . $e->getMessage());
        }
    }
}