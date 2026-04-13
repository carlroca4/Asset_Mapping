<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssetRequest;
use Illuminate\Http\Request;

class RequestsController extends Controller
{
    public function index(Request $request)
    {
        $query = AssetRequest::with(['asset', 'requester']);

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where('description', 'like', "%{$q}%")
                  ->orWhereHas('asset', function ($q2) use ($q) {
                      $q2->where('name', 'like', "%{$q}%");
                  });
        }

        $requests = $query->latest()->paginate(15)->withQueryString();

        $counts = [
            'total' => AssetRequest::count(),
            'pending' => AssetRequest::where('status', 'Pending')->count(),
            'approved' => AssetRequest::where('status', 'Approved')->count(),
            'rejected' => AssetRequest::where('status', 'Rejected')->count(),
        ];

        return view('admin.pages.requests', compact('requests', 'counts'));
    }

    public function show($id)
    {
        $request = AssetRequest::with(['asset', 'requester'])->findOrFail($id);
        return view('admin.pages.request_show', ['request' => $request]);
    }

    public function approve(Request $r, $id)
    {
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
        ]);

        $req->status = $validated['status'];
        $req->save();

        return redirect()->route('admin.pages.requests.show', $id)->with('success', 'Request updated.');
    }
}
