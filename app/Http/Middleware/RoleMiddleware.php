<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            return redirect('/');
        }

        $user = Auth::user();

        $userRole = Schema::hasColumn('users', 'role') ? ($user->role ?? 'user') : null;

        // If role column is missing, allow ADMIN_EMAIL to access admin routes
        if ($userRole === null) {
            if ($role === 'admin' && env('ADMIN_EMAIL') && strtolower($user->email) === strtolower(env('ADMIN_EMAIL'))) {
                return $next($request);
            }
            // Otherwise treat as normal user
            return redirect('/user/dashboard');
        }

        if ($userRole !== $role) {
            // Redirect berdasarkan role user
            switch ($userRole) {
                case 'admin':
                    return redirect('/admin/dashboard');
                case 'vendor':
                    return redirect('/vendor/dashboard');
                case 'user':
                default:
                    return redirect('/user/dashboard');
            }
        }

        return $next($request);
    }
}