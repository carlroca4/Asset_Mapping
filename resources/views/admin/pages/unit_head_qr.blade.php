@extends('layouts.app')

@section('content')
    <div class="flex h-screen">
        @include('layouts.sidebar')

        <div class="flex-1 overflow-auto">
            <!-- top header removed to use global navigation header -->

            @include('admin.partials.top-header', ['title' => 'QR Management', 'subtitle' => 'QR Management'])

            <div class="p-6 space-y-6">
                <div class="flex gap-4 items-center">
                    <button class="bg-yellow-500 text-white px-5 py-3 rounded-lg inline-flex items-center gap-3">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M3 7h18M3 12h12M3 17h18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Generate QR Code
                    </button>
                    <button class="border border-gray-300 px-5 py-3 rounded-lg inline-flex items-center gap-3">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Print Selected
                    </button>
                </div>

                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-50 text-gray-600">
                                <tr class="text-left">
                                    <th class="px-6 py-4"><input type="checkbox"></th>
                                    <th class="px-6 py-4">Asset ID</th>
                                    <th class="px-6 py-4">Asset Name</th>
                                    <th class="px-6 py-4">Category</th>
                                    <th class="px-6 py-4">Assigned To</th>
                                    <th class="px-6 py-4">QR Code Preview</th>
                                    <th class="px-6 py-4">Barcode Preview</th>
                                    <th class="px-6 py-4">Date Generated</th>
                                    <th class="px-6 py-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y text-gray-700">
                                <tr>
                                    <td class="px-6 py-5"><input type="checkbox"></td>
                                    <td class="px-6 py-5">AST-2024-0156</td>
                                    <td class="px-6 py-5">Dell Latitude 5420 Laptop</td>
                                    <td class="px-6 py-5">IT Equipment</td>
                                    <td class="px-6 py-5">College of Engineering</td>
                                    <td class="px-6 py-5"><div class="w-10 h-10 bg-gray-900 rounded-md"></div></td>
                                    <td class="px-6 py-5"><div class="w-28 h-8 bg-white border border-gray-200 rounded-md flex items-center justify-center">||| ||| |||</div></td>
                                    <td class="px-6 py-5">Mar 15, 2026</td>
                                    <td class="px-6 py-5 flex gap-3 text-gray-600">
                                        <button class="hover:text-gray-800">⬇️</button>
                                        <button class="hover:text-gray-800">🖨️</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-5"><input type="checkbox"></td>
                                    <td class="px-6 py-5">AST-2024-0298</td>
                                    <td class="px-6 py-5">Epson EB-X05 Projector</td>
                                    <td class="px-6 py-5">Presentation Equipment</td>
                                    <td class="px-6 py-5">ITSO</td>
                                    <td class="px-6 py-5"><div class="w-10 h-10 bg-gray-900 rounded-md"></div></td>
                                    <td class="px-6 py-5"><div class="w-28 h-8 bg-white border border-gray-200 rounded-md flex items-center justify-center">||| ||| |||</div></td>
                                    <td class="px-6 py-5">Mar 12, 2026</td>
                                    <td class="px-6 py-5 flex gap-3 text-gray-600">
                                        <button class="hover:text-gray-800">⬇️</button>
                                        <button class="hover:text-gray-800">🖨️</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-5"><input type="checkbox"></td>
                                    <td class="px-6 py-5">AST-2024-0412</td>
                                    <td class="px-6 py-5">HP LaserJet Pro M404n</td>
                                    <td class="px-6 py-5">Office Equipment</td>
                                    <td class="px-6 py-5">Finance Office</td>
                                    <td class="px-6 py-5"><div class="w-10 h-10 bg-gray-900 rounded-md"></div></td>
                                    <td class="px-6 py-5"><div class="w-28 h-8 bg-white border border-gray-200 rounded-md flex items-center justify-center">||| ||| |||</div></td>
                                    <td class="px-6 py-5">Mar 10, 2026</td>
                                    <td class="px-6 py-5 flex gap-3 text-gray-600">
                                        <button class="hover:text-gray-800">⬇️</button>
                                        <button class="hover:text-gray-800">🖨️</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Selected asset preview -->
                <div class="bg-white rounded-lg shadow p-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Selected Asset Preview</h3>
                        <div class="bg-gray-50 rounded-lg h-56 flex items-center justify-center text-gray-400">Asset Photo Placeholder</div>

                        <div class="mt-6">
                            <p class="text-sm text-gray-500">Asset ID:</p>
                            <p class="text-lg font-semibold text-gray-800">AST-2024-0156</p>

                            <p class="text-sm text-gray-500 mt-4">Asset Name:</p>
                            <p class="text-lg font-semibold text-gray-800">Dell Latitude 5420 Laptop</p>

                            <p class="text-sm text-gray-500 mt-4">Category:</p>
                            <p class="text-lg font-semibold text-gray-800">IT Equipment</p>

                            <p class="text-sm text-gray-500 mt-4">Assigned To:</p>
                            <p class="text-lg font-semibold text-gray-800">College of Engineering</p>
                        </div>
                    </div>

                    <div>
                        <div class="bg-white border border-gray-100 rounded-lg p-6 mb-4 text-center">
                            <h4 class="text-sm text-gray-500 mb-4">QR Code</h4>
                            <div class="mx-auto w-40 h-40 bg-gray-900 rounded-md"></div>
                        </div>

                        <div class="bg-white border border-gray-100 rounded-lg p-4 mb-4 text-center">
                            <h4 class="text-sm text-gray-500 mb-4">Barcode</h4>
                            <div class="bg-white border border-gray-200 rounded-md p-4">
                                <div class="h-12 bg-white flex items-center justify-center">||| ||| ||| |||</div>
                                <div class="text-xs text-gray-500 mt-3">AST-2024-0156</div>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <button class="bg-yellow-500 text-white px-6 py-3 rounded-lg flex-1">⬇️ Download</button>
                            <button class="border border-gray-300 px-6 py-3 rounded-lg flex-1">🖨️ Print</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
