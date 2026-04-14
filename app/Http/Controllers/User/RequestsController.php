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

                while (Asset::where('asset_code', $assetCode)->exists()) {
                    $assetCode = Str::upper(Str::random(8));
                }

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
        }

        $data = [
            'asset_id'     => $assetId,
            'user'         => $user->id,
            'request_type' => $validated['request_type'],
            'description'  => $validated['description'] ?? null,
            'status'       => 'Pending',
            'request_date' => now(),
        ];

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('requests', 'public');
            $data['image_path'] = $path;
        }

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
    }
}