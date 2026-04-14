@extends('layouts.app')
<x-app-layout>
    <div class="p-6">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <h1 class="text-2xl font-bold">Barcode Labels</h1>

            <form method="GET" action="{{ route('qr.scanner') }}" class="flex items-center gap-3">
                <label class="text-sm font-medium">Label Size:</label>
                <select name="size" class="border rounded px-3 py-2 text-sm">
                    <option value="2x1" {{ request('size') === '2x1' ? 'selected' : '' }}>2in x 1in</option>
                    <option value="3x1.5" {{ request('size', '3x1.5') === '3x1.5' ? 'selected' : '' }}>3in x 1.5in</option>
                    <option value="4x2" {{ request('size') === '4x2' ? 'selected' : '' }}>4in x 2in</option>
                </select>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm">
                    Apply
                </button>
            </form>
        </div>

        <form method="GET" action="{{ route('barcode.bulk.print') }}" target="_blank">
            <input type="hidden" name="size" value="{{ request('size', '3x1.5') }}">

            <div class="mb-4 flex gap-3">
                <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded text-sm">
                    Print Selected
                </button>
            </div>

            @if($assets->isEmpty())
                <p class="text-gray-600">No assets found.</p>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($assets as $asset)
                        <div class="border rounded bg-white p-4">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <h2 class="font-bold text-lg text-center">{{ $asset->asset_name }}</h2>
                                    <p class="text-sm text-gray-600 text-center">{{ $asset->asset_code }}</p>
                                </div>
                                <input type="checkbox" name="ids[]" value="{{ $asset->id }}">
                            </div>

                            <div class="flex flex-col items-center justify-center mb-3">
                                {!! DNS1D::getBarcodeHTML($asset->barcode_value ?? $asset->asset_code, 'C128', 1.8, 50) !!}
                                <div class="mt-2 text-center font-mono text-sm tracking-widest">
                                    {{ $asset->barcode_value ?? $asset->asset_code }}
                                </div>
                            </div>

                            <div class="flex justify-center gap-2">
                                <a href="{{ route('barcode.single.print', ['asset' => $asset->id, 'size' => request('size', '3x1.5')]) }}"
                                   target="_blank"
                                   class="bg-gray-700 text-white px-3 py-2 rounded text-xs">
                                    Print This
                                </a>

                                <a href="{{ route('assets.search.code', ['code' => $asset->barcode_value ?? $asset->asset_code]) }}"
                                   class="bg-blue-600 text-white px-3 py-2 rounded text-xs">
                                    Open Record
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </form>
    </div>
</x-app-layout>
@section('content')
<div class="flex h-screen">
    @include('layouts.sidebar_user')

    <div class="flex-1 overflow-auto">
        @include('admin.partials.top-header', ['title' => 'QR Scanner'])

        <div class="p-6">
            <div class="max-w-3xl mx-auto">
                <div class="text-center mb-6">
                    <div class="inline-flex items-center justify-center h-16 w-16 bg-green-500 rounded-lg text-white mb-4">📷</div>
                    <h1 class="text-3xl font-bold">QR Scanner</h1>
                    <p class="text-gray-600 mt-2">Scan asset QR code to verify and view details</p>
                </div>

                <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
                    <div class="mb-4">
                        <button id="start-scan" class="w-full bg-green-600 text-white py-3 rounded-lg shadow">📷 Start Camera Scan</button>
                    </div>

                    <div class="my-4 text-center text-gray-400">or enter manually</div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Enter QR/Barcode Manually</label>
                        <input id="manual-code" type="text" placeholder="e.g., QR-AST-001" class="w-full border border-gray-200 rounded-lg px-4 py-3">
                    </div>

                    <div class="mb-4 text-center">
                        <button id="submit-code" class="bg-gray-100 px-6 py-3 rounded-lg">Submit Code</button>
                    </div>

                    <div class="mt-6 bg-blue-50 border border-blue-100 rounded-lg p-4">
                        <p class="text-sm font-medium text-blue-700">Demo: Quick Scan Codes</p>
                        <div class="mt-3 flex gap-3 flex-wrap">
                            <button class="px-3 py-1 bg-white border border-blue-200 rounded-full text-sm">QR-AST-001</button>
                            <button class="px-3 py-1 bg-white border border-blue-200 rounded-full text-sm">QR-AST-002</button>
                            <button class="px-3 py-1 bg-white border border-blue-200 rounded-full text-sm">QR-AST-003</button>
                            <button class="px-3 py-1 bg-white border border-blue-200 rounded-full text-sm">QR-AST-004</button>
                        </div>
                    </div>

                    <div class="mt-6 bg-gray-50 border border-gray-100 rounded-lg p-4 text-sm text-gray-600">
                        <p class="font-medium mb-2">Scanning Tips</p>
                        <ul class="list-disc pl-5 space-y-1">
                            <li>Ensure good lighting when scanning QR codes</li>
                            <li>Hold the camera steady and at the right distance</li>
                            <li>Use manual entry if camera scan is not working</li>
                            <li>Report any issues with scanning or asset information</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('start-scan').addEventListener('click', function(){
    alert('Camera scanner not integrated yet.');
});

// demo quick buttons
document.querySelectorAll('.bg-white.border button, .bg-white.border').forEach(function(b){
    // noop
});

document.querySelectorAll('.bg-white.border button').forEach(function(btn){
    btn.addEventListener('click', function(){
        document.getElementById('manual-code').value = btn.textContent.trim();
    });
});

</script>
@endpush
@endsection
