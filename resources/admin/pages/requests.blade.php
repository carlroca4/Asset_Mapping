@extends('layouts.app')

@section('content')
<div class="flex h-screen">
    @include('layouts.sidebar')

    <div class="flex-1 overflow-auto">
        @include('admin.partials.top-header', [
            'title' => 'Requests',
            'subtitle' => 'Manage asset requests'
        ])

        <div class="p-6">
            <div class="grid grid-cols-4 gap-6 mb-6">
                <div class="bg-white p-6 rounded-lg border border-gray-200">
                    <p class="text-gray-600 text-sm">Total Requests</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $counts['total'] ?? 0 }}</p>
                </div>
                <div class="bg-white p-6 rounded-lg border border-gray-200">
                    <p class="text-gray-600 text-sm">Pending</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $counts['pending'] ?? 0 }}</p>
                </div>
                <div class="bg-white p-6 rounded-lg border border-gray-200">
                    <p class="text-gray-600 text-sm">Approved</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $counts['approved'] ?? 0 }}</p>
                </div>
                <div class="bg-white p-6 rounded-lg border border-gray-200">
                    <p class="text-gray-600 text-sm">Rejected</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $counts['rejected'] ?? 0 }}</p>
                </div>
            </div>

<<<<<<< HEAD
            <div class="grid grid-cols-3 gap-8">
                <div class="col-span-2 bg-white rounded-lg border border-gray-200">
                    <div class="p-6 border-b border-gray-200">
                        <h2 class="text-lg font-bold text-gray-800">Request List</h2>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-200 bg-gray-50">
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Request ID</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Asset Name</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Type</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Submitted By</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Date</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Status</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($requests as $r)
                                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                                        <td class="px-6 py-4 text-sm text-gray-800">
                                            REQ-{{ $r->id }}
                                        </td>

                                        <td class="px-6 py-4 text-sm text-gray-800">
                                            {{ $r->asset->asset_name ?? '—' }}
                                        </td>

                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $r->request_type }}
                                        </td>

                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ $r->requester->name ?? '—' }}
                                        </td>

                                        <td class="px-6 py-4 text-sm text-gray-600">
                                            {{ \Carbon\Carbon::parse($r->request_date)->format('M d, Y') }}
                                        </td>

                                        <td class="px-6 py-4 text-sm">
                                            @if($r->status === 'Pending')
                                                <span class="inline-block px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs">
                                                    Pending
                                                </span>
                                            @elseif($r->status === 'Approved')
                                                <span class="inline-block px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs">
                                                    Approved
                                                </span>
                                            @elseif($r->status === 'Rejected')
                                                <span class="inline-block px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs">
                                                    Rejected
                                                </span>
                                            @elseif($r->status === 'Completed')
                                                <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs">
                                                    Completed
                                                </span>
                                            @else
                                                <span class="inline-block px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-xs">
                                                    {{ $r->status }}
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4 text-sm space-y-2">
                                            @if($r->status === 'Pending')
                                                <form action="{{ route('admin.requests.approve', $r->id) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs">
                                                        Approve
                                                    </button>
                                                </form>

                                                <form action="{{ route('admin.requests.reject', $r->id) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs">
                                                        Reject
                                                    </button>
                                                </form>
                                            @endif

                                            @if($r->status === 'Approved' && $r->request_type === 'Repair')
                                                <form action="{{ route('admin.requests.complete_repair', $r->id) }}" method="POST" class="space-y-2 mt-2">
                                                    @csrf
                                                    <textarea
                                                        name="repair_description"
                                                        placeholder="Repair description"
                                                        required
                                                        class="w-full border border-gray-300 rounded px-2 py-1 text-xs"
                                                    ></textarea>

                                                    <input
                                                        type="number"
                                                        step="0.01"
                                                        name="repair_cost"
                                                        placeholder="Repair cost"
                                                        required
                                                        class="w-full border border-gray-300 rounded px-2 py-1 text-xs"
                                                    >

                                                    <select
                                                        name="result"
                                                        required
                                                        class="w-full border border-gray-300 rounded px-2 py-1 text-xs"
                                                    >
                                                        <option value="successful">Successful</option>
                                                        <option value="failed">Failed</option>
                                                    </select>

                                                    <textarea
                                                        name="technician_notes"
                                                        placeholder="Technician notes"
                                                        class="w-full border border-gray-300 rounded px-2 py-1 text-xs"
                                                    ></textarea>

                                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs">
                                                        Complete Repair
                                                    </button>
                                                </form>
                                            @endif

                                            @if(in_array($r->request_type, ['Disposal', 'Pull Out']) && $r->status === 'Approved')
                                                <form action="{{ route('admin.requests.approve_disposal', $r->id) }}" method="POST" class="mt-2">
                                                    @csrf
                                                    <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-3 py-1 rounded text-xs">
                                                        Approve Disposal
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                            No requests found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="p-4">
                            {{ $requests->links() }}
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Request Details</h3>

                    <div class="h-40 bg-gray-50 rounded mb-4 flex items-center justify-center text-gray-400">
                        Asset Photo
                    </div>

                    @php $selected = $requests->first(); @endphp

                    @if($selected)
                        <div>
                            <p class="text-xs text-gray-500">Request ID</p>
                            <p class="font-semibold text-gray-800 mb-3">REQ-{{ $selected->id }}</p>

                            <p class="text-xs text-gray-500">Asset Name</p>
                            <p class="font-semibold text-gray-800 mb-3">
                                {{ $selected->asset->asset_name ?? '—' }}
                            </p>

                            <p class="text-xs text-gray-500">Submitted By</p>
                            <p class="font-semibold text-gray-800 mb-3">
                                {{ $selected->requester->name ?? '—' }}
                            </p>

                            <p class="text-xs text-gray-500">Request Type</p>
                            <p class="font-semibold text-gray-800 mb-3">
                                {{ $selected->request_type }}
                            </p>

                            <p class="text-xs text-gray-500">Status</p>
                            <p class="font-semibold text-gray-800">
                                {{ $selected->status }}
                            </p>
                        </div>
                    @else
                        <div class="text-gray-500">No request selected.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
