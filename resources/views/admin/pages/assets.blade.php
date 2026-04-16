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

                {{-- Department cards panel (combined Accountability view) --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    @if(!empty($departmentCards) && !request('department'))
                        @foreach($departmentCards as $card)
                            <details class="bg-white p-4 rounded-lg border border-gray-200">
                                <summary class="flex items-center justify-between cursor-pointer">
                                    <div>
                                        <h4 class="font-semibold text-lg">{{ $card['name'] }}</h4>
                                        <p class="text-sm text-yellow-600">{{ $card['head'] }}</p>
                                        <p class="text-sm text-gray-500 mt-2">Total Assets: {{ $card['total'] }}</p>
                                    </div>
                                    <div class="text-right">
                                        <button onclick="event.preventDefault(); window.location='?department='+encodeURIComponent('{{ $card['name'] }}')" class="bg-blue-600 text-white px-4 py-2 rounded-lg">View All Assets</button>
                                    </div>
                                </summary>

                                <div class="mt-4 grid grid-cols-2 gap-4">
                                    <div class="p-3 bg-gray-50 rounded-lg">
                                        <p class="text-xs text-gray-500">Acquired</p>
                                        <p class="text-lg font-bold">{{ max(0, $card['total'] - ($card['active'] + $card['for_repair'] + $card['pulled_out'] + $card['disposed'])) }}</p>
                                    </div>
                                    <div class="p-3 bg-gray-50 rounded-lg">
                                        <p class="text-xs text-gray-500">Active</p>
                                        <p class="text-lg font-bold">{{ $card['active'] }}</p>
                                    </div>
                                    <div class="p-3 bg-gray-50 rounded-lg">
                                        <p class="text-xs text-gray-500">For Repair</p>
                                        <p class="text-lg font-bold">{{ $card['for_repair'] }}</p>
                                    </div>
                                    <div class="p-3 bg-gray-50 rounded-lg">
                                        <p class="text-xs text-gray-500">Pulled Out</p>
                                        <p class="text-lg font-bold">{{ $card['pulled_out'] }}</p>
                                    </div>
                                    <div class="p-3 bg-gray-50 rounded-lg col-span-2">
                                        <p class="text-xs text-gray-500">Disposed</p>
                                        <p class="text-lg font-bold">{{ $card['disposed'] }}</p>
                                    </div>
                                </div>
                            </details>
                        @endforeach
                    @endif

                    @if(request('department'))
                        @php
                            $selected = collect($departmentCards)->firstWhere('name', request('department'));
                        @endphp
                        <div class="col-span-1 md:col-span-3 bg-white p-4 rounded-lg border border-gray-200">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h3 class="text-xl font-semibold">{{ $selected['name'] ?? request('department') }}</h3>
                                    <p class="text-sm text-yellow-600">{{ $selected['head'] ?? '—' }}</p>
                                    <p class="text-sm text-gray-500 mt-2">Total Assets: {{ $selected['total'] ?? '—' }}</p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('admin.pages.assets') }}" class="text-yellow-500">&larr; Back to Departments</a>
                                </div>
                            </div>
                                <div class="mt-4 grid grid-cols-2 gap-4">
                                <div class="p-3 bg-gray-50 rounded-lg">
                                    <p class="text-xs text-gray-500">Acquired</p>
                                    <p class="text-lg font-bold">{{ max(0, ($selected['total'] ?? 0) - (($selected['active'] ?? 0) + ($selected['for_repair'] ?? 0) + ($selected['pulled_out'] ?? 0) + ($selected['disposed'] ?? 0))) }}</p>
                                </div>
                                <div class="p-3 bg-gray-50 rounded-lg">
                                    <p class="text-xs text-gray-500">Active</p>
                                    <p class="text-lg font-bold">{{ $selected['active'] ?? 0 }}</p>
                                </div>
                                <div class="p-3 bg-gray-50 rounded-lg">
                                    <p class="text-xs text-gray-500">For Repair</p>
                                    <p class="text-lg font-bold">{{ $selected['for_repair'] ?? 0 }}</p>
                                </div>
                                <div class="p-3 bg-gray-50 rounded-lg">
                                    <p class="text-xs text-gray-500">Pulled Out</p>
                                    <p class="text-lg font-bold">{{ $selected['pulled_out'] ?? 0 }}</p>
                                </div>
                                <div class="p-3 bg-gray-50 rounded-lg col-span-2">
                                    <p class="text-xs text-gray-500">Disposed</p>
                                    <p class="text-lg font-bold">{{ $selected['disposed'] ?? 0 }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                @if(request('department') && $showAssets)
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                    <div class="bg-white p-6 rounded-lg border border-gray-200">
                        <p class="text-sm text-gray-500">Total Assets</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">{{ $counts['total'] ?? 0 }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg border border-gray-200">
                        <p class="text-sm text-gray-500">Active Assets</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">{{ $counts['active'] ?? 0 }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg border border-gray-200">
                        <p class="text-sm text-gray-500">Assets for Repair</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">{{ $counts['for_repair'] ?? 0 }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg border border-gray-200">
                        <p class="text-sm text-gray-500">Disposed Assets</p>
                        <p class="text-3xl font-bold text-gray-800 mt-2">{{ $counts['disposed'] ?? 0 }}</p>
                    </div>
                </div>
                @endif

                @if(request('department') && $showAssets)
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
                @endif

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
                                    <th class="px-6 py-4 text-left">CURRENT LOCATION</th>
                                    <th class="px-6 py-4 text-left">LIFECYCLE STAGE</th>
                                    <th class="px-6 py-4 text-left">ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y">
                                @forelse($assets as $asset)
                                    @php
                                        $currentAcc = $asset->accountabilities->firstWhere('is_current', 1);
                                        $accUser = $currentAcc ? ($currentAcc->userObj ?? null) : null;
                                        $loc = optional($asset->latestLocation)->location;
                                        $locDisplay = $loc ? ($loc->building . ' ' . $loc->floor . ' Rm ' . $loc->room_number) : '—';
                                    @endphp
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4">{{ $asset->asset_code ?? ('AST-' . $asset->asset_id) }}</td>
                                        <td class="px-6 py-4"><a href="{{ route('admin.pages.assets.show', $asset->asset_id) }}" class="text-blue-600">{{ $asset->asset_name ?? '—' }}</a></td>
                                        <td class="px-6 py-4">{{ $asset->category ?? '—' }}</td>
                                        <td class="px-6 py-4">{{ optional($accUser)->department ?? '—' }}</td>
                                        <td class="px-6 py-4">{{ optional($accUser)->first_name ? optional($accUser)->first_name . ' ' . optional($accUser)->last_name : '—' }}</td>
                                        <td class="px-6 py-4">{{ $asset->acquisition_date ? \Carbon\Carbon::parse($asset->acquisition_date)->format('M d, Y') : '—' }}</td>
                                        <td class="px-6 py-4">{{ $locDisplay }}</td>
                                        <td class="px-6 py-4">@if($asset->status) <span class="px-3 py-1 rounded-full text-xs {{ $asset->status === 'Active' ? 'bg-green-100 text-green-700' : ($asset->status === 'For Repair' ? 'bg-orange-100 text-orange-700' : 'bg-gray-100 text-gray-700') }}">{{ $asset->status }}</span> @else — @endif</td>
                                        <td class="px-6 py-4">
                                            <a href="{{ route('admin.pages.assets.show', $asset->asset_id) }}" class="text-blue-600 mr-3">View</a>
                                            <a href="{{ route('admin.pages.assets.edit', $asset->asset_id) }}" class="text-gray-600 mr-3">Edit</a>
                                            <a href="#" class="text-gray-600">QR</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="px-6 py-4 text-center text-gray-500">No assets found.</td>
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
