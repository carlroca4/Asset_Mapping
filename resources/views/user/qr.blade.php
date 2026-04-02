@extends('layouts.app')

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
