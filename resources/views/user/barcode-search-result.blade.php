<x-app-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Asset Record</h1>

        <div class="bg-white border rounded p-6 shadow">
            <p><strong>Asset Code:</strong> {{ $asset->asset_code }}</p>
            <p><strong>Barcode Value:</strong> {{ $asset->barcode_value }}</p>
            <p><strong>Asset Name:</strong> {{ $asset->asset_name }}</p>
            <p><strong>Category:</strong> {{ $asset->category }}</p>
            <p><strong>Status:</strong> {{ $asset->status }}</p>
            <p><strong>Acquisition Date:</strong> {{ $asset->acquisition_date }}</p>
            <p><strong>Cost:</strong> {{ $asset->acquisition_cost }}</p>
        </div>
    </div>
</x-app-layout>