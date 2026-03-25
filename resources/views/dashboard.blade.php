<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Asset Lifecycle Management System</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            body { font-family: "Inter", sans-serif; background: #f5f7fa; }
        </style>
    @endif
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Left Sidebar -->
        <div class="w-64 bg-blue-900 text-white overflow-y-auto">
            <div class="p-6">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-12 h-12 bg-yellow-400 rounded-lg flex items-center justify-center font-bold text-blue-900">📦</div>
                    <div>
                        <p class="font-bold text-lg">Asset</p>
                        <p class="font-bold text-lg">Lifecycle</p>
                        <p class="text-xs text-blue-200">Management System</p>
                    </div>
                </div>

                <!-- Navigation Menu -->
                <nav class="space-y-2">
                    <a href="#" class="flex items-center gap-3 px-4 py-3 bg-yellow-400 text-blue-900 rounded-lg font-medium">
                        <span>📊</span> Dashboard
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-3 text-blue-100 hover:bg-blue-800 rounded-lg">
                        <span>📦</span> Assets
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-3 text-blue-100 hover:bg-blue-800 rounded-lg">
                        <span>📋</span> Requests
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-3 text-blue-100 hover:bg-blue-800 rounded-lg">
                        <span>🗑️</span> Disposal & Pullout
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-3 text-blue-100 hover:bg-blue-800 rounded-lg">
                        <span>👤</span> Accountability
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-3 text-blue-100 hover:bg-blue-800 rounded-lg">
                        <span>📝</span> Logs & Audit Trail
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-3 text-blue-100 hover:bg-blue-800 rounded-lg">
                        <span>📱</span> QR Management
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-3 text-blue-100 hover:bg-blue-800 rounded-lg">
                        <span>⚙️</span> Settings
                    </a>
                </nav>
            </div>
            <div class="p-6 text-blue-200 text-xs border-t border-blue-800 mt-auto">
                © 2026 University Asset Management
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-auto">
            <!-- Top Header -->
            <div class="bg-white border-b border-gray-200 px-8 py-4 sticky top-0 z-10">
                <div class="flex items-center justify-between">
                    <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
                    <div class="flex items-center gap-6">
                        <!-- Search Bar -->
                        <input type="text" placeholder="Search assets..." class="px-4 py-2 border border-gray-300 rounded-lg w-64 text-sm">
                        
                        <!-- User Profile & Logout -->
                        <div class="flex items-center gap-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-blue-900 text-white rounded-full flex items-center justify-center font-bold">👤</div>
                                <div>
                                    <p class="font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-gray-500">Asset Officer</p>
                                </div>
                            </div>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-medium transition-colors">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="p-8">
                <!-- Dashboard Stats Cards -->
                <div class="grid grid-cols-5 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-lg border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm">Total Assets</p>
                                <p class="text-3xl font-bold text-gray-800 mt-2">2,198</p>
                            </div>
                            <div class="text-4xl">📦</div>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-lg border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm">Assets Acquired<br>This Month</p>
                                <p class="text-3xl font-bold text-gray-800 mt-2">124</p>
                            </div>
                            <div class="text-4xl">📈</div>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-lg border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm">Pending Requests</p>
                                <p class="text-3xl font-bold text-gray-800 mt-2">18</p>
                            </div>
                            <div class="text-4xl">📋</div>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-lg border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm">Assets for Repair</p>
                                <p class="text-3xl font-bold text-gray-800 mt-2">43</p>
                            </div>
                            <div class="text-4xl">🔧</div>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-lg border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-600 text-sm">Disposed Assets</p>
                                <p class="text-3xl font-bold text-gray-800 mt-2">156</p>
                            </div>
                            <div class="text-4xl">🗑️</div>
                        </div>
                    </div>
                </div>

                <!-- Asset Lifecycle Tracker -->
                <div class="bg-white p-8 rounded-lg border border-gray-200 mb-8">
                    <h2 class="text-xl font-bold text-gray-800 mb-2">Asset Lifecycle Tracker</h2>
                    <p class="text-gray-600 text-sm mb-6">Real-time overview of all assets across lifecycle stages</p>
                    
                    <div class="flex items-center gap-4 justify-between">
                        <div class="border-4 border-green-500 rounded-lg p-6 flex-1 text-center">
                            <div class="text-5xl font-bold text-green-500 mb-2">🛒</div>
                            <p class="text-3xl font-bold text-green-500">124</p>
                            <p class="text-gray-600 text-sm mt-2">Acquired</p>
                        </div>
                        <div class="text-2xl text-gray-400">›</div>
                        
                        <div class="border-4 border-blue-500 rounded-lg p-6 flex-1 text-center">
                            <div class="text-5xl font-bold text-blue-500 mb-2">✓</div>
                            <p class="text-3xl font-bold text-blue-500">1847</p>
                            <p class="text-gray-600 text-sm mt-2">Active</p>
                        </div>
                        <div class="text-2xl text-gray-400">›</div>
                        
                        <div class="border-4 border-yellow-500 rounded-lg p-6 flex-1 text-center">
                            <div class="text-5xl font-bold text-yellow-500 mb-2">🔧</div>
                            <p class="text-3xl font-bold text-yellow-500">43</p>
                            <p class="text-gray-600 text-sm mt-2">For Repair</p>
                        </div>
                        <div class="text-2xl text-gray-400">›</div>
                        
                        <div class="border-4 border-gray-400 rounded-lg p-6 flex-1 text-center">
                            <div class="text-5xl font-bold text-gray-400 mb-2">📉</div>
                            <p class="text-3xl font-bold text-gray-400">28</p>
                            <p class="text-gray-600 text-sm mt-2">Pulled Out</p>
                        </div>
                        <div class="text-2xl text-gray-400">›</div>
                        
                        <div class="border-4 border-red-500 rounded-lg p-6 flex-1 text-center">
                            <div class="text-5xl font-bold text-red-500 mb-2">✕</div>
                            <p class="text-3xl font-bold text-red-500">156</p>
                            <p class="text-gray-600 text-sm mt-2">Disposed</p>
                        </div>
                    </div>
                </div>

                <!-- Bottom Section: Chart and Activity -->
                <div class="grid grid-cols-2 gap-8 mb-8">
                    <!-- Asset Distribution Over Time -->
                    <div class="bg-white p-8 rounded-lg border border-gray-200">
                        <h2 class="text-lg font-bold text-gray-800 mb-6">Asset Distribution Over Time</h2>
                        <div class="h-64 bg-gray-50 rounded flex items-end justify-around px-4 py-4">
                            <div class="w-12 h-32 bg-red-400 rounded-t"></div>
                            <div class="w-12 h-24 bg-red-400 rounded-t"></div>
                            <div class="w-12 h-28 bg-red-400 rounded-t"></div>
                            <div class="w-12 h-40 bg-red-400 rounded-t"></div>
                            <div class="w-12 h-48 bg-red-400 rounded-t"></div>
                            <div class="w-12 h-20 bg-red-400 rounded-t"></div>
                        </div>
                        <div class="flex justify-around mt-4 text-xs text-gray-600">
                            <span>Jan</span>
                            <span>Feb</span>
                            <span>Mar</span>
                            <span>Apr</span>
                            <span>May</span>
                            <span>Jun</span>
                        </div>
                        <div class="flex gap-4 mt-4 justify-center">
                            <span class="flex items-center gap-2 text-sm"><span class="w-3 h-3 bg-green-500 rounded-full"></span>Acquired</span>
                            <span class="flex items-center gap-2 text-sm"><span class="w-3 h-3 bg-blue-500 rounded-full"></span>Active</span>
                            <span class="flex items-center gap-2 text-sm"><span class="w-3 h-3 bg-yellow-500 rounded-full"></span>Repair</span>
                            <span class="flex items-center gap-2 text-sm"><span class="w-3 h-3 bg-red-500 rounded-full"></span>Disposed</span>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="bg-white p-8 rounded-lg border border-gray-200">
                        <h2 class="text-lg font-bold text-gray-800 mb-6">Recent Activity</h2>
                        <div class="space-y-4">
                            <div class="pb-4 border-b border-gray-200">
                                <p class="text-gray-600 text-sm mb-1">Unit Head - Library Services</p>
                                <p class="font-semibold text-gray-800">Disposal Request: Desktop Computer (Old)</p>
                                <p class="text-xs text-gray-500 mt-1">⏰ 2 hours ago</p>
                            </div>
                            <div class="pb-4 border-b border-gray-200">
                                <p class="font-semibold text-gray-800">Mark Garcia</p>
                                <p class="text-gray-600 text-sm">ITSO Technician</p>
                                <div class="inline-block mt-2 px-3 py-1 bg-red-100 text-red-600 rounded text-xs font-medium">Rejected</div>
                                <p class="text-gray-800 font-semibold mt-2">Pullout Request: Office Chair Ergonomic</p>
                                <p class="text-xs text-gray-500 mt-1">⏰ 3 hours ago</p>
                            </div>
                            <div class="pb-4">
                                <p class="font-semibold text-gray-800">Dr. Carmen Lopez</p>
                                <p class="text-gray-600 text-sm">Unit Head - Research Office</p>
                                <div class="inline-block mt-2 px-3 py-1 bg-yellow-100 text-yellow-600 rounded text-xs font-medium">Pending</div>
                                <p class="text-gray-800 font-semibold mt-2">Asset Request: Tablet iPad Air</p>
                                <p class="text-xs text-gray-500 mt-1">⏰ 5 hours ago</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Asset Overview Table -->
                <div class="bg-white rounded-lg border border-gray-200">
                    <div class="p-8 border-b border-gray-200">
                        <h2 class="text-lg font-bold text-gray-800">Asset Overview</h2>
                        <p class="text-gray-600 text-sm mt-1">Complete list of institutional assets with lifecycle status</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-200 bg-gray-50">
                                    <th class="px-8 py-4 text-left text-sm font-semibold text-gray-700">ASSET ID</th>
                                    <th class="px-8 py-4 text-left text-sm font-semibold text-gray-700">ASSET NAME</th>
                                    <th class="px-8 py-4 text-left text-sm font-semibold text-gray-700">CATEGORY</th>
                                    <th class="px-8 py-4 text-left text-sm font-semibold text-gray-700">ASSIGNED TO</th>
                                    <th class="px-8 py-4 text-left text-sm font-semibold text-gray-700">LOCATION</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="px-8 py-4 text-sm text-gray-800">📦 AST-2026-0234</td>
                                    <td class="px-8 py-4 text-sm text-gray-800">Dell Latitude 5430 Laptop</td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Computer Equipment</td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Engineering Dept.</td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Room 30</td>
                                </tr>
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="px-8 py-4 text-sm text-gray-800">📦 AST-2026-0189</td>
                                    <td class="px-8 py-4 text-sm text-gray-800">Epson EB-X06 Projector</td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Presentation Equipment</td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Library Services</td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Conference Room</td>
                                </tr>
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="px-8 py-4 text-sm text-gray-800">📦 AST-2026-0512</td>
                                    <td class="px-8 py-4 text-sm text-gray-800">HP LaserJet Pro M404n</td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Printing Equipment</td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Admin Office</td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Bldg B, 2nd Floor</td>
                                </tr>
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="px-8 py-4 text-sm text-gray-800">📦 AST-2025-1876</td>
                                    <td class="px-8 py-4 text-sm text-gray-800">Ergonomic Office Chair</td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Furniture</td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Faculty Room</td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Bldg C, 3rd Floor</td>
                                </tr>
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="px-8 py-4 text-sm text-gray-800">📦 AST-2026-0445</td>
                                    <td class="px-8 py-4 text-sm text-gray-800">iPad Air 5th Gen</td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Mobile Device</td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Research Office</td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Innovation Lab</td>
                                </tr>
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="px-8 py-4 text-sm text-gray-800">📦 AST-2024-3201</td>
                                    <td class="px-8 py-4 text-sm text-gray-800">Desktop Computer (Legacy)</td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Computer Equipment</td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Unassigned</td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Storage Room</td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-8 py-4 text-sm text-gray-800">📦 AST-2026-0298</td>
                                    <td class="px-8 py-4 text-sm text-gray-800">Canon EOS R6 Camera</td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Media Equipment</td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Communications Office</td>
                                    <td class="px-8 py-4 text-sm text-gray-600">Media Center</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
