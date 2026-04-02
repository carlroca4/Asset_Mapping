@extends('layouts.app')

@section('content')
    <div class="flex h-screen">
        @include('layouts.sidebar')

        <div class="flex-1 overflow-auto">
            @include('admin.partials.top-header', ['title' => 'Assets', 'subtitle' => 'Manage assets and inventory'])

            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Assets</h2>
                        <p class="text-sm text-gray-500">Manage assets and inventory</p>
                    </div>
                    <div>
                        <button class="bg-yellow-500 text-white px-5 py-3 rounded-lg inline-flex items-center gap-3">
                            <span class="text-lg">+</span>
                            Add New Asset
                        </button>
                    </div>
                </div>

                <div class="mb-6">
                    <input type="text" placeholder="Search assets by name, ID, or category..." class="w-full px-4 py-3 border border-gray-200 rounded-lg text-sm">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white p-6 rounded-lg border border-gray-200">
                        <p class="text-sm text-gray-500">Total Assets</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">12</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg border border-gray-200">
                        <p class="text-sm text-gray-500">Active Assets</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">6</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg border border-gray-200">
                        <p class="text-sm text-gray-500">Assets for Repair</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">2</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg border border-gray-200">
                        <p class="text-sm text-gray-500">Disposed Assets</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">2</p>
                    </div>
                </div>

                <div class="bg-white rounded-lg border border-gray-200 p-4 mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center">
                        <div>
                            <label class="text-sm text-gray-600">Category</label>
                            <select class="w-full px-4 py-3 border border-gray-200 rounded-lg">
                                <option>All</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-sm text-gray-600">Lifecycle Stage</label>
                            <select class="w-full px-4 py-3 border border-gray-200 rounded-lg">
                                <option>All</option>
                            </select>
                        </div>
                        <div class="flex items-center justify-end">
                            <div class="w-full md:w-auto">
                                <label class="text-sm text-gray-600">Department</label>
                                <select class="w-full px-4 py-3 border border-gray-200 rounded-lg">
                                    <option>All</option>
                                </select>
                            </div>
                            <a href="#" class="text-yellow-500 ml-4 self-end">Reset Filters</a>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
                    <div class="p-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">Asset List</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-50 text-gray-600">
                                <tr>
                                    <th class="px-6 py-4 text-left">ASSET ID</th>
                                    <th class="px-6 py-4 text-left">ASSET NAME</th>
                                    <th class="px-6 py-4 text-left">CATEGORY</th>
                                    <th class="px-6 py-4 text-left">DEPARTMENT ASSIGNED</th>
                                    <th class="px-6 py-4 text-left">ACCOUNTABLE UNIT HEAD</th>
                                    <th class="px-6 py-4 text-left">DATE ACQUIRED</th>
                                    <th class="px-6 py-4 text-left">LIFECYCLE STAGE</th>
                                    <th class="px-6 py-4 text-left">ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y">
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4">AST-2024-0156</td>
                                    <td class="px-6 py-4"><a href="{{ route('admin.pages.assets.show', ['id' => 'AST-2024-0156']) }}" class="text-blue-600">Dell Latitude 5420 Laptop</a></td>
                                    <td class="px-6 py-4">IT Equipment</td>
                                    <td class="px-6 py-4">College of Engineering</td>
                                    <td class="px-6 py-4">Dr. Maria Santos</td>
                                    <td class="px-6 py-4">Jan 15, 2024</td>
                                    <td class="px-6 py-4"><span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs">Active</span></td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('admin.pages.assets.show', ['id' => 'AST-2024-0156']) }}" class="text-blue-600 mr-3">View</a>
                                        <a href="#" class="text-gray-600 mr-3">Edit</a>
                                        <a href="#" class="text-gray-600">QR</a>
                                    </td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4">AST-2024-0298</td>
                                    <td class="px-6 py-4"><a href="{{ route('admin.pages.assets.show', ['id' => 'AST-2024-0298']) }}" class="text-blue-600">Epson EB-X05 Projector</a></td>
                                    <td class="px-6 py-4">Presentation Equipment</td>
                                    <td class="px-6 py-4">ITSO</td>
                                    <td class="px-6 py-4">Engr. Jose Reyes</td>
                                    <td class="px-6 py-4">Feb 10, 2024</td>
                                    <td class="px-6 py-4"><span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs">For Repair</span></td>
                                    <td class="px-6 py-4">
                                        <a href="{{ route('admin.pages.assets.show', ['id' => 'AST-2024-0298']) }}" class="text-blue-600 mr-3">View</a>
                                        <a href="#" class="text-gray-600 mr-3">Edit</a>
                                        <a href="#" class="text-gray-600">QR</a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
