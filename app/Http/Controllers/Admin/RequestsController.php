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
        $req = AssetRequest::with('asset')->findOrFail($id);
        $req->status = 'Approved';
        $req->approved_by = auth()->id();
        $req->save();

        $asset = $req->asset;
        if ($asset) {
            switch ($req->request_type) {
                case 'Repair':
                    $asset->status = 'For Repair';
                    break;
                case 'Disposal':
                    $asset->status = 'For Disposal';
                    break;
                case 'Pull Out':
                    $asset->status = 'For Pull Out';
                    break;
                default:
                    $asset->status = 'Active';
            }
            $asset->save();
        }

        return redirect()->route('admin.pages.requests.show', $id)->with('success', 'Request approved.');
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
