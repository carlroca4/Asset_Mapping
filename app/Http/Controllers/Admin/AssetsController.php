<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\User;
use App\Models\Location;
use App\Models\AssetAccountability;
use App\Models\AssetLocation;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AssetsController extends Controller
{
    public function index(Request $request)
    {
        $query = Asset::with(['accountabilities.userObj', 'requests', 'latestLocation.location']);

        // Build department cards (overview per department)
        $departments = User::whereNotNull('department')->where('department','<>','Facilities')->distinct()->pluck('department');

        $departmentCards = [];
        foreach ($departments as $dept) {
            $total = AssetAccountability::where('is_current', 1)
                ->whereHas('userObj', function ($q) use ($dept) { $q->where('department', $dept); })
                ->distinct('asset_id')->count('asset_id');

            $active = Asset::where('status', 'Active')
                ->whereHas('accountabilities', function ($q) use ($dept) { $q->where('is_current', 1)->whereHas('userObj', function ($u) use ($dept) { $u->where('department', $dept); }); })
                ->count();

            $forRepair = Asset::where('status', 'For Repair')
                ->whereHas('accountabilities', function ($q) use ($dept) { $q->where('is_current', 1)->whereHas('userObj', function ($u) use ($dept) { $u->where('department', $dept); }); })
                ->count();

            $pulledOut = Asset::where('status', 'Pulled Out')
                ->whereHas('accountabilities', function ($q) use ($dept) { $q->where('is_current', 1)->whereHas('userObj', function ($u) use ($dept) { $u->where('department', $dept); }); })
                ->count();

            $disposed = Asset::where('status', 'For Disposal')
                ->whereHas('accountabilities', function ($q) use ($dept) { $q->where('is_current', 1)->whereHas('userObj', function ($u) use ($dept) { $u->where('department', $dept); }); })
                ->count();

            $head = User::where('department', $dept)->where('role', 'UnitHead')->first();
            if (! $head) {
                $head = User::where('department', $dept)->first();
            }

            $departmentCards[] = [
                'name' => $dept,
                'head' => $head ? ($head->first_name . ' ' . $head->last_name) : '—',
                'total' => $total,
                'active' => $active,
                'for_repair' => $forRepair,
                'pulled_out' => $pulledOut,
                'disposed' => $disposed,
            ];
        }

        // show all assets (previously filtered to only assets with approved requests)

        if ($search = $request->input('q')) {
            $query->where(function ($q2) use ($search) {
                $q2->where('asset_name', 'like', "%{$search}%")
                   ->orWhere('asset_code', 'like', "%{$search}%");
            });
        }

        // Optional department filter — only apply when explicitly requesting to view assets
        $showAssets = $request->input('view') === 'assets';
        if ($showAssets && ($deptFilter = $request->input('department'))) {
            // Filter assets that currently have accountability in that department
            $query->whereHas('accountabilities', function ($q) use ($deptFilter) {
                $q->where('is_current', 1)->whereHas('userObj', function ($u) use ($deptFilter) { $u->where('department', $deptFilter); });
            });
        }

        $assets = $query->paginate(15)->withQueryString();

        $counts = [
            'total' => Asset::count(),
            'active' => Asset::where('status', 'Active')->count(),
            'for_repair' => Asset::where('status', 'For Repair')->count(),
            'disposed' => Asset::where('status', 'For Disposal')->count(),
        ];

        return view('admin.pages.assets', compact('assets', 'counts', 'departmentCards', 'showAssets'));
    }

    public function show($id)
    {
        $asset = Asset::with(['accountabilities', 'requests'])->findOrFail($id);

        // load the current accountability (if any) along with the user who is accountable
        $currentAccountability = $asset->accountabilities()->where('is_current', 1)->with('userObj')->first();
        $currentUser = $currentAccountability ? $currentAccountability->userObj : null;

        return view('admin.pages.asset_show', compact('asset', 'currentAccountability', 'currentUser'));
    }

    /**
     * Show the edit form for an asset (allow changing accountable user and location).
     */
    public function edit($id)
    {
        $asset = Asset::with(['accountabilities.userObj', 'latestLocation.location'])->findOrFail($id);

        $currentAccountability = $asset->accountabilities()->where('is_current', 1)->with('userObj')->first();
        $currentUser = $currentAccountability ? $currentAccountability->userObj : null;

        $users = User::orderBy('first_name')->get();
        $locations = Location::orderBy('building')->orderBy('floor')->get();

        return view('admin.pages.asset_edit', compact('asset', 'currentAccountability', 'currentUser', 'users', 'locations'));
    }

    /**
     * Update accountability head and current location for an asset.
     */
    public function update(Request $request, $id)
    {
        $asset = Asset::findOrFail($id);

        $data = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'location_id' => ['nullable', 'exists:locations,id'],
        ]);

        DB::transaction(function () use ($asset, $data) {
            // Update accountability
            if (!empty($data['user_id'])) {
                // mark previous accountabilities non-current
                AssetAccountability::where('asset_id', $asset->asset_id)->where('is_current', 1)->update(['is_current' => 0]);

                AssetAccountability::create([
                    'asset_id' => $asset->asset_id,
                    'user' => $data['user_id'],
                    'assign_date' => Carbon::now(),
                    'is_current' => 1,
                ]);

                // also update asset.user_id for quick reference
                $asset->user_id = $data['user_id'];
                $asset->save();
            }

            // Update location
            if (!empty($data['location_id'])) {
                AssetLocation::where('asset_id', $asset->asset_id)->where('is_current', 1)->update(['is_current' => 0]);

                AssetLocation::create([
                    'asset_id' => $asset->asset_id,
                    'location_id' => $data['location_id'],
                    'assign_date' => Carbon::now(),
                    'is_current' => 1,
                ]);
            }
        });

        return redirect()->route('admin.pages.assets.show', $asset->asset_id)->with('success', 'Asset accountability and location updated.');
    }
}
