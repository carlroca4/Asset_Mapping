<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Requests - Asset Lifecycle</title>
	<link rel="preconnect" href="https://fonts.bunny.net">
	<link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
	@if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
		@vite(['resources/css/app.css', 'resources/js/app.js'])
	@else
		<style>
			* { margin: 0; padding: 0; box-sizing: border-box; }
			body { font-family: "Inter", sans-serif; background: #f5f7fa; }
		</style>
	@endif
</head>
<body class="bg-gray-100">
	<div class="flex h-screen">
		@include('layouts.sidebar')

		<!-- Main Content -->
		<div class="flex-1 overflow-auto">
			<!-- Top Header -->
			<div class="bg-white border-b border-gray-200 px-8 py-4 sticky top-0 z-10">
				<div class="flex items-center justify-between">
					<h1 class="text-3xl font-bold text-gray-800">Requests</h1>
					<div class="flex items-center gap-6">
						<input type="text" placeholder="Search requests..." class="px-4 py-2 border border-gray-300 rounded-lg w-64 text-sm">
						<div class="flex items-center gap-4">
							<div class="w-10 h-10 bg-blue-900 text-white rounded-full flex items-center justify-center font-bold">👤</div>
						</div>
					</div>
				</div>
			</div>

			<div class="p-8">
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
											<td class="px-6 py-4 text-sm text-gray-800">REQ-{{ $r->id }}</td>
											<td class="px-6 py-4 text-sm text-gray-800">{{ $r->asset->name ?? '—' }}</td>
											<td class="px-6 py-4 text-sm text-gray-600">{{ $r->request_type }}</td>
											<td class="px-6 py-4 text-sm text-gray-600">{{ $r->requester->name ?? '—' }}</td>
											<td class="px-6 py-4 text-sm text-gray-600">{{ \Carbon\Carbon::parse($r->request_date)->format('M d, Y') }}</td>
											<td class="px-6 py-4 text-sm">
												@if($r->status === 'Pending')
													<span class="inline-block px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs">Pending</span>
												@elseif($r->status === 'Approved')
													<span class="inline-block px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs">Approved</span>
												@elseif($r->status === 'Rejected')
													<span class="inline-block px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs">Rejected</span>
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
							<p class="font-semibold text-gray-800 mb-3">REQ-{{ $selected->id }}</p>
							<p class="text-xs text-gray-500">Asset Name</p>
							<p class="font-semibold text-gray-800 mb-3">{{ $selected->asset->name ?? '—' }}</p>
							<p class="text-xs text-gray-500">Submitted By</p>
							<p class="font-semibold text-gray-800">{{ $selected->requester->name ?? '—' }}</p>
						</div>
						@else
						<div class="text-gray-500">No request selected.</div>
						@endif
					</div>
				</div>
			</div>
		</div>
	</div>
</body>
</html>
