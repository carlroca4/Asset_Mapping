@extends('layouts.app')

@section('content')
    <div class="flex h-screen">
        @include('layouts.sidebar')

        <div class="flex-1 overflow-auto">
            @include('admin.partials.top-header', ['title' => 'Asset Details', 'subtitle' => 'Admin view'])

            <div class="p-6">
                <div class="bg-white rounded-lg border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-2xl font-bold">Asset: {{ $asset->asset_code ?? $asset->asset_id }}</h2>
                        <a href="{{ route('admin.pages.assets') }}" class="text-yellow-500">Back to Assets</a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-600">Name</p>
                            <p class="font-medium text-gray-800">{{ $asset->asset_name ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Category</p>
                            <p class="font-medium text-gray-800">{{ $asset->category ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Department</p>
                            <p class="font-medium text-gray-800">{{ optional($currentUser)->department ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Accountable Unit Head</p>
                            <p class="font-medium text-gray-800">{{ optional($currentUser)->first_name ? optional($currentUser)->first_name . ' ' . optional($currentUser)->last_name : '—' }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-600">Date Assigned</p>
                            <p class="font-medium text-gray-800">{{ optional($currentAccountability)->assign_date ? \Carbon\Carbon::parse(optional($currentAccountability)->assign_date)->format('M d, Y') : '—' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Lifecycle Stage</p>
                            <p class="font-medium text-gray-800">{{ $asset->status ?? '—' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
