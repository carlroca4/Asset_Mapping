@extends('layouts.app')

@section('content')
<div class="flex h-screen">
    @include('layouts.sidebar_user')

    <div class="flex-1 overflow-auto">
        @include('admin.partials.top-header', ['title' => 'My Requests'])
        <div class="mb-3">
    <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
    <input
        type="text"
        name="department"
        placeholder="Department"
        class="w-full border border-gray-300 rounded px-3 py-2"
    >
</div>

<div class="mb-3">
    <label class="block text-sm font-medium text-gray-700 mb-1">Equipment Type</label>
    <select
        name="category"
        class="w-full border border-gray-300 rounded px-3 py-2"
    >
        <option value="Office Equipment">Office Equipment</option>
        <option value="Classroom Equipment">Classroom Equipment</option>
        <option value="Laboratory Equipment">Laboratory Equipment</option>
        <option value="Furniture and Fixtures">Furniture and Fixtures</option>
        <option value="ICT Equipment">ICT Equipment</option>
    </select>
</div>
        <div class="p-6">
            <div class="bg-white rounded-lg border border-gray-200 p-6 mb-6 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">My Requests</h1>
                    <p class="text-gray-600 mt-1">Track status of your submitted requests</p>
                </div>
                <a href="#" data-modal-open="request-modal" class="px-4 py-2 bg-blue-600 text-white rounded-lg">+ New Request</a>
            </div>

            <div class="grid grid-cols-1 gap-6">
                @forelse($requests as $r)
                    <div class="bg-white rounded-lg border border-gray-200 p-6">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <span class="text-sm text-gray-500">#REQ-{{ sprintf('%03d', $r->request_id) }}</span>
                                    <span class="px-2 py-1 bg-orange-50 text-orange-700 rounded-full text-xs">{{ $r->request_type ?? 'Request' }}</span>
                                    @if($r->status)
                                        @if(strtolower($r->status) === 'pending')
                                            <span class="ml-2 inline-block px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs">Pending</span>
                                        @elseif(strtolower($r->status) === 'approved')
                                            <span class="ml-2 inline-block px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs">Approved</span>
                                        @elseif(strtolower($r->status) === 'rejected')
                                            <span class="ml-2 inline-block px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs">Rejected</span>
                                        @endif
                                    @endif
                                </div>

                                <h3 class="text-xl font-semibold text-gray-900">{{ $r->title ?? ($r->asset->name ?? '—') }}</h3>
                                <p class="text-sm text-gray-500 mt-1">Asset ID: {{ $r->asset->asset_id ?? ($r->asset->id ?? '—') }}</p>
                                <p class="text-gray-600 mt-3">{{ Str::limit($r->description ?? $r->notes ?? '', 180) }}</p>

                                @if($r->response)
                                    <div class="mt-4 bg-blue-50 border border-blue-100 text-blue-700 rounded-lg p-3 text-sm">
                                        <strong class="block text-sm">Response from Asset Management</strong>
                                        <div class="mt-1">{{ $r->response }}</div>
                                    </div>
                                @endif
                            </div>

                            <div class="w-48 text-right">
                                <div class="text-xs text-gray-500">Submitted</div>
                                <div class="font-semibold text-gray-800 mt-1">{{ \Carbon\Carbon::parse($r->request_date ?? $r->created_at)->format('M d, Y') }}</div>
                                <div class="text-xs text-gray-400 mt-4">Last Updated</div>
                                <div class="font-medium text-gray-700 mt-1">{{ \Carbon\Carbon::parse($r->updated_at ?? $r->created_at)->format('M d, Y') }}</div>
                                <div class="mt-4">
                                    <a href="{{ route('requests.show', $r->request_id) }}" class="text-blue-600">View Asset →</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-gray-500 py-12">No requests found.</div>
                @endforelse

                <div>
                    {{ $requests->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
