<x-app-layout>
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Request Details</h1>

        <div class="bg-white shadow rounded p-4">
            <p><strong>Type:</strong> {{ $request->request_type }}</p>
            <p><strong>Status:</strong> {{ $request->status }}</p>
            <p><strong>Description:</strong> {{ $request->description }}</p>
            <p><strong>Date:</strong> {{ $request->created_at }}</p>

            @if($request->asset)
                <hr class="my-4">
                <p><strong>Asset:</strong> {{ $request->asset->asset_name }}</p>
                <p><strong>Asset Status:</strong> {{ $request->asset->status }}</p>
            @endif
        </div>
    </div>
</x-app-layout> 