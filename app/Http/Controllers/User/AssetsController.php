<?php declare(strict_types=1);

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use Illuminate\Http\Request;

class AssetsController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();

        $query = Asset::query()
            ->with(['accountabilities' => function ($q) use ($userId) {
                $q->where('user', $userId)->where('is_current', true);
            }])
            ->whereHas('accountabilities', function ($q) use ($userId) {
                $q->where('user', $userId)->where('is_current', true);
            });

        if ($search = $request->input('q')) {
            $query->where(function ($q2) use ($search) {
                $q2->where('asset_name', 'like', "%{$search}%")
                   ->orWhere('asset_code', 'like', "%{$search}%");
            });
        }

        $assets = $query->paginate(9)->withQueryString();

        return view('user.assets', compact('assets'));
    }
}
