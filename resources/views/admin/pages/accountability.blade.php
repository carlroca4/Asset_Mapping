@extends('layouts.app')

@section('content')
    <div class="flex h-screen">
        @include('layouts.sidebar')

        <div class="flex-1 overflow-auto">
            <!-- top header removed to use global navigation header -->

            <div class="p-6 space-y-6">
                @include('admin.partials.top-header', ['title' => 'Accountability', 'subtitle' => 'Accountability'])
                <!-- Top summary cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white rounded-lg shadow p-6 flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Total Assigned Assets</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">2,164</p>
                        </div>
                        <div class="bg-yellow-50 p-3 rounded-md">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" class="text-yellow-400"><path d="M12 2l3 3h4v4l3 3v6h-6l-3 3-3-3H2v-6l3-3V5h4l3-3z" fill="currentColor"/></svg>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6 flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Departments with Assets</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">18</p>
                        </div>
                        <div class="bg-yellow-50 p-3 rounded-md">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" class="text-yellow-400"><path d="M12 2l3 3h4v4l3 3v6h-6l-3 3-3-3H2v-6l3-3V5h4l3-3z" fill="currentColor"/></svg>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6 flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Unassigned Assets</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">34</p>
                        </div>
                        <div class="bg-yellow-50 p-3 rounded-md">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" class="text-yellow-400"><path d="M12 2l3 3h4v4l3 3v6h-6l-3 3-3-3H2v-6l3-3V5h4l3-3z" fill="currentColor"/></svg>
                        </div>
                    </div>
                </div>

                <!-- Department Overview cards -->
                <div>
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Department Overview</h2>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Example card -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-semibold text-gray-800">College of Engineering</h3>
                            <p class="text-yellow-500 mt-1">Dr. Maria Santos</p>
                            <div class="flex items-center justify-between mt-6">
                                <div>
                                    <p class="text-sm text-gray-500">Total Assets</p>
                                    <p class="text-xl font-bold text-gray-800">342</p>
                                </div>
                                <div class="text-sm text-gray-500">
                                    <div class="flex items-center gap-4">
                                        <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-green-500"></span> Active: 298</div>
                                        <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-orange-400"></span> For Repair: 24</div>
                                        <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-purple-400"></span> Pulled Out: 12</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-semibold text-gray-800">ITSO</h3>
                            <p class="text-yellow-500 mt-1">John Reyes</p>
                            <div class="flex items-center justify-between mt-6">
                                <div>
                                    <p class="text-sm text-gray-500">Total Assets</p>
                                    <p class="text-xl font-bold text-gray-800">186</p>
                                </div>
                                <div class="text-sm text-gray-500">
                                    <div class="flex items-center gap-4">
                                        <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-green-500"></span> Active: 165</div>
                                        <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-orange-400"></span> For Repair: 15</div>
                                        <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-purple-400"></span> Pulled Out: 4</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-semibold text-gray-800">Finance Office</h3>
                            <p class="text-yellow-500 mt-1">Anna Cruz</p>
                            <div class="flex items-center justify-between mt-6">
                                <div>
                                    <p class="text-sm text-gray-500">Total Assets</p>
                                    <p class="text-xl font-bold text-gray-800">124</p>
                                </div>
                                <div class="text-sm text-gray-500">
                                    <div class="flex items-center gap-4">
                                        <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-green-500"></span> Active: 118</div>
                                        <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-orange-400"></span> For Repair: 3</div>
                                        <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-purple-400"></span> Pulled Out: 2</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detailed table -->
                <div>
                    <h2 class="text-lg font-semibold text-gray-800 mb-4">Detailed Asset Accountability</h2>
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <table class="min-w-full divide-y">
                            <thead class="bg-gray-50">
                                <tr class="text-left text-sm text-gray-600">
                                    <th class="px-6 py-4">Asset ID</th>
                                    <th class="px-6 py-4">Asset Name</th>
                                    <th class="px-6 py-4">Category</th>
                                    <th class="px-6 py-4">Assigned Department</th>
                                    <th class="px-6 py-4">Accountable Unit Head</th>
                                    <th class="px-6 py-4">Date Assigned</th>
                                    <th class="px-6 py-4">Lifecycle Stage</th>
                                    <th class="px-6 py-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y text-sm text-gray-700">
                                <tr>
                                    <td class="px-6 py-5">AST-2024-0156</td>
                                    <td class="px-6 py-5">Dell Latitude 5420 Laptop</td>
                                    <td class="px-6 py-5">IT Equipment</td>
                                    <td class="px-6 py-5">College of Engineering</td>
                                    <td class="px-6 py-5 text-yellow-500">Dr. Maria Santos</td>
                                    <td class="px-6 py-5">Jan 15, 2026</td>
                                    <td class="px-6 py-5"><span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs">Active</span></td>
                                    <td class="px-6 py-5"><a href="#" class="text-blue-600">View Details</a></td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-5">AST-2024-0298</td>
                                    <td class="px-6 py-5">Epson EB-X05 Projector</td>
                                    <td class="px-6 py-5">Presentation Equipment</td>
                                    <td class="px-6 py-5">ITSO</td>
                                    <td class="px-6 py-5 text-yellow-500">John Reyes</td>
                                    <td class="px-6 py-5">Jan 22, 2026</td>
                                    <td class="px-6 py-5"><span class="px-3 py-1 bg-orange-100 text-orange-700 rounded-full text-xs">For Repair</span></td>
                                    <td class="px-6 py-5"><a href="#" class="text-blue-600">View Details</a></td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-5">AST-2024-0412</td>
                                    <td class="px-6 py-5">HP LaserJet Pro M404n</td>
                                    <td class="px-6 py-5">Office Equipment</td>
                                    <td class="px-6 py-5">Finance Office</td>
                                    <td class="px-6 py-5 text-yellow-500">Anna Cruz</td>
                                    <td class="px-6 py-5">Feb 5, 2026</td>
                                    <td class="px-6 py-5"><span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs">Active</span></td>
                                    <td class="px-6 py-5"><a href="#" class="text-blue-600">View Details</a></td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-5">AST-2024-0523</td>
                                    <td class="px-6 py-5">Executive Office Chair</td>
                                    <td class="px-6 py-5">Furniture</td>
                                    <td class="px-6 py-5">Administration</td>
                                    <td class="px-6 py-5 text-yellow-500">Robert Garcia</td>
                                    <td class="px-6 py-5">Feb 12, 2026</td>
                                    <td class="px-6 py-5"><span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs">Active</span></td>
                                    <td class="px-6 py-5"><a href="#" class="text-blue-600">View Details</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
