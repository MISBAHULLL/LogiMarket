@extends('layouts.app')

@section('title', 'Verify Email')

@section('content')
<h2 class="text-2xl font-bold mb-6 text-center">Verify Your Email</h2>

@if (session('message'))
    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
        {{ session('message') }}
    </div>
@endif

<div class="text-center mb-6">
    <p class="text-gray-600 mb-4">
        Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you?
    </p>
    
    <p class="text-gray-600 mb-6">
        If you didn't receive the email, we will gladly send you another.
    </p>
</div>

<form method="POST" action="{{ route('verification.send') }}" class="text-center">
    @csrf
    <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
        Resend Verification Email
    </button>
</form>

<div class="mt-6 text-center">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="text-sm text-gray-600 hover:text-gray-800 underline">
            Log Out
        </button>
    </form>
</div>
@endsection