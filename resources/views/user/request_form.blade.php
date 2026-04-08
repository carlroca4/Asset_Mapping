<div id="request-modal" class="fixed inset-0 z-50 hidden items-start sm:items-center justify-center px-4" aria-hidden="true"> <div class="absolute inset-0 bg-black/40 transition-opacity" data-modal-backdrop></div>

<div class="relative w-full max-w-2xl mx-auto mt-8 sm:mt-0 bg-white rounded-2xl shadow-xl overflow-hidden">
    <div class="p-6 border-b">
        <div class="flex items-start justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="h-12 w-12 rounded-lg bg-yellow-500 text-white flex items-center justify-center">📄</div>
                <div>
                    <h3 class="text-xl font-semibold">Create New Request</h3>
                    <p class="text-sm text-gray-500">Submit a request for asset management</p>
                </div>
            </div>
            <button type="button" class="text-gray-400 hover:text-gray-600" data-modal-close>&times;</button>
        </div>
    </div>

    <form id="create-request-form" class="p-6 space-y-4" enctype="multipart/form-data" method="POST" action="{{ route('user.requests.store') }}">
        @csrf
        <div>
            <label class="block text-sm font-medium text-gray-700">Asset Name *</label>
            <input name="asset_name" type="text" placeholder="e.g., Dell Laptop, Office Chair" class="mt-2 w-full rounded-lg border px-4 py-3 focus:outline-none" />
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Asset Category *</label>
            <select name="category" class="mt-2 w-full rounded-lg border px-4 py-3">
                <option value="">Select a category</option>
                <option>IT Equipment</option>
                <option>Furniture</option>
                <option>Office Equipment</option>
                <option>Fixture</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Request Type *</label>
            <select name="request_type" class="mt-2 w-full rounded-lg border px-4 py-3">
                <option value="">Select request type</option>
                <option>Repair</option>
                <option>Transfer</option>
                <option>Pull Out</option>
                <option>Disposal</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Description *</label>
            <textarea name="description" rows="5" placeholder="Describe the issue or reason for this request..." class="mt-2 w-full rounded-lg border px-4 py-3"></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Asset Image (Optional)</label>
            <div class="mt-2 border border-dashed rounded-lg p-6 text-center text-gray-500">
                <div class="flex flex-col items-center">
                    <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 16v2a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-2M7 9l5-5 5 5M12 4v12"/></svg>
                    <div class="mt-3 text-sm">Click to upload image<br><span class="text-xs text-gray-400">PNG, JPG, WEBP up to 10MB</span></div>
                </div>
                <input type="file" name="image" class="hidden" />
            </div>
        </div>

        <div class="flex items-center justify-between gap-4 pt-4">
            <button type="button" class="bg-gray-100 text-gray-700 px-6 py-3 rounded-lg" data-modal-close>Cancel</button>
            <button type="submit" class="bg-orange-500 text-white px-6 py-3 rounded-lg shadow">Submit Request</button>
        </div>
    </form>
</div>


