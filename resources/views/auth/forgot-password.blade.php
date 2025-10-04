@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')
<h2 class="text-2xl font-bold mb-6 text-center">Reset Password</h2>

<p class="text-sm text-gray-600 mb-4 text-center">
    Forgot your password? No problem. Just let us know your email address and we will email you a password reset link.
</p>

@if (session('status'))
    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
        {{ session('status') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form action="{{ route('password.email') }}" method="POST" class="space-y-4">
<form action="/api/forgot-password" method="POST" class="space-y-4">

    @csrf
    <div>
        <label class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" name="email" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
    </div>

    <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
        Email Password Reset Link
    </button>
</form>

<div class="mt-6 text-center">
    <a href="/login" class="text-sm text-indigo-600 hover:text-indigo-500">Back to login</a>
</div>
@endsection
