@extends('layouts.app')

@section('content')
    <div class="flex h-screen">
        @include('layouts.sidebar')

        <div class="flex-1 overflow-auto">
            @include('admin.partials.top-header', ['title' => 'Edit Asset', 'subtitle' => 'Modify accountability & location'])

            <div class="p-6">
                <div class="bg-white rounded-lg border border-gray-200 p-6 max-w-3xl">
                    <form method="POST" action="{{ route('admin.pages.assets.update', $asset->asset_id) }}">
                        @csrf
                        @method('PATCH')

                        <div class="mb-4">
                            <label class="block text-sm text-gray-600">Asset</label>
                            <div class="font-medium">{{ $asset->asset_code ?? ('AST-' . $asset->asset_id) }} — {{ $asset->asset_name }}</div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm text-gray-600">Accountable User</label>
                            <select name="user_id" class="w-full px-3 py-2 border rounded">
                                <option value="">-- Keep current / none --</option>
                                @foreach($users as $u)
                                    <option value="{{ $u->id }}" {{ optional($currentUser)->id == $u->id ? 'selected' : '' }}>{{ $u->first_name }} {{ $u->last_name }} ({{ $u->employee_number ?? $u->email }})</option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-500 mt-1">Choose an existing user to assign as accountable unit head.</p>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm text-gray-600">Current Location</label>
                            <select name="location_id" class="w-full px-3 py-2 border rounded">
                                <option value="">-- Keep current / none --</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}" {{ optional($asset->latestLocation->location)->id == $loc->id ? 'selected' : '' }}>{{ $loc->building }} {{ $loc->floor }} Rm {{ $loc->room_number }}</option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-500 mt-1">Select a location to mark as the current location for this asset.</p>
                        </div>

                        <div class="flex items-center gap-3">
                            <button class="bg-yellow-500 text-white px-4 py-2 rounded">Save</button>
                            @php $user = auth()->user(); @endphp
                            @if($user && ($user->role === 'AssetOfficer' || $user->department === 'Facilities'))
                                <a href="{{ route('admin.pages.assets.show', $asset->asset_id) }}" class="text-gray-600">Cancel</a>
                            @else
                                <a href="{{ route('user.assets.show', $asset->asset_id) }}" class="text-gray-600">Cancel</a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
