@extends('layouts.app')

@section('content')
<div class="flex h-screen">
    @include('layouts.sidebar')

    <div class="flex-1 overflow-auto bg-slate-950 text-white">
        <div class="flex items-center justify-between bg-white text-black px-6 py-4 border-b">
            <input
                type="text"
                placeholder="Search assets..."
                class="border rounded px-4 py-2 w-72 text-sm"
            >

            <div class="flex items-center gap-4">
                <div class="text-sm">
                    <span class="font-medium">Asset Officer</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded text-sm">
                        Logout
                    </button>
                </form>
            </div>
        </div>

        <div class="p-6">
            <h1 class="text-2xl font-bold mb-6">Unit Head Dashboard</h1>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
                <div class="bg-white text-black rounded-lg p-5 shadow">
                    <p class="text-sm text-gray-500">Total Requests</p>
                    <p class="text-3xl font-bold mt-2">{{ $counts['total'] ?? 0 }}</p>
                </div>

                <div class="bg-white text-black rounded-lg p-5 shadow">
                    <p class="text-sm text-gray-500">Pending</p>
                    <p class="text-3xl font-bold mt-2 text-yellow-600">{{ $counts['pending'] ?? 0 }}</p>
                </div>

                <div class="bg-white text-black rounded-lg p-5 shadow">
                    <p class="text-sm text-gray-500">Approved</p>
                    <p class="text-3xl font-bold mt-2 text-green-600">{{ $counts['approved'] ?? 0 }}</p>
                </div>

                <div class="bg-white text-black rounded-lg p-5 shadow">
                    <p class="text-sm text-gray-500">Rejected</p>
                    <p class="text-3xl font-bold mt-2 text-red-600">{{ $counts['rejected'] ?? 0 }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                <div class="xl:col-span-2 bg-white text-black rounded-lg shadow">
                    <div class="p-5 border-b">
                        <h2 class="text-lg font-bold">Recent Requests</h2>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="text-left px-5 py-3">Request ID</th>
                                    <th class="text-left px-5 py-3">Asset</th>
                                    <th class="text-left px-5 py-3">Type</th>
                                    <th class="text-left px-5 py-3">Date</th>
                                    <th class="text-left px-5 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($requests ?? [] as $r)
                                    <tr class="border-t">
                                        <td class="px-5 py-3">REQ-{{ $r->id }}</td>
                                        <td class="px-5 py-3">{{ $r->asset->asset_name ?? '—' }}</td>
                                        <td class="px-5 py-3">{{ $r->request_type }}</td>
                                        <td class="px-5 py-3">{{ \Carbon\Carbon::parse($r->request_date)->format('M d, Y') }}</td>
                                        <td class="px-5 py-3">
                                            @if($r->status === 'Pending')
                                                <span class="px-2 py-1 rounded bg-yellow-100 text-yellow-700 text-xs">Pending</span>
                                            @elseif($r->status === 'Approved')
                                                <span class="px-2 py-1 rounded bg-green-100 text-green-700 text-xs">Approved</span>
                                            @elseif($r->status === 'Rejected')
                                                <span class="px-2 py-1 rounded bg-red-100 text-red-700 text-xs">Rejected</span>
                                            @else
                                                <span class="px-2 py-1 rounded bg-gray-100 text-gray-700 text-xs">{{ $r->status }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-5 py-6 text-center text-gray-500">
                                            No requests yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white text-black rounded-lg p-5 shadow">
                        <h2 class="text-lg font-bold mb-4">Quick Actions</h2>

                        <div class="space-y-3">
                            <a href="{{ route('user.assets') }}"
                               class="block bg-blue-600 hover:bg-blue-700 text-white text-center px-4 py-3 rounded">
                                View My Assets
                            </a>

                            <a href="{{ route('user.requests') }}"
                               class="block bg-indigo-600 hover:bg-indigo-700 text-white text-center px-4 py-3 rounded">
                                View My Requests
                            </a>

                            <a href="{{ route('qr.scanner') }}"
                               class="block bg-green-600 hover:bg-green-700 text-white text-center px-4 py-3 rounded">
                                View Barcode Labels
                            </a>
                        </div>
                    </div>

                    <div class="bg-white text-black rounded-lg p-5 shadow">
                        <h2 class="text-lg font-bold mb-4">User Account</h2>

                        <div class="space-y-2 text-sm">
                            <p><strong>Employee Number:</strong> 12345</p>
                            <p><strong>Name:</strong> carl Rocafor</p>
                            <p><strong>Department:</strong> Admission</p>
                            <p><strong>Email:</strong> user@user.com</p>
                            <p><strong>Role:</strong> Employee</p>
                        </div>
                    </div>

                    <div class="bg-white text-black rounded-lg p-5 shadow">
                        <h2 class="text-lg font-bold mb-4">Barcode / QR Area</h2>

                        <div class="border-2 border-dashed border-gray-300 rounded h-52 flex items-center justify-center text-gray-500">
                            No QR code available
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection