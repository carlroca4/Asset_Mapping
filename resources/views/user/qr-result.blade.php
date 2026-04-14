<x-app-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Scanned Asset Details</h1>

        <div class="bg-white shadow rounded-lg p-6 border">
            <p class="mb-2"><strong>Asset Code:</strong> {{ $asset->asset_code }}</p>
            <p class="mb-2"><strong>Name:</strong> {{ $asset->asset_name }}</p>
            <p class="mb-2"><strong>Category:</strong> {{ $asset->category }}</p>
            <p class="mb-2"><strong>Status:</strong> {{ $asset->status }}</p>
            <p class="mb-2"><strong>QR Value:</strong> {{ $asset->qr_code_value }}</p>
            <p class="mb-2"><strong>Acquisition Date:</strong> {{ $asset->acquisition_date }}</p>
            <p class="mb-2"><strong>Cost:</strong> {{ $asset->acquisition_cost }}</p>
        </div>
    </div>
</x-app-layout>