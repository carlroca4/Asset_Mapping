@extends('layouts.app')

@section('content')
    <div class="flex h-screen">
        @include('layouts.sidebar_user')

        <div class="flex-1 overflow-auto">
            @include('admin.partials.top-header', ['title' => 'Report Asset', 'subtitle' => 'Report an issue or request'])

            <div class="p-6">
                <div class="bg-white rounded-lg border border-gray-200 p-6 max-w-3xl">
                    @if(session('success'))
                        <div class="mb-4 p-4 bg-green-50 text-green-700 rounded">{{ session('success') }}</div>
                    @endif

                    <h2 class="text-xl font-semibold">Report Issue for {{ $asset->asset_name }}</h2>
                    <div class="mt-2 text-sm text-gray-600">
                        <div>Asset Code: <strong>{{ $asset->asset_code }}</strong></div>
                        <div>Current Status: <span class="inline-block px-2 py-0.5 bg-green-100 text-green-700 rounded text-xs">{{ $asset->status ?? '—' }}</span></div>
                    </div>

                    <form id="report-form" method="POST" action="{{ route('user.reports.store', $asset->asset_id) }}" enctype="multipart/form-data" class="mt-6">
                        @csrf

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Type of Report <span class="text-red-500">*</span></label>
                            <select name="type" class="mt-2 w-full rounded-lg border px-4 py-3">
                                <option value="">Select report type</option>
                                <option value="Repair">Repair</option>
                                <option value="Maintenance">Maintenance</option>
                                <option value="Transfer">Transfer</option>
                                <option value="Pull Out">Pull Out</option>
                                <option value="Disposal">Disposal</option>
                                <option value="Lost">Lost</option>
                            </select>
                            @error('type') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" rows="6" class="mt-2 w-full rounded-lg border px-4 py-3" placeholder="Please describe the problem or reason for this report..."></textarea>
                            @error('description') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Upload Proof / Images</label>
                            <p class="text-sm text-gray-500 mb-2">Add photos as proof (damage, current condition, etc.)</p>

                            <div class="border border-dashed rounded-lg p-6 text-center">
                                <input type="file" name="images[]" accept="image/*" multiple />
                                <div class="mt-3 text-sm text-gray-500">PNG, JPG up to 10MB</div>
                            </div>
                            @error('images.*') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="flex items-center gap-3">
                            <button type="submit" class="bg-red-600 text-white px-6 py-3 rounded">Report</button>
                            <a href="{{ route('user.assets.show', $asset->asset_id) }}" class="text-gray-600">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('submit-report').addEventListener('click', function () {
            alert('Report submitted (placeholder). I will implement the backend when you confirm fields).');
        });
    </script>
@endsection
