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
                                @if(isset($disposals) && $disposals->count())
                                    @foreach($disposals as $d)
                                        <tr>
                                            <td class="px-6 py-4">{{ $d->disposal_id }}</td>
                                            <td class="px-6 py-4">{{ $d->asset_name }}</td>
                                            <td class="px-6 py-4">{{ $d->category }}</td>
                                            <td class="px-6 py-4">{{ $d->department }}</td>
                                            <td class="px-6 py-4">{{ $d->disposed_by }}</td>
                                            <td class="px-6 py-4">{{ $d->reason }}</td>
                                            <td class="px-6 py-4">{{ $d->date }}</td>
                                            <td class="px-6 py-4"><span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs">{{ $d->status }}</span></td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td class="px-6 py-4">—</td>
                                        <td class="px-6 py-4">No disposal records yet</td>
                                        <td class="px-6 py-4">—</td>
                                        <td class="px-6 py-4">—</td>
                                        <td class="px-6 py-4">—</td>
                                        <td class="px-6 py-4">—</td>
                                        <td class="px-6 py-4">—</td>
                                        <td class="px-6 py-4"><span class="px-3 py-1 bg-gray-100 rounded-full text-xs">—</span></td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
