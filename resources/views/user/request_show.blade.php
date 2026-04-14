@extends('layouts.app')

@section('content')
<div class="flex h-screen">
    @include('layouts.sidebar_user')

    <div class="flex-1 overflow-auto">
        @include('admin.partials.top-header', ['title' => 'Request Details'])

        <div class="p-6">
            <div class="bg-white rounded-lg border p-6">
                <h2 class="text-2xl font-semibold">Request #REQ-{{ sprintf('%03d', $request->request_id) }}</h2>
                <p class="text-sm text-gray-500 mt-1">Submitted: {{ \Carbon\Carbon::parse($request->created_at)->format('M d, Y') }}</p>

                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <h4 class="font-medium">Asset</h4>
                        <div class="text-gray-700">{{ $request->asset->asset_name ?? '—' }}</div>
                        <div class="text-xs text-gray-500 mt-1">Asset ID: {{ $request->asset->asset_id ?? '—' }}</div>

                        <h4 class="mt-4 font-medium">Purpose / Description</h4>
                        <div class="text-gray-700">{{ $request->purpose }}</div>

                        <h4 class="mt-4 font-medium">Special Instruction</h4>
                        <div class="text-gray-700">{{ $request->special_instruction }}</div>
                    </div>

                    <div>
                        <h4 class="font-medium">Status</h4>
                        <div class="mt-2">
                            <span class="inline-block px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full">{{ $request->status }}</span>
                        </div>

                        <h4 class="mt-4 font-medium">Dates</h4>
                        <div class="text-gray-700">Requested: {{ $request->date_requested ?? '—' }}</div>
                        <div class="text-gray-700">Needed: {{ $request->date_needed ?? '—' }}</div>

                        <h4 class="mt-4 font-medium">PR Number</h4>
                        <div class="text-gray-700">{{ $request->pr_number ?? '—' }}</div>
                    </div>
                </div>

                <div class="mt-6">
                    <a href="{{ route('user.requests') }}" class="text-blue-600">← Back to requests</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
