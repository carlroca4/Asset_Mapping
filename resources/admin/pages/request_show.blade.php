@extends('layouts.app')

@section('content')
    <div class="flex h-screen">
        @include('layouts.sidebar')

        <div class="flex-1 overflow-auto">
            @include('admin.partials.top-header', ['title' => 'Request Details', 'subtitle' => 'View and manage request'])

            <div class="p-6">
                <div class="bg-white rounded-lg border border-gray-200 p-6">
                    <div class="flex items-start gap-6">
                        <div class="w-1/3">
                            @if($request->image_path)
                                <img src="{{ Storage::url($request->image_path) }}" class="w-full rounded" alt="Request Image">
                            @else
                                <div class="h-64 bg-gray-50 rounded flex items-center justify-center text-gray-400">No Image</div>
                            @endif
                        </div>
                        <div class="flex-1">
                            <h2 class="text-xl font-bold mb-2">REQ-{{ $request->id }} — {{ $request->asset->name ?? '—' }}</h2>
                            <p class="text-sm text-gray-600 mb-4">Submitted by: {{ $request->requester->name ?? '—' }} on {{ \Carbon\Carbon::parse($request->request_date)->format('M d, Y') }}</p>

                            <p class="mb-4"><strong>Type:</strong> {{ $request->request_type }}</p>
                            <p class="mb-4"><strong>Description:</strong><br>{{ $request->description ?? '—' }}</p>

                            <p class="mb-4"><strong>Status:</strong>
                                <span class="inline-block px-3 py-1 rounded-full text-xs
                                    @if($request->status === 'Pending') bg-yellow-100 text-yellow-700
                                    @elseif($request->status === 'Approved') bg-green-100 text-green-700
                                    @elseif($request->status === 'Rejected') bg-red-100 text-red-700
                                    @else bg-gray-100 text-gray-700 @endif">{{ $request->status }}</span>
                            </p>

                            <div class="flex gap-3 items-center">
                                <a href="{{ route('admin.pages.requests') }}" class="bg-gray-200 text-gray-800 px-4 py-2 rounded">Back</a>

                                @if($request->status === 'Pending')
                                    <form action="{{ route('admin.pages.requests.approve', $request->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Approve</button>
                                    </form>

                                    <form action="{{ route('admin.pages.requests.reject', $request->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded">Reject</button>
                                    </form>
                                @else
                                    <a href="{{ route('admin.pages.requests.edit', $request->id) }}" class="bg-blue-600 text-white px-4 py-2 rounded">Edit</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
