<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Check Role Middleware
 * 
 * Middleware untuk mengecek role user
 * Mendukung fallback ke ADMIN_EMAIL jika kolom role tidak ada
 */
class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Cek apakah user sudah login
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // Jika kolom role tidak ada, gunakan fallback ADMIN_EMAIL
        if (!isset($request->user()->role)) {
            $isAdmin = env('ADMIN_EMAIL') && 
                       strtolower($request->user()->email) === strtolower(env('ADMIN_EMAIL'));
            
            if ($role === 'admin' && !$isAdmin) {
                abort(403, 'Unauthorized access');
            }
        } else {
            // Jika kolom role ada, cek role user
            if ($request->user()->role !== $role) {
                abort(403, 'Unauthorized access');
            }
        }

        return $next($request);
    }
}
