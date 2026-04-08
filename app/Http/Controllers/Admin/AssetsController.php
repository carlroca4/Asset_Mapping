<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use Illuminate\Http\Request;

class AssetsController extends Controller
{
    public function index(Request $request)
    {
        $query = Asset::with(['accountabilities', 'requests']);

        // show only assets that have at least one approved request
        $query->whereHas('requests', function ($q) {
            $q->where('status', 'Approved');
        });

        if ($search = $request->input('q')) {
            $query->where(function ($q2) use ($search) {
                $q2->where('asset_name', 'like', "%{$search}%")
                   ->orWhere('asset_code', 'like', "%{$search}%");
            });
        }

        $assets = $query->paginate(15)->withQueryString();

        $counts = [
            'total' => Asset::count(),
            'active' => Asset::where('status', 'Active')->count(),
            'for_repair' => Asset::where('status', 'For Repair')->count(),
            'disposed' => Asset::where('status', 'For Disposal')->count(),
        ];

        return view('admin.pages.assets', compact('assets', 'counts'));
    }

    public function show($id)
    {
        $asset = Asset::with(['accountabilities', 'requests'])->findOrFail($id);
        return view('admin.pages.asset_show', ['asset' => $asset]);
    }
}
