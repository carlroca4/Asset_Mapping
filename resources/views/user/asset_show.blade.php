@extends('layouts.app')

@section('content')
    <div class="flex h-screen">
        @include('layouts.sidebar_user')

        <div class="flex-1 overflow-auto">
            @include('admin.partials.top-header', ['title' => 'My Asset Details', 'subtitle' => 'User view'])

            <div class="p-6">
                <div class="bg-white rounded-lg border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-2xl font-bold">Asset: {{ $id }}</h2>
                        <a href="{{ route('user.assets') }}" class="text-yellow-500">Back to My Assets</a>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600">Name</p>
                        <p class="font-medium text-gray-800">Dell Latitude 5420 Laptop</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
