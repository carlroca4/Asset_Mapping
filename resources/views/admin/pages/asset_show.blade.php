@extends('layouts.app')

@section('content')
    <div class="flex h-screen">
        @include('layouts.sidebar')

        <div class="flex-1 overflow-auto">
            @include('admin.partials.top-header', ['title' => 'Asset Details', 'subtitle' => 'Admin view'])

            <div class="p-6">
                <div class="bg-white rounded-lg border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-2xl font-bold">Asset: {{ $id }}</h2>
                        <a href="{{ route('admin.pages.assets') }}" class="text-yellow-500">Back to Assets</a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-600">Name</p>
                            <p class="font-medium text-gray-800">Dell Latitude 5420 Laptop</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Category</p>
                            <p class="font-medium text-gray-800">IT Equipment</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Department</p>
                            <p class="font-medium text-gray-800">College of Engineering</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Accountable Unit Head</p>
                            <p class="font-medium text-gray-800">Dr. Maria Santos</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
