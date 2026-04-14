<div id="request-modal" class="fixed inset-0 z-50 hidden items-start sm:items-center justify-center px-4" aria-hidden="true">
    <div class="absolute inset-0 bg-black/40 transition-opacity" data-modal-backdrop></div>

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

        <form id="create-request-form" class="p-0" enctype="multipart/form-data" method="POST" action="{{ route('user.requests.store') }}">
            @csrf
            <input type="hidden" name="create_asset_id" id="create_asset_id" value="" />
            <div class="p-6">
                <div class="space-y-4 max-h-[65vh] overflow-y-auto pr-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Asset (name) — leave blank if you will attach an existing asset id</label>
                        <input name="asset_name" type="text" placeholder="e.g., Dell Laptop, Office Chair" class="mt-2 w-full rounded-lg border px-4 py-3 focus:outline-none" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Asset Category (optional)</label>
                        <input name="asset_category" type="text" placeholder="e.g., Office Equipment" class="mt-2 w-full rounded-lg border px-4 py-3 focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">SAP PR Description</label>
                        <textarea name="sap_pr_description" rows="2" placeholder="SAP PR description (optional)" class="mt-2 w-full rounded-lg border px-4 py-3"></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nature of Request</label>
                            <select name="nature_of_request" class="mt-2 w-full rounded-lg border px-4 py-3">
                                <option value="">Select</option>
                                <option value="Item">Item</option>
                                <option value="Service">Service</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Item Type</label>
                            <select name="item_type" class="mt-2 w-full rounded-lg border px-4 py-3">
                                <option value="">Select</option>
                                <option value="New item">New item</option>
                                <option value="Exist_item">Exist item</option>
                                <option value="Seasonal/One Off">Seasonal/One Off</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Type of Request</label>
                            <select name="type_of_request" class="mt-2 w-full rounded-lg border px-4 py-3">
                                <option value="">Select</option>
                                <option value="CAPEX">CAPEX</option>
                                <option value="Project Expenditure">Project Expenditure</option>
                                <option value="Inventory Item">Inventory Item</option>
                                <option value="Others">Others</option>
                                <option value="ORG Supplies">ORG Supplies</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description *</label>
                        <textarea name="purpose" rows="4" placeholder="Describe the issue or reason for this request..." class="mt-2 w-full rounded-lg border px-4 py-3"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Special Instruction</label>
                        <textarea name="special_instruction" rows="2" placeholder="Any special instructions..." class="mt-2 w-full rounded-lg border px-4 py-3"></textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date Requested</label>
                            <input name="date_requested" type="date" class="mt-2 w-full rounded-lg border px-4 py-3" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Date Needed</label>
                            <input name="date_needed" type="date" class="mt-2 w-full rounded-lg border px-4 py-3" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">PR Number</label>
                            <input name="pr_number" type="text" maxlength="50" class="mt-2 w-full rounded-lg border px-4 py-3" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Charge To</label>
                        <input name="charge_to" type="text" maxlength="255" class="mt-2 w-full rounded-lg border px-4 py-3" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Asset Image (Optional)</label>
                        <div id="request-image-drop" class="mt-2 border border-dashed rounded-lg p-6 text-center text-gray-500 cursor-pointer">
                            <div id="request-image-placeholder" class="flex flex-col items-center">
                                <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 16v2a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-2M7 9l5-5 5 5M12 4v12"/></svg>
                                <div class="mt-3 text-sm">Click to upload image<br><span class="text-xs text-gray-400">PNG, JPG, WEBP up to 10MB</span></div>
                            </div>

                            <div id="request-image-preview" class="hidden mt-2">
                                <img id="request-image-preview-img" class="mx-auto max-h-48 rounded" src="" alt="Preview" />
                                <div id="request-image-filename" class="text-sm text-gray-600 mt-2"></div>
                                <button type="button" id="request-image-remove" class="text-red-500 mt-2 underline">Remove</button>
                            </div>

                            <input type="file" name="image" id="request-image-input" accept="image/*" class="hidden" />
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-6 border-t bg-white flex items-center justify-between gap-4">
                <button type="button" class="bg-gray-100 text-gray-700 px-6 py-3 rounded-lg" data-modal-close>Cancel</button>
                <button type="submit" class="bg-orange-500 text-white px-6 py-3 rounded-lg shadow">Submit Request</button>
            </div>
        </form>
    <script>
        (function(){
            const drop = document.getElementById('request-image-drop');
            const input = document.getElementById('request-image-input');
            const previewWrap = document.getElementById('request-image-preview');
            const previewImg = document.getElementById('request-image-preview-img');
            const placeholder = document.getElementById('request-image-placeholder');
            const filenameEl = document.getElementById('request-image-filename');
            const removeBtn = document.getElementById('request-image-remove');

            if(!drop || !input) return;

            drop.addEventListener('click', function(e){
                input.click();
            });

            input.addEventListener('change', function(e){
                const file = this.files && this.files[0];
                if(!file) return;
                filenameEl.textContent = file.name;
                if(file.type && file.type.startsWith('image/')){
                    const reader = new FileReader();
                    reader.onload = function(ev){
                        previewImg.src = ev.target.result;
                        placeholder.classList.add('hidden');
                        previewWrap.classList.remove('hidden');
                    }
                    reader.readAsDataURL(file);
                } else {
                    previewImg.src = '';
                    placeholder.classList.add('hidden');
                    previewWrap.classList.remove('hidden');
                }
            });

            removeBtn && removeBtn.addEventListener('click', function(e){
                e.preventDefault();
                input.value = '';
                previewImg.src = '';
                filenameEl.textContent = '';
                previewWrap.classList.add('hidden');
                placeholder.classList.remove('hidden');
            });

            // drag & drop support
            ['dragenter','dragover'].forEach(evt => {
                drop.addEventListener(evt, function(e){ e.preventDefault(); e.stopPropagation(); drop.classList.add('bg-gray-50'); });
            });
            ['dragleave','drop'].forEach(evt => {
                drop.addEventListener(evt, function(e){ e.preventDefault(); e.stopPropagation(); drop.classList.remove('bg-gray-50'); });
            });
            drop.addEventListener('drop', function(e){
                const dt = e.dataTransfer;
                if(!dt || !dt.files || !dt.files.length) return;
                // assign files to input (modern browsers support DataTransfer)
                try{
                    input.files = dt.files;
                    const ev = new Event('change', { bubbles: true });
                    input.dispatchEvent(ev);
                }catch(err){
                    // fallback: read first file and preview
                    const file = dt.files[0];
                    if(!file) return;
                    filenameEl.textContent = file.name;
                    if(file.type && file.type.startsWith('image/')){
                        const reader = new FileReader();
                        reader.onload = function(ev){ previewImg.src = ev.target.result; placeholder.classList.add('hidden'); previewWrap.classList.remove('hidden'); }
                        reader.readAsDataURL(file);
                    } else {
                        placeholder.classList.add('hidden'); previewWrap.classList.remove('hidden');
                    }
                }
            });
        })();
    </script>
    </div>
</div>
