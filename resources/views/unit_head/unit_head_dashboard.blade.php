@extends('layouts.app')

@section('content')
    <div class="flex h-screen">
        @include('layouts.sidebar_user')

        <div class="flex-1 overflow-auto">
            @include('admin.partials.top-header', ['title' => ''])

            <div class="p-6 space-y-8">
                <!-- Banner / Welcome -->
                <div class="bg-gradient-to-r from-yellow-50 to-white rounded-xl p-6 shadow-sm">
                    <div class="flex items-start justify-between">
                        <div class="max-w-3xl">
                            <h1 class="text-4xl font-extrabold text-gray-900">Welcome Back</h1>
                            <p class="text-gray-600 mt-2">Here's an overview of your asset management</p>

                            <div class="mt-6 grid grid-cols-1 sm:grid-cols-4 gap-4">
                                <div class="bg-white rounded-lg shadow p-4">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-sm text-gray-500">Total Assets</p>
                                            <p class="text-3xl font-bold text-gray-900 mt-2">6</p>
                                            <p class="text-xs text-gray-400 mt-1">+2 this month</p>
                                        </div>
                                        <div class="h-12 w-12 bg-yellow-50 rounded-md flex items-center justify-center text-yellow-600">
                                            📦
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-white rounded-lg shadow p-4">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-sm text-gray-500">Active</p>
                                            <p class="text-3xl font-bold text-gray-900 mt-2">5</p>
                                            <p class="text-xs text-gray-400 mt-1">All operational</p>
                                        </div>
                                        <div class="h-12 w-12 bg-green-50 rounded-md flex items-center justify-center text-green-600">↗️</div>
                                    </div>
                                </div>

                                <div class="bg-white rounded-lg shadow p-4">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-sm text-gray-500">For Repair</p>
                                            <p class="text-3xl font-bold text-gray-900 mt-2">1</p>
                                            <p class="text-xs text-gray-400 mt-1">Needs attention</p>
                                        </div>
                                        <div class="h-12 w-12 bg-orange-50 rounded-md flex items-center justify-center text-orange-500">🔧</div>
                                    </div>
                                </div>

                                <div class="bg-white rounded-lg shadow p-4">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <p class="text-sm text-gray-500">Pending Requests</p>
                                            <p class="text-3xl font-bold text-gray-900 mt-2">1</p>
                                            <p class="text-xs text-gray-400 mt-1">Awaiting approval</p>
                                        </div>
                                        <div class="h-12 w-12 bg-purple-50 rounded-md flex items-center justify-center text-purple-600">⏳</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="ml-6 flex-shrink-0">
                            <a href="#" data-modal-open="request-modal" class="inline-flex items-center px-6 py-3 bg-orange-500 text-white rounded-lg shadow hover:bg-orange-600">+ Create Request</a>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Quick Actions</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                        <a href="{{ Route::has('user.assets') ? route('user.assets') : '#' }}" class="flex items-center justify-between px-4 py-4 bg-yellow-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 bg-yellow-100 rounded-md flex items-center justify-center">📦</div>
                                <div>
                                    <p class="font-medium">View Assets</p>
                                </div>
                            </div>
                            <div class="text-yellow-600">→</div>
                        </a>

                        <a href="#" class="flex items-center justify-between px-4 py-4 bg-green-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 bg-green-100 rounded-md flex items-center justify-center">🔍</div>
                                <div>
                                    <p class="font-medium">Scan QR Code</p>
                                </div>
                            </div>
                            <div class="text-green-600">→</div>
                        </a>

                        <a href="#" data-modal-open="request-modal" class="flex items-center justify-between px-4 py-4 bg-orange-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 bg-orange-100 rounded-md flex items-center justify-center">📝</div>
                                <div>
                                    <p class="font-medium">New Request</p>
                                </div>
                            </div>
                            <div class="text-orange-600">→</div>
                        </a>

                        <a href="#" class="flex items-center justify-between px-4 py-4 bg-purple-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="h-10 w-10 bg-purple-100 rounded-md flex items-center justify-center">⏱️</div>
                                <div>
                                    <p class="font-medium">Track Requests</p>
                                </div>
                            </div>
                            <div class="text-purple-600">→</div>
                        </a>
                    </div>
                </div>

                <!-- Latest Request Update -->
                <div class="bg-white rounded-xl shadow p-6 flex items-center justify-between">
                    <div class="flex-1 pr-6">
                        <div class="flex items-start gap-4">
                            <div class="h-12 w-12 bg-gray-100 rounded-md flex items-center justify-center">📄</div>
                            <div>
                                <p class="text-sm text-gray-500">Latest Request Update</p>
                                <h3 class="text-xl font-semibold text-gray-900">Wireless Mouse Logitech <span class="ml-2 inline-block bg-blue-50 text-blue-600 text-xs px-2 py-0.5 rounded">Transfer</span></h3>
                                <p class="text-gray-600 mt-2">Request to transfer to new room (Room 305)</p>

                                <div class="mt-3 text-xs text-gray-400 flex gap-4">
                                    <span>Submitted: 3/25/2024</span>
                                    <span>REQ-002</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex-shrink-0">
                        <div class="bg-gradient-to-r from-purple-500 to-indigo-500 text-white rounded-xl px-8 py-6 shadow-lg w-56 text-center">
                            <div class="text-xs">Current Status</div>
                            <div class="text-2xl font-bold mt-2">Pending</div>
                        </div>
                    </div>
                </div>

                <!-- Your Assets -->
                <div class="bg-white rounded-xl shadow p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-semibold">Your Assets</h3>
                            <p class="text-sm text-gray-500">Quick request access for all your assets</p>
                        </div>
                        <a href="#" class="text-blue-600">View All →</a>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <!-- asset card 1 -->
                        <div class="bg-gray-50 rounded-lg p-4 flex items-center gap-4">
                            <div class="h-14 w-14 bg-white rounded-md shadow flex items-center justify-center">📷</div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-semibold">Dell Laptop Latitude 5420</p>
                                        <p class="text-xs text-gray-400">QR-AST-001</p>
                                    </div>
                                </div>
                                <div class="mt-3 flex gap-3">
                                    <a href="#" class="px-4 py-2 bg-gray-200 rounded-lg">View Details</a>
                                    <a href="#" data-modal-open="request-modal" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Create Request</a>
                                </div>
                            </div>
                        </div>

                        <!-- asset card 2 -->
                        <div class="bg-gray-50 rounded-lg p-4 flex items-center gap-4">
                            <div class="h-14 w-14 bg-white rounded-md shadow flex items-center justify-center">🖥️</div>
                            <div class="flex-1">
                                <p class="font-semibold">HP Monitor 24"</p>
                                <p class="text-xs text-gray-400">QR-AST-002</p>
                                <div class="mt-3 flex gap-3">
                                    <a href="#" class="px-4 py-2 bg-gray-200 rounded-lg">View Details</a>
                                    <a href="#" data-modal-open="request-modal" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Create Request</a>
                                </div>
                            </div>
                        </div>

                        <!-- asset card 3 -->
                        <div class="bg-gray-50 rounded-lg p-4 flex items-center gap-4">
                            <div class="h-14 w-14 bg-white rounded-md shadow flex items-center justify-center">💺</div>
                            <div class="flex-1">
                                <p class="font-semibold">Office Chair Ergonomic</p>
                                <p class="text-xs text-gray-400">QR-AST-003</p>
                                <div class="mt-3 flex gap-3">
                                    <a href="#" class="px-4 py-2 bg-gray-200 rounded-lg">View Details</a>
                                    <a href="#" data-modal-open="request-modal" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Create Request</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activities + Accountability -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white rounded-xl shadow p-6">
                        <h3 class="text-lg font-semibold mb-4">Recent Activities</h3>
                        <ul class="space-y-6">
                            <li class="flex items-start gap-4">
                                <div class="h-10 w-10 bg-gray-100 rounded-md flex items-center justify-center">🔍</div>
                                <div>
                                    <p class="font-medium">Scanned Dell Laptop Latitude 5420 for verification</p>
                                    <p class="text-xs text-gray-400 mt-1">2024-04-02 09:30</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-4">
                                <div class="h-10 w-10 bg-gray-100 rounded-md flex items-center justify-center">⚠️</div>
                                <div>
                                    <p class="font-medium">Submitted repair request for Office Chair</p>
                                    <p class="text-xs text-gray-400 mt-1">2024-03-15 14:20</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-4">
                                <div class="h-10 w-10 bg-gray-100 rounded-md flex items-center justify-center">⏱️</div>
                                <div>
                                    <p class="font-medium">Request REQ-001 status updated to In Progress</p>
                                    <p class="text-xs text-gray-400 mt-1">2024-03-16 10:15</p>
                                </div>
                            </li>
                        </ul>
                        <div class="mt-4">
                            <a href="#" class="text-blue-600">View all activities →</a>
                        </div>
                    </div>

                    <div class="bg-gradient-to-b from-blue-600 to-indigo-600 text-white rounded-xl p-6 shadow-lg">
                        <h3 class="text-lg font-semibold mb-4">Accountability Summary</h3>
                        <div class="bg-white/10 rounded-lg p-4 mb-4">
                            <p class="text-sm">Assets Under Your Care</p>
                            <div class="text-3xl font-bold mt-2">6</div>
                        </div>

                        <div class="bg-white/10 rounded-lg p-4 mb-4">
                            <p class="font-semibold mb-3">Status Breakdown</p>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between"><span class="flex items-center gap-2"><span class="h-2 w-2 bg-green-400 rounded-full"></span> Active Assets</span><span>5</span></div>
                                <div class="flex justify-between"><span class="flex items-center gap-2"><span class="h-2 w-2 bg-orange-400 rounded-full"></span> Needs Attention</span><span>1</span></div>
                                <div class="flex justify-between"><span class="flex items-center gap-2"><span class="h-2 w-2 bg-red-400 rounded-full"></span> Pending Disposal</span><span>0</span></div>
                            </div>
                        </div>

                        <div class="bg-white/10 rounded-lg p-4">
                            <p class="font-medium">Accountability Notice</p>
                            <p class="text-sm mt-2 text-white/80">You are responsible for all assets assigned to you. Report any issues immediately.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
