<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use App\Models\User;

class AdminController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // If users.role column doesn't exist (legacy DB), fall back to ADMIN_EMAIL env
        if (Schema::hasColumn('users', 'role')) {
            $user = User::where('email', $request->email)->where('role', 'admin')->first();
        } else {
            $user = User::where('email', $request->email)->first();
            $adminEmail = env('ADMIN_EMAIL');
            if (!$user || !$adminEmail || strtolower($user->email) !== strtolower($adminEmail)) {
                $user = null;
            }
        }

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'email' => 'Invalid admin credentials.',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/admin/dashboard');
    }

    public function dashboard()
    {
        // Handle databases without users.role column gracefully
        if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'role')) {
            $userCount = User::where('role', '!=', 'admin')->count();
            $vendorCount = User::where('role', 'vendor')->count();
        } else {
            $adminEmail = env('ADMIN_EMAIL');
            $userCount = User::when($adminEmail, function ($q) use ($adminEmail) {
                return $q->where('email', '!=', $adminEmail);
            })->count();
            // Without a role column, we cannot distinguish vendors reliably
            $vendorCount = 0;
        }

        return view('admin.dashboard', compact('userCount', 'vendorCount'));
    }
}
