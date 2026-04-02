@extends('layouts.app')

@section('content')
    <div class="flex h-screen">
        @include('layouts.sidebar')

        <div class="flex-1 overflow-auto">
            <!-- top header removed to use global navigation header -->

            @include('admin.partials.top-header', ['title' => 'Disposal & Pullout', 'subtitle' => 'Manage disposed assets and pullout records'])

            <div class="p-6">
                <div class="bg-white rounded-lg p-6 shadow-sm mb-6">
                    <div class="flex gap-6">
                        <div class="flex-1 bg-gray-50 p-6 rounded-lg">
                            <p class="text-sm text-gray-500">Total Disposed Assets</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">156</p>
                        </div>
                        <div class="flex-1 bg-gray-50 p-6 rounded-lg">
                            <p class="text-sm text-gray-500">Disposed This Month</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">12</p>
                        </div>
                        <div class="flex-1 bg-gray-50 p-6 rounded-lg">
                            <p class="text-sm text-gray-500">Pending Disposal Requests</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">3</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm">
                    <div class="flex items-center justify-between p-6 border-b border-gray-100">
                        <h2 class="text-lg font-semibold text-gray-800">Disposal Records</h2>
                        <button class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">+ Record Disposal</button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 text-gray-600">
                                <tr>
                                    <th class="px-6 py-3 text-left">Disposal ID</th>
                                    <th class="px-6 py-3 text-left">Asset Name</th>
                                    <th class="px-6 py-3 text-left">Category</th>
                                    <th class="px-6 py-3 text-left">Department</th>
                                    <th class="px-6 py-3 text-left">Disposed By</th>
                                    <th class="px-6 py-3 text-left">Disposal Reason</th>
                                    <th class="px-6 py-3 text-left">Disposal Date</th>
                                    <th class="px-6 py-3 text-left">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                <tr>
                                    <td class="px-6 py-4">DSP-2024-0045</td>
                                    <td class="px-6 py-4">HP Deskjet 2130 Printer</td>
                                    <td class="px-6 py-4">Office Equipment</td>
                                    <td class="px-6 py-4">Administration</td>
                                    <td class="px-6 py-4">Sir Alex</td>
                                    <td class="px-6 py-4">Damaged beyond repair</td>
                                    <td class="px-6 py-4">Mar 20, 2026</td>
                                    <td class="px-6 py-4"><span class="px-3 py-1 bg-gray-100 rounded-full text-xs">Completed</span></td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4">DSP-2024-0046</td>
                                    <td class="px-6 py-4">Old Desktop Computer Set</td>
                                    <td class="px-6 py-4">IT Equipment</td>
                                    <td class="px-6 py-4">ITSO</td>
                                    <td class="px-6 py-4">Sir Alex</td>
                                    <td class="px-6 py-4">End of useful life</td>
                                    <td class="px-6 py-4">Mar 18, 2026</td>
                                    <td class="px-6 py-4"><span class="px-3 py-1 bg-gray-100 rounded-full text-xs">Completed</span></td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4">DSP-2024-0048</td>
                                    <td class="px-6 py-4">Canon Scanner LiDE 120</td>
                                    <td class="px-6 py-4">Office Equipment</td>
                                    <td class="px-6 py-4">Finance Office</td>
                                    <td class="px-6 py-4">Maria Santos</td>
                                    <td class="px-6 py-4">Outdated technology</td>
                                    <td class="px-6 py-4">Pending</td>
                                    <td class="px-6 py-4"><span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs">Pending</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
