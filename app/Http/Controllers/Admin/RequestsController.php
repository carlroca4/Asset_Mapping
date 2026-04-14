<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RepairHistory;
use App\Models\ActivityLog;
use App\Models\AssetRequest;
use Illuminate\Http\Request;

Route::post('/admin/requests/{id}/approve-disposal', [AdminRequestsController::class, 'approveDisposalByAuditor'])
    ->name('admin.requests.approve_disposal');
    
class RequestsController extends Controller
{
    public function index()
    {
        $requests = AssetRequest::with('asset')->latest()->get();

        return view('admin.requests.index', compact('requests'));
        
    }

    public function approve($id)
    {
<<<<<<< HEAD
        $req = AssetRequest::with('asset')->findOrFail($id);

        $req->status = 'Approved';
        $req->approved_by = auth()->id();
        $req->approved_at = now();
        $req->save();

        if ($req->asset) {
            switch ($req->request_type) {
                case 'Repair':
                    $req->asset->status = 'for_repair';
                    break;

                case 'Disposal':
                case 'Pull Out':
                    $req->asset->status = 'for_disposal';
                    break;

                default:
                    $req->asset->status = 'active';
                    break;
            }

            $req->asset->save();
        }

        ActivityLog::create([
            'user_id' => auth()->id(),
            'asset_id' => $req->asset_id,
            'action' => 'request_approved',
            'description' => 'Approved '.$req->request_type.' request.',
            'meta' => [
                'request_id' => $req->id,
            ],
=======
        $req = AssetRequest::with('asset', 'requester')->findOrFail($id);

        // Determine or create asset
        $asset = $req->asset;
        if (! $asset) {
            // create a new asset based on request data
            $assetCode = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::random(8));
            while (\App\Models\Asset::where('asset_code', $assetCode)->exists()) {
                $assetCode = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::random(8));
            }

            $asset = \App\Models\Asset::create([
                'asset_code' => $assetCode,
                'asset_name' => $req->asset_name ?? ($req->purpose ?? 'Unknown'),
                'category' => $req->asset_category ?? ($req->type_of_request ?? null),
                'acquisition_date' => now()->toDateString(),
                'acquisition_cost' => 0.00,
                'status' => 'Active',
            ]);
        }

        // Assign accountability: mark existing accountabilities as not current
        \App\Models\AssetAccountability::where('asset_id', $asset->asset_id)->where('is_current', true)->update(['is_current' => false]);

        // Create accountability for the requester
        \App\Models\AssetAccountability::create([
            'asset_id' => $asset->asset_id,
            'user' => $req->user_id,
            'assign_date' => now(),
            'is_current' => true,
        ]);

        // Optionally, remove the request so it no longer appears
        $req->delete();

        return redirect()->route('admin.pages.requests')->with('success', 'Request approved and asset assigned.');
    }

    public function reject(Request $r, $id)
    {
        $req = AssetRequest::findOrFail($id);
        $req->status = 'Rejected';
        $req->save();
        return redirect()->route('admin.pages.requests.show', $id)->with('success', 'Request rejected.');
    }

    public function edit($id)
    {
        $request = AssetRequest::with(['asset', 'requester'])->findOrFail($id);
        return view('admin.pages.request_edit', ['request' => $request]);
    }

    public function update(Request $r, $id)
    {
        $req = AssetRequest::findOrFail($id);
        $validated = $r->validate([
            'status' => 'required|in:Pending,Approved,Rejected',
>>>>>>> bbe65b8387f61fce541b01728a3cad1c979fadce
        ]);

        return back()->with('success', 'Request approved.');
    }
    public function completeRepair(Request $request, $id)
{
    $validated = $request->validate([
        'repair_description' => 'required|string|max:1000',
        'repair_cost' => 'required|numeric|min:0',
        'result' => 'required|in:successful,failed',
        'technician_notes' => 'nullable|string|max:2000',
    ]);

    $req = AssetRequest::with('asset')->findOrFail($id);

    if ($req->request_type !== 'Repair') {
        return back()->with('error', 'This request is not a repair request.');
    }

    RepairHistory::create([
        'asset_id' => $req->asset_id,
        'request_id' => $req->id,
        'repair_description' => $validated['repair_description'],
        'repair_date' => now(),
        'repair_cost' => $validated['repair_cost'],
        'result' => $validated['result'],
        'recorded_by' => auth()->id(),
        'technician_notes' => $validated['technician_notes'] ?? null,
    ]);

    $req->status = 'Completed';
    $req->save();

    if ($req->asset) {
        $req->asset->status = $validated['result'] === 'successful'
            ? 'active'
            : 'for_disposal';

        $req->asset->save();
    }

    ActivityLog::create([
        'user_id' => auth()->id(),
        'asset_id' => $req->asset_id,
        'action' => 'repair_completed',
        'description' => 'Repair completed with result: '.$validated['result'],
        'meta' => [
            'request_id' => $req->id,
            'repair_cost' => $validated['repair_cost'],
        ],
    ]);

    return back()->with('success', 'Repair result recorded successfully.');
}

    public function reject($id)
    {
        $req = AssetRequest::findOrFail($id);

        $req->status = 'Rejected';
        $req->approved_by = auth()->id();
        $req->approved_at = now();
        $req->save();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'asset_id' => $req->asset_id,
            'action' => 'request_rejected',
            'description' => 'Rejected '.$req->request_type.' request.',
            'meta' => [
                'request_id' => $req->id,
            ],
        ]);
public function approveDisposalByAuditor($id)
{
    $req = AssetRequest::with('asset')->findOrFail($id);

    if (!in_array($req->request_type, ['Disposal', 'Pull Out'])) {
        return back()->with('error', 'This is not a disposal request.');
    }

    $req->status = 'Completed';
    $req->audited_by = auth()->id();
    $req->audited_at = now();
    $req->save();

    if ($req->asset) {
        $req->asset->status = 'disposed';
        $req->asset->save();
    }

    ActivityLog::create([
        'user_id' => auth()->id(),
        'asset_id' => $req->asset_id,
        'action' => 'disposal_approved',
        'description' => 'Auditor approved disposal request.',
        'meta' => [
            'request_id' => $req->id,
        ],
    ]);

    return back()->with('success', 'Disposal approved successfully.');
    }
}