=======
				<div class="grid grid-cols-3 gap-8">
					<div class="col-span-2 bg-white rounded-lg border border-gray-200">
						<div class="p-6 border-b border-gray-200">
							<h2 class="text-lg font-bold text-gray-800">Request List</h2>
						</div>
						<div class="overflow-x-auto">
							<table class="w-full">
								<thead>
									<tr class="border-b border-gray-200 bg-gray-50">
										<th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Request ID</th>
										<th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Asset Name</th>
										<th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Type</th>
										<th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Submitted By</th>
										<th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Date</th>
										<th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Status</th>
									</tr>
								</thead>
								<tbody>
									@forelse($requests as $r)
										<tr class="border-b border-gray-200 hover:bg-gray-50">
											<td class="px-6 py-4 text-sm text-gray-800"><a href="{{ route('admin.pages.requests.show', $r->request_id) }}" class="text-blue-600 hover:underline">REQ-{{ $r->request_id }}</a></td>
											<td class="px-6 py-4 text-sm text-gray-800">{{ $r->asset->asset_name ?? '—' }}</td>
											<td class="px-6 py-4 text-sm text-gray-600">{{ $r->request_type }}</td>
											<td class="px-6 py-4 text-sm text-gray-600">{{ trim(($r->requester->first_name ?? '') . ' ' . ($r->requester->last_name ?? '')) ?: ($r->requester->email ?? '—') }}</td>
											<td class="px-6 py-4 text-sm text-gray-600">{{ \Carbon\Carbon::parse($r->date_requested ?? $r->created_at)->format('M d, Y') }}</td>
											<td class="px-6 py-4 text-sm">
												@php $status = strtolower($r->status ?? ''); @endphp
												@if($status === 'pending' || $status === 'approve' || $status === 'approved')
													<span class="inline-block px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs">{{ $status === 'approve' ? 'Pending' : ucfirst($status) }}</span>
												@elseif($status === 'reject' || $status === 'rejected')
													<span class="inline-block px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs">Rejected</span>
												@elseif($status === 'approved')
													<span class="inline-block px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs">Approved</span>
												@else
													<span class="inline-block px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-xs">{{ $r->status }}</span>
												@endif
											</td>
										</tr>
									@empty
										<tr>
											<td colspan="6" class="px-6 py-4 text-center text-gray-500">No requests found.</td>
										</tr>
									@endforelse
								</tbody>
							</table>
							<div class="p-4">
								{{ $requests->links() }}
							</div>
						</div>
					</div>

					<div class="bg-white rounded-lg border border-gray-200 p-6">
						<h3 class="text-lg font-semibold text-gray-800 mb-4">Request Details</h3>
						<div class="h-40 bg-gray-50 rounded mb-4 flex items-center justify-center text-gray-400">Asset Photo</div>
						@php $selected = $requests->first(); @endphp
						@if($selected)
						<div>
							<p class="text-xs text-gray-500">Request ID</p>
							<p class="font-semibold text-gray-800 mb-3">REQ-{{ $selected->request_id }}</p>
							<p class="text-xs text-gray-500">Asset Name</p>
							<p class="font-semibold text-gray-800 mb-3">{{ $selected->asset->asset_name ?? '—' }}</p>
							<p class="text-xs text-gray-500">Submitted By</p>
							<p class="font-semibold text-gray-800">{{ trim(($selected->requester->first_name ?? '') . ' ' . ($selected->requester->last_name ?? '')) ?: ($selected->requester->email ?? '—') }}</p>
						</div>
						@else
						<div class="text-gray-500">No request selected.</div>
						@endif
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection
>>>>>>> bbe65b8387f61fce541b01728a3cad1c979fadce
