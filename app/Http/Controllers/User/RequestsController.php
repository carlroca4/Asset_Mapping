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
            'create_asset_id'     => 'nullable|integer|exists:assets,asset_id',
            'asset_name'          => 'nullable|string|max:255',
            'asset_category'      => 'nullable|string|max:255',
            'sap_pr_description'  => 'nullable|string',
            'nature_of_request'   => 'nullable|in:Item,Service',
            'item_type'           => 'nullable|in:New item,Exist_item,Seasonal/One Off',
            'type_of_request'     => 'nullable|in:CAPEX,Project Expenditure,Inventory Item,Others,ORG Supplies',
            'purpose'             => 'nullable|string',
            'special_instruction' => 'nullable|string',
            'date_requested'      => 'nullable|date',
            'date_needed'         => 'nullable|date',
            'pr_number'           => 'nullable|string|max:50',
            'charge_to'           => 'nullable|string|max:255',
            'image'               => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        $user = $request->user();

        $assetId = $request->input('create_asset_id');

        if (!$assetId && $request->filled('asset_name')) {
            $asset = Asset::where('asset_name', $request->input('asset_name'))->first();

            if (!$asset) {
                $assetCode = Str::upper(Str::random(8));

                while (Asset::where('asset_code', $assetCode)->exists()) {
                    $assetCode = Str::upper(Str::random(8));
                }

                $asset = Asset::create([
                    'asset_code'       => $assetCode,
                    'asset_name'       => $request->input('asset_name'),
                    'category'         => $request->input('asset_category') ?? 'Low value Asset',
                    'acquisition_date' => $request->input('acquisition_date') ?: now()->toDateString(),
                    'acquisition_cost' => $request->input('acquisition_cost') ?: 0.00,
                    'status'           => $request->input('status') ?: 'Active',
                ]);

                ActivityLog::create([
                    'user_id'     => auth()->id(),
                    'asset_id'    => $asset->asset_id,
                    'action'      => 'asset_created',
                    'description' => 'New asset was registered.',
                ]);
            } else {
                if ($request->filled('asset_category') && $asset->category !== $request->input('asset_category')) {
                    $asset->category = $request->input('asset_category');
                    $asset->save();
                }
            }

            $assetId = $asset->asset_id;
        }

        $data = [
            'create_asset_id'     => $assetId,
            'user_id'             => $user->id,
            'sap_pr_description'  => $validated['sap_pr_description'] ?? null,
            'nature_of_request'   => $validated['nature_of_request'] ?? null,
            'item_type'           => $validated['item_type'] ?? null,
            'type_of_request'     => $validated['type_of_request'] ?? null,
            'purpose'             => $validated['purpose'] ?? null,
            'special_instruction' => $validated['special_instruction'] ?? null,
            'date_requested'      => $validated['date_requested'] ?? null,
            'date_needed'         => $validated['date_needed'] ?? null,
            'pr_number'           => $validated['pr_number'] ?? null,
            'charge_to'           => $validated['charge_to'] ?? null,
            'created_at'          => now(),
        ];

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('requests', 'public');
            $data['image_path'] = $path;
        }

        $createdRequest = AssetRequest::create($data);

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'asset_id'    => $assetId,
            'action'      => 'request_submitted',
            'description' => 'User submitted a request.',
            'meta'        => [
                'request_id' => $createdRequest->id,
            ],
        ]);

        return back()->with('success', 'Request submitted successfully.');
    }

    public function show($id)
    {
        $requestModel = AssetRequest::with(['asset', 'requester'])->findOrFail($id);

        $user = auth()->user();
        if ($user->id !== $requestModel->user_id) {
            abort(403);
        }

        return view('user.request_show', ['request' => $requestModel]);
    }
}