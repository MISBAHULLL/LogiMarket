@extends('layouts.dashboard')

@section('title', 'Vendor Dashboard - LogisticApp')
@section('page-title', 'Vendor Dashboard')

@section('sidebar')
<div class="px-4 space-y-2">
    <a href="{{ route('vendor.dashboard') }}" class="flex items-center px-4 py-3 text-orange-600 bg-orange-50 rounded-lg">
        <i class="fas fa-tachometer-alt mr-3"></i>
        <span>Dashboard</span>
    </a>
    <a href="#" class="flex items-center px-4 py-3 text-gray-600 hover:text-orange-600 hover:bg-orange-50 rounded-lg transition-colors">
        <i class="fas fa-truck mr-3"></i>
        <span>Fleet Management</span>
    </a>
    <a href="#" class="flex items-center px-4 py-3 text-gray-600 hover:text-orange-600 hover:bg-orange-50 rounded-lg transition-colors">
        <i class="fas fa-clipboard-list mr-3"></i>
        <span>Orders</span>
    </a>
    <a href="#" class="flex items-center px-4 py-3 text-gray-600 hover:text-orange-600 hover:bg-orange-50 rounded-lg transition-colors">
        <i class="fas fa-users mr-3"></i>
        <span>Drivers</span>
    </a>
    <a href="#" class="flex items-center px-4 py-3 text-gray-600 hover:text-orange-600 hover:bg-orange-50 rounded-lg transition-colors">
        <i class="fas fa-chart-line mr-3"></i>
        <span>Analytics</span>
    </a>
    <a href="#" class="flex items-center px-4 py-3 text-gray-600 hover:text-orange-600 hover:bg-orange-50 rounded-lg transition-colors">
        <i class="fas fa-dollar-sign mr-3"></i>
        <span>Earnings</span>
    </a>
    <a href="#" class="flex items-center px-4 py-3 text-gray-600 hover:text-orange-600 hover:bg-orange-50 rounded-lg transition-colors">
        <i class="fas fa-cog mr-3"></i>
        <span>Settings</span>
    </a>
</div>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Welcome Card -->
    <div class="bg-gradient-to-r from-orange-500 to-red-500 rounded-xl p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold mb-2">Welcome, {{ Auth::user()->name }}!</h1>
                <p class="text-orange-100">Manage your logistics operations efficiently</p>
            </div>
            <div class="hidden md:block">
                <i class="fas fa-truck text-6xl text-orange-200"></i>
            </div>
        </div>
    </div>

    <!-- Key Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Active Orders</p>
                    <p class="text-2xl font-bold text-gray-900">47</p>
                </div>
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-clipboard-list text-orange-600"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-green-600 font-medium">+8.2%</span>
                <span class="text-gray-500 ml-2">from yesterday</span>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Available Drivers</p>
                    <p class="text-2xl font-bold text-gray-900">23</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-blue-600"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-blue-600 font-medium">18 online</span>
                <span class="text-gray-500 ml-2">right now</span>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Today's Revenue</p>
                    <p class="text-2xl font-bold text-gray-900">$3,240</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-dollar-sign text-green-600"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-green-600 font-medium">+15.3%</span>
                <span class="text-gray-500 ml-2">from yesterday</span>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Fleet Utilization</p>
                    <p class="text-2xl font-bold text-gray-900">87%</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-truck text-purple-600"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-green-600 font-medium">+3%</span>
                <span class="text-gray-500 ml-2">efficiency</span>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Live Map -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Quick Actions -->
        <div class="lg:col-span-1 space-y-4">
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <button class="w-full flex items-center justify-between p-3 bg-orange-50 text-orange-700 rounded-lg hover:bg-orange-100 transition-colors">
                        <div class="flex items-center">
                            <i class="fas fa-plus mr-3"></i>
                            <span>Add New Driver</span>
                        </div>
                        <i class="fas fa-chevron-right"></i>
                    </button>
                    <button class="w-full flex items-center justify-between p-3 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition-colors">
                        <div class="flex items-center">
                            <i class="fas fa-truck mr-3"></i>
                            <span>Add Vehicle</span>
                        </div>
                        <i class="fas fa-chevron-right"></i>
                    </button>
                    <button class="w-full flex items-center justify-between p-3 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition-colors">
                        <div class="flex items-center">
                            <i class="fas fa-route mr-3"></i>
                            <span>Optimize Routes</span>
                        </div>
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Live Fleet Map -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Live Fleet Tracking</h3>
                    <div class="flex items-center space-x-2">
                        <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                        <span class="text-sm text-gray-600">Live</span>
                    </div>
                </div>
                <div class="bg-gray-100 rounded-lg h-64 flex items-center justify-center">
                    <div class="text-center">
                        <i class="fas fa-map-marked-alt text-4xl text-gray-400 mb-2"></i>
                        <p class="text-gray-600">Interactive Map View</p>
                        <p class="text-sm text-gray-500">Real-time vehicle tracking</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders & Driver Status -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Orders -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Recent Orders</h3>
                    <a href="#" class="text-orange-600 hover:text-orange-700 text-sm font-medium">View All</a>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-box text-orange-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">#ORD-2024-001</p>
                                <p class="text-sm text-gray-600">Jakarta → Bandung</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                Assigned
                            </span>
                            <p class="text-sm text-gray-600 mt-1">$45.00</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-truck text-blue-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">#ORD-2024-002</p>
                                <p class="text-sm text-gray-600">Surabaya → Malang</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                In Transit
                            </span>
                            <p class="text-sm text-gray-600 mt-1">$32.50</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-check-circle text-green-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">#ORD-2024-003</p>
                                <p class="text-sm text-gray-600">Medan → Pekanbaru</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Delivered
                            </span>
                            <p class="text-sm text-gray-600 mt-1">$67.80</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Driver Status -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Driver Status</h3>
                    <a href="#" class="text-orange-600 hover:text-orange-700 text-sm font-medium">Manage</a>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-user text-green-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">Ahmad Rizki</p>
                                <p class="text-sm text-gray-600">Vehicle: B 1234 XYZ</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Available
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-user text-yellow-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">Budi Santoso</p>
                                <p class="text-sm text-gray-600">Vehicle: B 5678 ABC</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                On Delivery
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-user text-red-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">Candra Wijaya</p>
                                <p class="text-sm text-gray-600">Vehicle: B 9012 DEF</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                Offline
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection