<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

/**
 * Dashboard Controller
 * 
 * Handles dashboard and profile pages for authenticated users
 */
class DashboardController extends Controller
{
    /**
     * Show dashboard page
     * 
     * @return \Inertia\Response
     */
    public function index()
    {
        return Inertia::render('Dashboard');
    }

    /**
     * Show profile page
     * 
     * @return \Inertia\Response
     */
    public function profile()
    {
        return Inertia::render('Profile');
    }

    /**
     * Update user profile
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $request->user()->id,
        ]);

        $request->user()->update($request->only('name', 'email'));

        return back()->with('success', 'Profile updated successfully!');
    }
}
