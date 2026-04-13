<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\Asset;
use App\Models\Report;
use App\Models\AssetAccountability;

class ReportsController extends Controller
{
    public function store(Request $request, $id)
    {
        $asset = Asset::where('asset_id', $id)->firstOrFail();

        $data = $request->validate([
            'type' => ['required', 'in:Repair,Maintenance,Transfer,Pull Out,Disposal,Lost'],
            'description' => 'required|string',
            'images.*' => 'nullable|image|max:10240',
        ]);

        $saved = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('reports', 'public');
                $saved[] = $path;
            }
        }

        // determine normalized status for reports table
        $type = $data['type'];
        $statusMap = [
            'Repair' => 'Repair',
            'Maintenance' => 'Maintenance',
            'Transfer' => 'Transfer',
            'Pull Out' => 'Disposal',
            'Disposal' => 'Disposal',
            'Lost' => 'Disposal',
        ];
        $status = $statusMap[$type] ?? 'Repair';

        // create a Report record
        $report = Report::create([
            'maintenance_id' => null,
            'repair_id' => null,
            'user_id' => $request->user()->id,
            'description' => $data['description'],
            'status' => $status,
            'notes' => [
                'images' => $saved,
                'asset_id' => $asset->asset_id,
                'type' => $type,
            ],
        ]);

        // mark any current accountability entries for this asset as not current
        AssetAccountability::where('asset_id', $asset->asset_id)->where('is_current', 1)->update(['is_current' => 0]);

        // clear the asset's assigned user so it no longer appears in user's assets
        $asset->user_id = null;
        $asset->save();

        Log::info('Asset report saved', ['report_id' => $report->reports_id, 'asset_id' => $asset->asset_id]);

        return redirect()->route('user.assets.show', $asset->asset_id)->with('success', 'Report submitted and asset unassigned.');
    }
}
