@extends('layouts.app')

@section('title', 'Register')

@section('content')
<h2 class="text-2xl font-bold mb-6 text-center">Create Account</h2>

<form action="{{ route('register.post') }}" method="POST" class="space-y-4">
<form action="/api/register" method="POST" class="space-y-4">

    @csrf
    <div>
        <label class="block text-sm font-medium text-gray-700">Name</label>
        <input type="text" name="name" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" name="email" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Password</label>
        <input type="password" name="password" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
        <input type="password" name="password_confirmation" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
    </div>
    
    <div>
        <label class="block text-sm font-medium text-gray-700">Register as</label>
        <select name="role" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            <option value="user">User</option>
            <option value="vendor">Vendor</option>
        </select>
        <p class="text-xs text-gray-500 mt-1">Admin accounts are created by system administrators only</p>
    </div>

    <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
        Create Account
    </button>
</form>

<div class="mt-6 text-center">
    <span class="text-sm text-gray-600">Already have an account? </span>
    <a href="/login" class="text-sm text-indigo-600 hover:text-indigo-500">Sign in</a>
</div>
@endsection
