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
                            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $counts['total_assigned'] ?? 0 }}</p>
                        </div>
                        <div class="bg-yellow-50 p-3 rounded-md">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" class="text-yellow-400"><path d="M12 2l3 3h4v4l3 3v6h-6l-3 3-3-3H2v-6l3-3V5h4l3-3z" fill="currentColor"/></svg>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6 flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Departments with Assets</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $counts['departments_with_assets'] ?? 0 }}</p>
                        </div>
                        <div class="bg-yellow-50 p-3 rounded-md">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" class="text-yellow-400"><path d="M12 2l3 3h4v4l3 3v6h-6l-3 3-3-3H2v-6l3-3V5h4l3-3z" fill="currentColor"/></svg>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6 flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Unassigned Assets</p>
                            <p class="text-3xl font-bold text-gray-800 mt-2">{{ $counts['unassigned'] ?? 0 }}</p>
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
                        @if(!empty($departmentCards) && count($departmentCards))
                            @foreach($departmentCards as $card)
                                <div class="bg-white rounded-lg shadow p-6">
                                    <h3 class="text-lg font-semibold text-gray-800">{{ $card['name'] }}</h3>
                                    <p class="text-yellow-500 mt-1">{{ $card['head'] }}</p>
                                    <div class="flex items-center justify-between mt-6">
                                        <div>
                                            <p class="text-sm text-gray-500">Total Assets</p>
                                            <p class="text-xl font-bold text-gray-800">{{ $card['total'] }}</p>
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            <div class="flex items-center gap-4">
                                                <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-green-500"></span> Active: {{ $card['active'] }}</div>
                                                <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-orange-400"></span> For Repair: {{ $card['for_repair'] }}</div>
                                                <div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-purple-400"></span> Pulled Out: {{ $card['pulled_out'] }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="col-span-3 text-gray-500">No departments found.</div>
                        @endif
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
                                    @forelse($accountabilities as $acc)
                                    <tr>
                                        <td class="px-6 py-5">{{ $acc->asset->asset_code ?? ('AST-' . $acc->asset_id) }}</td>
                                        <td class="px-6 py-5">{{ $acc->asset->asset_name ?? '—' }}</td>
                                        <td class="px-6 py-5">{{ $acc->asset->category ?? '—' }}</td>
                                        <td class="px-6 py-5">{{ optional($acc->userObj)->department ?? '—' }}</td>
                                        <td class="px-6 py-5 text-yellow-500">{{ $acc->userObj ? ($acc->userObj->first_name . ' ' . $acc->userObj->last_name) : ($acc->user ?? '—') }}</td>
                                        <td class="px-6 py-5">{{ $acc->assign_date ? \Carbon\Carbon::parse($acc->assign_date)->format('M d, Y') : ($acc->created_at ? \Carbon\Carbon::parse($acc->created_at)->format('M d, Y') : '—') }}</td>
                                        <td class="px-6 py-5">@if($acc->asset && $acc->asset->status) <span class="px-3 py-1 rounded-full text-xs {{ $acc->asset->status === 'Active' ? 'bg-green-100 text-green-700' : ($acc->asset->status === 'For Repair' ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-700') }}">{{ $acc->asset->status }}</span> @else — @endif</td>
                                        <td class="px-6 py-5"><a href="{{ route('admin.pages.assets.show', $acc->asset->asset_id ?? $acc->asset_id) }}" class="text-blue-600">View Details</a></td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="px-6 py-4 text-center text-gray-500">No accountabilities found.</td>
                                    </tr>
                                    @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
