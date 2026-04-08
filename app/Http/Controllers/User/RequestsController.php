<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\AssetRequest;
use App\Models\Asset;

class RequestsController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_id'      => 'nullable|integer|exists:assets,id',
            'asset_name'    => 'required_without:asset_id|string|max:255',
            'category'      => 'nullable|string|max:255',
            // Allow all request types used in the UI (keeps validation strict but consistent)
            'request_type'  => 'required|in:Repair,Replacement,Maintenance,Transfer,Pull Out,Disposal',
            'description'   => 'nullable|string|max:1000',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png|max:10240',
        ]);

    $user = $request->user();

    // Resolve asset_id (either from input or by creating new asset)
    $assetId = $request->input('asset_id');

    if (!$assetId && $request->filled('asset_name')) {
        $asset = Asset::where('asset_name', $request->input('asset_name'))->first();

       if (!$asset) {
    $assetCode = $request->input('asset_code') ?: Str::upper(Str::random(8));
    while (Asset::where('asset_code', $assetCode)->exists()) {
        $assetCode = Str::upper(Str::random(8));
    }

    $asset = Asset::create([
        'asset_code'       => $assetCode,
        'asset_name'       => $request->input('asset_name'),
        'category'         => $request->input('category'),
        'acquisition_date' => $request->input('acquisition_date') ?: now()->toDateString(),
        'acquisition_cost' => $request->input('acquisition_cost') ?: 0.00,
        'status'           => $request->input('status') ?: 'Newly Acquired',
    ]);
} else {
    // If asset already exists, update category when provided in the request
    if ($request->filled('category') && $asset->category !== $request->input('category')) {
        $asset->category = $request->input('category');
        $asset->save();
    }
}

$assetId = $asset->id;
    }

    // Prepare data for AssetRequest
        $data = [
            'asset_id'     => $assetId,
            'user'         => $user->id,
            'request_type' => $validated['request_type'],
            'description'  => $validated['description'] ?? null,
            'status'       => 'Pending',
            'request_date' => now(),
        ];

    // Handle image upload
    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('requests', 'public');
        $data['image_path'] = $path;
    }

    AssetRequest::create($data);

    return back()->with('success', 'Request submitted successfully.');
    }
}