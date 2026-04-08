@extends('layouts.app')

@section('content')
    <div class="flex h-screen">
        @include('layouts.sidebar_user')

        <div class="flex-1 overflow-auto">
            @include('admin.partials.top-header', ['title' => 'My Assets'])

            <div class="p-6">
                <div class="mb-6">
                    <h1 class="text-3xl font-bold text-gray-900">My Assets</h1>
                    <p class="text-sm text-gray-600">View and manage all assets assigned to you</p>
                </div>

                <form method="GET" class="mb-6">
                    <div class="flex gap-4 items-center">
                        <input name="q" value="{{ request('q') }}" placeholder="Search by name, QR code, or serial number..." class="flex-1 rounded-lg border px-4 py-3 shadow-sm focus:outline-none focus:ring" />
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg">Search</button>
                    </div>
                </form>
                <button 
                    type="button" 
                    data-modal-open="request-modal"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2.5 rounded-lg font-medium shadow-sm transition-colors">
                    Create Request
                </button>
                <div class="mb-4 text-sm text-gray-600">Showing {{ $assets->total() }} assets</div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($assets as $asset)
                        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                            <div class="h-40 bg-gray-100">
                                @if($asset->qr_code_path)
                                    <img src="{{ asset($asset->qr_code_path) }}" alt="{{ $asset->asset_name }}" class="w-full h-40 object-cover" />
                                @else
                                    <div class="w-full h-40 bg-gray-200 flex items-center justify-center text-gray-400">No image</div>
                                @endif
                            </div>
                            <div class="p-4">
                                <h3 class="text-lg font-semibold text-gray-900">{{ $asset->asset_name }}</h3>
                                <div class="text-sm text-gray-500 mt-2">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                        {{ $asset->asset_code }}
                                    </div>
                                    <div class="flex items-center gap-2 mt-2">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"></path>
                                        </svg>
                                        {{ $asset->category }}
                                    </div>
                                    @if($asset->accountabilities && $asset->accountabilities->first())
                                        <div class="text-xs text-gray-400 mt-3">
                                            Assigned: {{ optional($asset->accountabilities->first())->assign_date ? \Carbon\Carbon::parse($asset->accountabilities->first()->assign_date)->format('M j, Y') : '-' }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">{{ $assets->links() }}</div>
            </div>
        </div>
    </div>
@endsection