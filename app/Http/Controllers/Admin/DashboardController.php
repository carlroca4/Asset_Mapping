<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\AssetRequest;
use App\Models\ActivityLog;

class DashboardController extends Controller
{
    public function index()
    {
        $counts = [
            'total_assets' => Asset::count(),
            'newly_acquired' => Asset::where('status', 'newly_acquired')->count(),
            'active' => Asset::where('status', 'active')->count(),
            'for_repair' => Asset::where('status', 'for_repair')->count(),
            'for_disposal' => Asset::where('status', 'for_disposal')->count(),
            'disposed' => Asset::where('status', 'disposed')->count(),
            'pending_requests' => AssetRequest::where('status', 'Pending')->count(),
            'approved_requests' => AssetRequest::where('status', 'Approved')->count(),
            'completed_requests' => AssetRequest::where('status', 'Completed')->count(),
        ];

        $recentActivities = ActivityLog::latest()->take(10)->get();

        return view('admin.admin_dashboard', compact('counts', 'recentActivities'));
    }
}