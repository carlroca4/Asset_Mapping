@extends('layouts.app')

@section('content')
    <div class="flex h-screen">
        @include('layouts.sidebar')

        <div class="flex-1 overflow-auto">
            <!-- top header removed to use global navigation header -->

            @include('admin.partials.top-header', ['title' => 'Logs & Audit Trail', 'subtitle' => 'Logs & Audit Trail'])

            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white rounded-lg shadow p-6 flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Total Log Entries</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">1,287</p>
                        </div>
                        <div class="bg-yellow-50 p-3 rounded-md">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" class="text-yellow-400"><path d="M12 2l3 3h4v4l3 3v6h-6l-3 3-3-3H2v-6l3-3V5h4l3-3z" fill="currentColor"/></svg>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6 flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Actions Today</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">47</p>
                        </div>
                        <div class="bg-yellow-50 p-3 rounded-md">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" class="text-yellow-400"><path d="M12 2l3 3h4v4l3 3v6h-6l-3 3-3-3H2v-6l3-3V5h4l3-3z" fill="currentColor"/></svg>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6 flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Most Active User</p>
                            <p class="text-lg font-semibold text-gray-800 mt-2">Sir Alex</p>
                            <p class="text-sm text-gray-500">234 actions</p>
                        </div>
                        <div class="bg-yellow-50 p-3 rounded-md">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" class="text-yellow-400"><path d="M12 2l3 3h4v4l3 3v6h-6l-3 3-3-3H2v-6l3-3V5h4l3-3z" fill="currentColor"/></svg>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <h2 class="text-lg font-semibold text-gray-800">Logs & Audit Trail</h2>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-50 text-gray-600">
                                <tr class="text-left">
                                    <th class="px-6 py-4">Log ID</th>
                                    <th class="px-6 py-4">Timestamp</th>
                                    <th class="px-6 py-4">User</th>
                                    <th class="px-6 py-4">Role</th>
                                    <th class="px-6 py-4">Action Performed</th>
                                    <th class="px-6 py-4">Asset Affected</th>
                                    <th class="px-6 py-4">Details</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y text-gray-700">
                                <tr>
                                    <td class="px-6 py-4">LOG-2024-1287</td>
                                    <td class="px-6 py-4">Mar 30, 2026 - 09:45 AM</td>
                                    <td class="px-6 py-4">Sir Alex</td>
                                    <td class="px-6 py-4">Admin</td>
                                    <td class="px-6 py-4"><span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs">Asset Registered</span></td>
                                    <td class="px-6 py-4">Dell Laptop SN#0012</td>
                                    <td class="px-6 py-4">New asset added to inventory</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4">LOG-2024-1286</td>
                                    <td class="px-6 py-4">Mar 30, 2026 - 09:12 AM</td>
                                    <td class="px-6 py-4">Maria Santos</td>
                                    <td class="px-6 py-4">Unit Head</td>
                                    <td class="px-6 py-4"><span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-xs">Request Submitted</span></td>
                                    <td class="px-6 py-4">Projector EPSON-X05</td>
                                    <td class="px-6 py-4">Repair request submitted</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4">LOG-2024-1285</td>
                                    <td class="px-6 py-4">Mar 30, 2026 - 08:34 AM</td>
                                    <td class="px-6 py-4">Sir Alex</td>
                                    <td class="px-6 py-4">Admin</td>
                                    <td class="px-6 py-4"><span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs">Request Approved</span></td>
                                    <td class="px-6 py-4">Projector EPSON-X05</td>
                                    <td class="px-6 py-4">Repair request approved by admin</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4">LOG-2024-1284</td>
                                    <td class="px-6 py-4">Mar 29, 2026 - 04:22 PM</td>
                                    <td class="px-6 py-4">John Reyes</td>
                                    <td class="px-6 py-4">ITSO</td>
                                    <td class="px-6 py-4"><span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs">Asset Updated</span></td>
                                    <td class="px-6 py-4">HP LaserJet M404n</td>
                                    <td class="px-6 py-4">Location changed to Building B</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4">LOG-2024-1283</td>
                                    <td class="px-6 py-4">Mar 29, 2026 - 02:15 PM</td>
                                    <td class="px-6 py-4">Sir Alex</td>
                                    <td class="px-6 py-4">Admin</td>
                                    <td class="px-6 py-4"><span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs">Asset Disposed</span></td>
                                    <td class="px-6 py-4">Office Chair Batch 3</td>
                                    <td class="px-6 py-4">5 units disposed due to damage</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4">LOG-2024-1282</td>
                                    <td class="px-6 py-4">Mar 29, 2026 - 11:08 AM</td>
                                    <td class="px-6 py-4">Sir Alex</td>
                                    <td class="px-6 py-4">Admin</td>
                                    <td class="px-6 py-4"><span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-xs">QR Generated</span></td>
                                    <td class="px-6 py-4">BenQ Interactive Display</td>
                                    <td class="px-6 py-4">QR code and barcode generated</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4">LOG-2024-1281</td>
                                    <td class="px-6 py-4">Mar 29, 2026 - 09:56 AM</td>
                                    <td class="px-6 py-4">Maria Santos</td>
                                    <td class="px-6 py-4">Unit Head</td>
                                    <td class="px-6 py-4"><span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs">User Login</span></td>
                                    <td class="px-6 py-4">-</td>
                                    <td class="px-6 py-4">User logged into system</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4">LOG-2024-1280</td>
                                    <td class="px-6 py-4">Mar 29, 2026 - 09:03 AM</td>
                                    <td class="px-6 py-4">Sir Alex</td>
                                    <td class="px-6 py-4">Admin</td>
                                    <td class="px-6 py-4"><span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs">Asset Registered</span></td>
                                    <td class="px-6 py-4">Lenovo ThinkPad X1</td>
                                    <td class="px-6 py-4">New laptop registered in system</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="p-6">
                        <div class="flex justify-end">
                            <button class="bg-blue-800 text-white px-6 py-3 rounded-lg inline-flex items-center gap-3">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" class="text-white"><path d="M12 3v12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M8 11l4 4 4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                Export Logs (PDF / Excel)
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
