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
}
