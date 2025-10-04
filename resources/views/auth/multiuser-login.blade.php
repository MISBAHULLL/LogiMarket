<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Auth Portal</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-purple-50 min-h-screen">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl w-full space-y-8">
            <!-- Header -->
            <div class="text-center">
                <div class="mx-auto h-20 w-20 bg-gradient-to-r from-blue-600 to-purple-600 rounded-full flex items-center justify-center mb-6">
                    <i class="fas fa-users text-white text-3xl"></i>
                </div>
                <h1 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                    Welcome to Auth Portal
                </h1>
                <p class="mt-2 text-gray-600 text-lg">Choose your login type to continue</p>
            </div>

            <!-- Login Options Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
                <!-- User Login -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                    <div class="p-8">
                        <div class="text-center">
                            <div class="mx-auto h-16 w-16 bg-blue-100 rounded-full flex items-center justify-center mb-6">
                                <i class="fas fa-user text-blue-600 text-2xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-3">User Login</h3>
                            <p class="text-gray-600 mb-6">Access your personal account and manage your profile</p>
                            
                            <!-- User Login Form -->
                            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                                @csrf
                                <div>
                                    <input type="email" name="email" placeholder="Email Address" required
                                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 bg-gray-50 focus:bg-white">
                                </div>
                                <div>
                                    <input type="password" name="password" placeholder="Password" required
                                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200 bg-gray-50 focus:bg-white">
                                </div>
                                <button type="submit" 
                                        class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white font-semibold py-3 px-4 rounded-xl hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-4 focus:ring-blue-200 transition-all duration-200 transform hover:scale-105">
                                    Login as User
                                </button>
                            </form>
                            
                            <!-- Social Login for Users -->
                            <div class="mt-6">
                                <div class="relative">
                                    <div class="absolute inset-0 flex items-center">
                                        <div class="w-full border-t border-gray-200"></div>
                                    </div>
                                    <div class="relative flex justify-center text-sm">
                                        <span class="px-2 bg-white text-gray-500">Or continue with</span>
                                    </div>
                                </div>
                                <div class="mt-4 grid grid-cols-3 gap-2">
                                    <a href="{{ url('/auth/google') }}" 
                                       class="w-full py-2 px-3 border border-gray-200 rounded-lg text-gray-700 bg-white hover:bg-red-50 hover:border-red-200 flex items-center justify-center transition-all duration-200">
                                        <i class="fab fa-google text-red-500"></i>
                                    </a>
                                    <a href="{{ url('/auth/facebook') }}" 
                                       class="w-full py-2 px-3 border border-gray-200 rounded-lg text-gray-700 bg-white hover:bg-blue-50 hover:border-blue-200 flex items-center justify-center transition-all duration-200">
                                        <i class="fab fa-facebook-f text-blue-600"></i>
                                    </a>
                                    <a href="{{ url('/auth/linkedin') }}" 
                                       class="w-full py-2 px-3 border border-gray-200 rounded-lg text-gray-700 bg-white hover:bg-blue-50 hover:border-blue-200 flex items-center justify-center transition-all duration-200">
                                        <i class="fab fa-linkedin-in text-blue-700"></i>
                                    </a>
                                </div>
                            </div>
                            
                            <div class="mt-4 text-center">
                                <a href="{{ route('register') }}" class="text-blue-600 hover:text-purple-600 text-sm font-medium transition-colors duration-200">
                                    Don't have an account? <span class="underline">Sign up</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Vendor Login -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                    <div class="p-8">
                        <div class="text-center">
                            <div class="mx-auto h-16 w-16 bg-orange-100 rounded-full flex items-center justify-center mb-6">
                                <i class="fas fa-store text-orange-600 text-2xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-3">Vendor Login</h3>
                            <p class="text-gray-600 mb-6">Access your vendor dashboard and manage your business</p>
                            
                            <!-- Vendor Login Form -->
                            <form action="{{ route('vendor.login.post') }}" method="POST" class="space-y-4">
                                @csrf
                                <div>
                                    <input type="email" name="email" placeholder="Vendor Email" required
                                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all duration-200 bg-gray-50 focus:bg-white">
                                </div>
                                <div>
                                    <input type="password" name="password" placeholder="Password" required
                                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition-all duration-200 bg-gray-50 focus:bg-white">
                                </div>
                                <button type="submit" 
                                        class="w-full bg-gradient-to-r from-orange-600 to-orange-700 text-white font-semibold py-3 px-4 rounded-xl hover:from-orange-700 hover:to-orange-800 focus:outline-none focus:ring-4 focus:ring-orange-200 transition-all duration-200 transform hover:scale-105">
                                    Login as Vendor
                                </button>
                            </form>
                            
                            <div class="mt-6 text-center">
                                <p class="text-sm text-gray-500">
                                    Test Account: <span class="font-medium">vendor@example.com</span><br>
                                    Password: <span class="font-medium">password</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Admin Login -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                    <div class="p-8">
                        <div class="text-center">
                            <div class="mx-auto h-16 w-16 bg-red-100 rounded-full flex items-center justify-center mb-6">
                                <i class="fas fa-user-shield text-red-600 text-2xl"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-3">Admin Login</h3>
                            <p class="text-gray-600 mb-6">Access administrative panel and system management</p>
                            
                            <!-- Admin Login Form -->
                            <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-4">
                                @csrf
                                <div>
                                    <input type="email" name="email" placeholder="Admin Email" required
                                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all duration-200 bg-gray-50 focus:bg-white">
                                </div>
                                <div>
                                    <input type="password" name="password" placeholder="Password" required
                                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all duration-200 bg-gray-50 focus:bg-white">
                                </div>
                                <button type="submit" 
                                        class="w-full bg-gradient-to-r from-red-600 to-red-700 text-white font-semibold py-3 px-4 rounded-xl hover:from-red-700 hover:to-red-800 focus:outline-none focus:ring-4 focus:ring-red-200 transition-all duration-200 transform hover:scale-105">
                                    Login as Admin
                                </button>
                            </form>
                            
                            <div class="mt-6 text-center">
                                <p class="text-sm text-gray-500">
                                    Test Account: <span class="font-medium">admin@example.com</span><br>
                                    Password: <span class="font-medium">password</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="text-center mt-12">
                <p class="text-gray-500 text-sm">
                    Laravel v12.28.1 • PHP v8.4.12 • Secure Authentication Portal
                </p>
            </div>
        </div>
    </div>

    <!-- Display Errors -->
    @if ($errors->any())
        <div class="fixed top-4 right-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg shadow-lg z-50" role="alert">
            <div class="flex">
                <div class="py-1">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div class="ml-2">
                    <p class="font-bold">Login Error!</p>
                    <ul class="text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- Success Messages -->
    @if (session('success'))
        <div class="fixed top-4 right-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg shadow-lg z-50" role="alert">
            <div class="flex">
                <div class="py-1">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="ml-2">
                    <p class="font-bold">Success!</p>
                    <p class="text-sm">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif
</body>
</html>