<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

/**
 * Admin Controller
 * 
 * Handles admin panel pages and operations
 */
class AdminController extends Controller
{
    /**
     * Show admin dashboard
     * 
     * @return \Inertia\Response
     */
    public function dashboard()
    {
        // Get system statistics
        $stats = [
            'totalUsers' => User::count(),
            'totalOrders' => 0, // Placeholder
            'totalRevenue' => '$0', // Placeholder
            'activeUsers' => User::whereNotNull('email_verified_at')->count(),
        ];

        // Get recent users
        $recentUsers = User::latest()
            ->take(5)
            ->get(['id', 'name', 'email', 'created_at']);

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'recentUsers' => $recentUsers,
        ]);
    }

    /**
     * Show users management page
     * 
     * @return \Inertia\Response
     */
    public function users()
    {
        $users = User::latest()
            ->get(['id', 'name', 'email', 'role', 'email_verified_at', 'created_at']);

        return Inertia::render('Admin/Users', [
            'users' => $users,
        ]);
    }

    /**
     * Show admin settings page
     * 
     * @return \Inertia\Response
     */
    public function settings()
    {
        return Inertia::render('Admin/Settings');
    }
}
