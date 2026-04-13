@extends('layouts.app')

@section('content')
    <div class="flex h-screen">
        @include('layouts.sidebar_user')

        <div class="flex-1 overflow-auto">
            @include('admin.partials.top-header', ['title' => 'My Asset Details', 'subtitle' => 'User view'])

            <div class="p-6">
                <div class="bg-white rounded-lg border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-2xl font-bold">Asset: {{ $asset->asset_code ?? $asset->asset_id }}</h2>
                        <a href="{{ route('user.assets') }}" class="text-yellow-500">Back to My Assets</a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-600">Name</p>
                            <p class="font-medium text-gray-800">{{ $asset->asset_name ?? '—' }}</p>

                            <p class="text-sm text-gray-600 mt-4">Asset Code</p>
                            <p class="font-medium text-gray-800">{{ $asset->asset_code ?? '—' }}</p>

                            <p class="text-sm text-gray-600 mt-4">Category</p>
                            <p class="font-medium text-gray-800">{{ $asset->category ?? '—' }}</p>

                            <p class="text-sm text-gray-600 mt-4">Status</p>
                            <p class="font-medium text-gray-800">{{ $asset->status ?? '—' }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-600">Assigned To</p>
                            @php
                                $currentAcc = $asset->accountabilities->firstWhere('is_current', 1) ?? $asset->accountabilities->first();
                                $accUser = $currentAcc ? ($currentAcc->userObj ?? null) : null;
                                $loc = optional($asset->latestLocation)->location;
                            @endphp
                            <p class="font-medium text-gray-800">{{ $accUser ? ($accUser->first_name . ' ' . $accUser->last_name) : '—' }}</p>

                            <p class="text-sm text-gray-600 mt-4">Assigned Department</p>
                            <p class="font-medium text-gray-800">{{ $accUser->department ?? '—' }}</p>

                            <p class="text-sm text-gray-600 mt-4">Current Location</p>
                            <p class="font-medium text-gray-800">{{ $loc ? ($loc->building . ' ' . $loc->floor . ' Rm ' . $loc->room_number) : '—' }}</p>

                            <p class="text-sm text-gray-600 mt-4">Acquisition Date</p>
                            <p class="font-medium text-gray-800">{{ $asset->acquisition_date ? \Carbon\Carbon::parse($asset->acquisition_date)->format('M d, Y') : '—' }}</p>
                        </div>
                    </div>

                    <div class="mt-6">
                        <p class="text-sm text-gray-600">Description</p>
                        <p class="text-gray-800">{{ $asset->description ?? '—' }}</p>
                    </div>

                    <div class="mt-4 flex justify-end">
                        <a href="{{ route('user.assets.report', $asset->asset_id) }}" class="bg-red-500 text-white px-4 py-2 rounded">Report</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
