<?php

namespace App\Http\Controllers\User;

use App\Models\ActivityLog;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\AssetRequest;
use App\Models\Asset;

class RequestsController extends Controller
{
    public function store(Request $request)
    {
<<<<<<< HEAD
       $validated = $request->validate([
    'asset_id'      => 'nullable|integer|exists:assets,id',
    'asset_name'    => 'required_without:asset_id|string|max:255',
    'department'    => 'nullable|string|max:255',
    'category'      => 'nullable|string|max:255',
    'request_type'  => 'required|in:Repair,Replacement,Maintenance,Transfer,Pull Out,Disposal',
    'description'   => 'nullable|string|max:1000',
    'image'         => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
]);
        $user = $request->user();

        $assetId = $request->input('asset_id');
        $asset = null;

        if (!$assetId && $request->filled('asset_name')) {
            $asset = Asset::where('asset_name', $request->input('asset_name'))->first();

            if (!$asset) {
                $assetCode = $request->input('asset_code') ?: Str::upper(Str::random(8));

=======
        $validated = $request->validate([
            // assets primary key is `asset_id`
            'create_asset_id'    => 'nullable|integer|exists:assets,asset_id',
            'asset_name'         => 'nullable|string|max:255',
            'asset_category'     => 'nullable|string|max:255',
            'sap_pr_description' => 'nullable|string',
            'nature_of_request'  => 'nullable|in:Item,Service',
            'item_type'          => 'nullable|in:New item,Exist_item,Seasonal/One Off',
            'type_of_request'    => 'nullable|in:CAPEX,Project Expenditure,Inventory Item,Others,ORG Supplies',
            'purpose'            => 'nullable|string',
            'special_instruction'=> 'nullable|string',
            'date_requested'     => 'nullable|date',
            'date_needed'        => 'nullable|date',
            'pr_number'          => 'nullable|string|max:50',
            'charge_to'          => 'nullable|string|max:255',
            'image'              => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        $user = $request->user();

        // Resolve create_asset_id (either from input or by creating new asset)
        $assetId = $request->input('create_asset_id');

        if (!$assetId && $request->filled('asset_name')) {
            $asset = Asset::where('asset_name', $request->input('asset_name'))->first();

            if (!$asset) {
                $assetCode = Str::upper(Str::random(8));
>>>>>>> bbe65b8387f61fce541b01728a3cad1c979fadce
                while (Asset::where('asset_code', $assetCode)->exists()) {
                    $assetCode = Str::upper(Str::random(8));
                }

<<<<<<< HEAD
              $asset = Asset::create([
    'asset_code'       => $assetCode,
    'asset_name'       => $request->input('asset_name'),
    'department'       => $request->input('department'),
    'category'         => $request->input('category'),
    'acquisition_date' => $request->input('acquisition_date') ?: now()->toDateString(),
    'acquisition_cost' => $request->input('acquisition_cost') ?: 0.00,
    'status'           => 'newly_acquired',
]);
$asset->barcode_value = $asset->asset_code;
$asset->save();

$asset->qr_code_value = 'NU-LIPA-ASSET-' . $asset->id;
$asset->barcode_value = $asset->asset_code;
$asset->save();

                ActivityLog::create([
                    'user_id' => auth()->id(),
                    'asset_id' => $asset->id,
                    'action' => 'asset_created',
                    'description' => 'New asset was registered.',
                ]);
            } else {
                if ($request->filled('category') && $asset->category !== $request->input('category')) {
                    $asset->category = $request->input('category');
                    $asset->save();
                }
            }

            $assetId = $asset->id;
=======
                $asset = Asset::create([
                    'asset_code'       => $assetCode,
                    'asset_name'       => $request->input('asset_name'),
                    // provide a safe default category if none supplied
                    'category'         => $request->input('asset_category') ?? 'Low value Asset',
                    'acquisition_date' => $request->input('acquisition_date') ?: now()->toDateString(),
                    'acquisition_cost' => $request->input('acquisition_cost') ?: 0.00,
                    // use a valid enum value for `status` (must match migration)
                    'status'           => $request->input('status') ?: 'Active',
                ]);
            } else {
                // If asset already exists, update category when provided
                if ($request->filled('asset_category') && $asset->category !== $request->input('asset_category')) {
                    $asset->category = $request->input('asset_category');
                    $asset->save();
                }
            }

            // use the model primary key `asset_id`
            $assetId = $asset->asset_id;
>>>>>>> bbe65b8387f61fce541b01728a3cad1c979fadce
        }

        $data = [
            'create_asset_id'    => $assetId,
            'user_id'            => $user->id,
            'sap_pr_description' => $validated['sap_pr_description'] ?? null,
            'nature_of_request'  => $validated['nature_of_request'] ?? null,
            'item_type'          => $validated['item_type'] ?? null,
            'type_of_request'    => $validated['type_of_request'] ?? null,
            'purpose'            => $validated['purpose'] ?? ($validated['description'] ?? null),
            'special_instruction'=> $validated['special_instruction'] ?? null,
            'date_requested'     => $validated['date_requested'] ?? null,
            'date_needed'        => $validated['date_needed'] ?? null,
            'pr_number'          => $validated['pr_number'] ?? null,
            'charge_to'          => $validated['charge_to'] ?? null,
            'created_at'         => now(),
        ];

<<<<<<< HEAD
=======
        // Handle image upload
>>>>>>> bbe65b8387f61fce541b01728a3cad1c979fadce
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('requests', 'public');
            $data['image_path'] = $path;
        }
<<<<<<< HEAD

        $createdRequest = AssetRequest::create($data);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'asset_id' => $assetId,
            'action' => 'request_submitted',
            'description' => 'User submitted a '.$validated['request_type'].' request.',
            'meta' => [
                'request_id' => $createdRequest->id,
                'request_type' => $validated['request_type'],
            ],
        ]);

        return back()->with('success', 'Request submitted successfully.');
=======

        AssetRequest::create($data);

        return back()->with('success', 'Request submitted successfully.');
    }

    public function show($id)
    {
        $requestModel = AssetRequest::with(['asset', 'requester'])->findOrFail($id);

        // only allow the owner to view their request
        $user = auth()->user();
        if ($user->id !== $requestModel->user_id) {
            abort(403);
        }

        return view('user.request_show', ['request' => $requestModel]);
>>>>>>> bbe65b8387f61fce541b01728a3cad1c979fadce
    }
}
