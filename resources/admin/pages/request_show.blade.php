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
                            <h2 class="text-xl font-bold mb-2">REQ-{{ $request->request_id }} — {{ $request->asset->asset_name ?? '—' }}</h2>
                            <p class="text-sm text-gray-600 mb-4">Submitted by: {{ trim(($request->requester->first_name ?? '') . ' ' . ($request->requester->last_name ?? '')) ?: ($request->requester->email ?? '—') }} on {{ \Carbon\Carbon::parse($request->date_requested ?? $request->created_at)->format('M d, Y') }}</p>

                            <div class="grid grid-cols-1 gap-3">
                                <div><strong>Request Type:</strong> {{ $request->request_type ?? '—' }}</div>
                                <div><strong>SAP PR Description:</strong> {{ $request->sap_pr_description ?? '—' }}</div>
                                <div><strong>Nature of Request:</strong> {{ $request->nature_of_request ?? '—' }}</div>
                                <div><strong>Item Type:</strong> {{ $request->item_type ?? '—' }}</div>
                                <div><strong>Type of Request:</strong> {{ $request->type_of_request ?? '—' }}</div>
                                <div><strong>Purpose / Description:</strong><br>{{ $request->purpose ?? $request->notes ?? '—' }}</div>
                                <div><strong>Special Instruction:</strong> {{ $request->special_instruction ?? '—' }}</div>
                                <div><strong>Date Requested:</strong> {{ $request->date_requested ? \Carbon\Carbon::parse($request->date_requested)->format('M d, Y') : '—' }}</div>
                                <div><strong>Date Needed:</strong> {{ $request->date_needed ? \Carbon\Carbon::parse($request->date_needed)->format('M d, Y') : '—' }}</div>
                                <div><strong>PR Number:</strong> {{ $request->pr_number ?? '—' }}</div>
                                <div><strong>Charge To:</strong> {{ $request->charge_to ?? '—' }}</div>
                                <div><strong>Notes:</strong> {{ $request->notes ?? '—' }}</div>
                                <div><strong>Image:</strong>
                                    @if($request->image_path)
                                        <div class="mt-2"><img src="{{ Storage::url($request->image_path) }}" class="max-w-xs rounded" alt="Request Image"></div>
                                    @else
                                        <span> — </span>
                                    @endif
                                </div>
                                <div><strong>Status:</strong>
                                    @php $status = strtolower($request->status ?? ''); @endphp
                                    @if($status === 'pending' || $status === 'approve')
                                        <span class="inline-block px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs">{{ $status === 'approve' ? 'Pending' : ucfirst($status) }}</span>
                                    @elseif($status === 'reject' || $status === 'rejected')
                                        <span class="inline-block px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs">Rejected</span>
                                    @elseif($status === 'approved')
                                        <span class="inline-block px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs">Approved</span>
                                    @else
                                        <span class="inline-block px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-xs">{{ $request->status ?? '—' }}</span>
                                    @endif
                                </div>

                                <div class="flex gap-3 items-center pt-3">
                                    <a href="{{ route('admin.pages.requests') }}" class="bg-gray-200 text-gray-800 px-4 py-2 rounded">Back</a>

                                    @if(in_array($status, ['pending','approve','']))
                                        <form action="{{ route('admin.pages.requests.approve', $request->request_id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Approve</button>
                                        </form>

                                        <form action="{{ route('admin.pages.requests.reject', $request->request_id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded">Reject</button>
                                        </form>
                                    @else
                                        <a href="{{ route('admin.pages.requests.edit', $request->request_id) }}" class="bg-blue-600 text-white px-4 py-2 rounded">Edit</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
