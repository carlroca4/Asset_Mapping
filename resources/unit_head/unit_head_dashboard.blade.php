@extends('layouts.app')

@section('content')
    <div class="flex h-screen">
        @include('layouts.sidebar_user')

        <div class="flex-1 overflow-auto">
            @include('admin.partials.top-header', ['title' => 'Unit Head Dashboard'])

            <div class="p-6">
                <div class="mb-8">
                    <p class="text-gray-600 mt-2">Welcome back, {{ Auth::user()->name }}</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-gray-600 text-sm font-semibold">Total Assets</h3>
                        <p class="text-3xl font-bold text-blue-600 mt-2">0</p>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-gray-600 text-sm font-semibold">Pending Requests</h3>
                        <p class="text-3xl font-bold text-yellow-600 mt-2">0</p>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-gray-600 text-sm font-semibold">Completed</h3>
                        <p class="text-3xl font-bold text-green-600 mt-2">0</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h2>
                        <div class="space-y-2">
                            <a href="{{ Route::has('user.assets') ? route('user.assets') : '#' }}" class="block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">View Assets</a>
                            <a href="#" class="block px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">New Request</a>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Recent Activity</h2>
                        <p class="text-gray-600">No recent activity</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection