@extends('layouts.app')

@section('title', 'Admin Login')

@section('content')
<h2 class="text-2xl font-bold mb-6 text-center">Admin Login</h2>

@if ($errors->any())
    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form action="{{ route('admin.login.post') }}" method="POST" class="space-y-4">
    @csrf
    <div>
        <label class="block text-sm font-medium text-gray-700">Admin Email</label>
        <input type="email" name="email" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500">
    </div>
    
    <div>
        <label class="block text-sm font-medium text-gray-700">Admin Password</label>
        <input type="password" name="password" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500">
    </div>
    
    <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
        Login as Admin
    </button>
</form>

<div class="mt-6 text-center">
    <p class="text-xs text-gray-500">Admin access only</p>
</div>
@endsection