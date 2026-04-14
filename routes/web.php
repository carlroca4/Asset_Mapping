<?php

use App\Models\Asset;
use Illuminate\Http\Request;

use App\Models\AssetRequest;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\RequestsController as AdminRequestsController;
use App\Http\Controllers\User\RequestsController as UserRequestsController;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/user/barcodes', function (Request $request) {
    $assets = Asset::latest()->get();
    return view('user.barcode', compact('assets'));
})->middleware('auth')->name('barcode.labels');

Route::get('/user/barcodes/print/single/{asset}', function (Asset $asset, Request $request) {
    $assets = collect([$asset]);
    $size = $request->get('size', '3x1.5');
    return view('user.barcode-print', compact('assets', 'size'));
})->middleware('auth')->name('barcode.single.print');

Route::get('/user/barcodes/print/bulk', function (Request $request) {
    $ids = $request->get('ids', []);
    $size = $request->get('size', '3x1.5');

    $assets = empty($ids)
        ? Asset::latest()->get()
        : Asset::whereIn('id', $ids)->get();

    return view('user.barcode-print', compact('assets', 'size'));
})->middleware('auth')->name('barcode.bulk.print');


Route::get('/assets/search/code/{code}', function ($code, Request $request) {
    $asset = Asset::where('barcode_value', $code)
        ->orWhere('asset_code', $code)
        ->firstOrFail();

    return view('user.barcode-search-result', compact('asset'));
})->middleware('auth')->name('assets.search.code');

Route::get('/user/qr', function (Request $request) {
    $assets = Asset::latest()->get();
    return view('user.qr', compact('assets'));
})->middleware('auth')->name('qr.scanner');

Route::get('/scan/{qr}', function ($qr) {
    $asset = Asset::where('qr_code_value', $qr)->firstOrFail();
    return view('user.qr-result', compact('asset'));
})->middleware('auth')->name('assets.scan');
Route::get('/admin-dashboard', [DashboardController::class, 'index'])->name('admin_dashboard');
Route::post('/user/requests', [UserRequestsController::class, 'store'])->name('user.requests.store');

Route::get('/admin/requests', [AdminRequestsController::class, 'index'])->name('admin.requests.index');
Route::post('/admin/requests/{id}/approve', [AdminRequestsController::class, 'approve'])->name('admin.requests.approve');
Route::post('/admin/requests/{id}/approve-disposal', [AdminRequestsController::class, 'approveDisposalByAuditor'])->name('admin.requests.approve_disposal');
Route::post('/admin/requests/{id}/reject', [AdminRequestsController::class, 'reject'])->name('admin.requests.reject');
Route::post('/admin/requests/{id}/complete-repair', [AdminRequestsController::class, 'completeRepair'])
    ->name('admin.requests.complete_repair');
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user && ($user->role === 'AssetOfficer' || $user->department === 'Facilities')) {
        return redirect()->route('admin_dashboard');
    }
    return redirect()->route('unit_head_dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Admin dashboard
    Route::get('/admin-dashboard', function () {
        return view('admin.admin_dashboard');
    })->name('admin_dashboard');

    // Placeholder admin pages for sidebar links
    Route::get('/admin/pages/dashboard', function () {
        return view('admin.pages.dashboard');
    })->name('admin.pages.dashboard');

    Route::get('/admin/pages/assets', [\App\Http\Controllers\Admin\AssetsController::class, 'index'])->name('admin.pages.assets');

    // Admin asset show (individual asset page)
    Route::get('/admin/pages/assets/{id}', [\App\Http\Controllers\Admin\AssetsController::class, 'show'])->name('admin.pages.assets.show');
    Route::get('/admin/pages/assets/{id}/edit', [\App\Http\Controllers\Admin\AssetsController::class, 'edit'])->name('admin.pages.assets.edit');
    Route::patch('/admin/pages/assets/{id}', [\App\Http\Controllers\Admin\AssetsController::class, 'update'])->name('admin.pages.assets.update');

    // User asset index and show routes (separate from admin)
    Route::get('/user/assets', [\App\Http\Controllers\User\AssetsController::class, 'index'])->name('user.assets');

    Route::get('/user/assets/{id}', function ($id) {
        $asset = \App\Models\Asset::with(['accountabilities.userObj', 'latestLocation.location'])->where('asset_id', $id)->firstOrFail();
        return view('user.asset_show', ['asset' => $asset]);
    })->name('user.assets.show');

    Route::get('/admin/pages/requests', [\App\Http\Controllers\Admin\RequestsController::class, 'index'])->name('admin.pages.requests');
    Route::get('/admin/pages/requests/{id}', [\App\Http\Controllers\Admin\RequestsController::class, 'show'])->name('admin.pages.requests.show');
    Route::post('/admin/pages/requests/{id}/approve', [\App\Http\Controllers\Admin\RequestsController::class, 'approve'])->name('admin.pages.requests.approve');
    Route::post('/admin/pages/requests/{id}/reject', [\App\Http\Controllers\Admin\RequestsController::class, 'reject'])->name('admin.pages.requests.reject');
    Route::get('/admin/pages/requests/{id}/edit', [\App\Http\Controllers\Admin\RequestsController::class, 'edit'])->name('admin.pages.requests.edit');
    Route::patch('/admin/pages/requests/{id}', [\App\Http\Controllers\Admin\RequestsController::class, 'update'])->name('admin.pages.requests.update');

    Route::get('/admin/pages/disposal', function () {
        // Fetch reports that represent disposals (including Pull Out mapped to Disposal)
        $reports = \App\Models\Report::where('status', 'Disposal')->with('user')->latest()->get();

        $disposals = $reports->map(function ($r) {
            $assetId = $r->notes['asset_id'] ?? null;
            $asset = $assetId ? \App\Models\Asset::where('asset_id', $assetId)->first() : null;

            return (object) [
                'disposal_id' => 'DSP-' . date('Y') . '-' . str_pad($r->reports_id, 4, '0', STR_PAD_LEFT),
                'asset_name' => $asset?->asset_name ?? '—',
                'category' => $asset?->category ?? '—',
                'department' => $r->user?->department ?? ($asset?->unit_heads_id ?? '—'),
                'disposed_by' => $r->user ? trim(($r->user->first_name ?? '') . ' ' . ($r->user->last_name ?? '')) : '—',
                'reason' => $r->description ?? ($r->notes['type'] ?? '—'),
                'date' => $r->created_at ? $r->created_at->format('M d, Y') : '—',
                'status' => 'Pending',
                'raw' => $r,
            ];
        });

        return view('admin.pages.disposal', compact('disposals'));
    })->name('admin.pages.disposal');

    Route::get('/admin/pages/accountability', function () {
        $counts = [];
        $counts['total_assigned'] = \App\Models\AssetAccountability::count();
        $counts['unassigned'] = \App\Models\Asset::whereDoesntHave('accountabilities')->count();

        // Build per-department overview (exclude Facilities)
        $departments = \App\Models\User::whereNotNull('department')->where('department', '<>', 'Facilities')->distinct()->pluck('department');

        $departmentCards = []; // each: ['name','head','total','active','for_repair','pulled_out']
        foreach ($departments as $dept) {
            // total distinct assets with current accountability in this department
            $total = \App\Models\AssetAccountability::where('is_current', 1)
                ->whereHas('userObj', function ($q) use ($dept) { $q->where('department', $dept); })
                ->distinct('asset_id')->count('asset_id');

            $active = \App\Models\Asset::where('status', 'Active')
                ->whereHas('accountabilities', function ($q) use ($dept) { $q->where('is_current', 1)->whereHas('userObj', function ($u) use ($dept) { $u->where('department', $dept); }); })
                ->count();

            $forRepair = \App\Models\Asset::where('status', 'For Repair')
                ->whereHas('accountabilities', function ($q) use ($dept) { $q->where('is_current', 1)->whereHas('userObj', function ($u) use ($dept) { $u->where('department', $dept); }); })
                ->count();

            $pulledOut = \App\Models\Asset::where('status', 'Pulled Out')
                ->whereHas('accountabilities', function ($q) use ($dept) { $q->where('is_current', 1)->whereHas('userObj', function ($u) use ($dept) { $u->where('department', $dept); }); })
                ->count();

            // find a head for display: prefer role 'UnitHead', else first user in dept
            $head = \App\Models\User::where('department', $dept)->where('role', 'UnitHead')->first();
            if (! $head) {
                $head = \App\Models\User::where('department', $dept)->first();
            }

            $departmentCards[] = [
                'name' => $dept,
                'head' => $head ? ($head->first_name . ' ' . $head->last_name) : '—',
                'total' => $total,
                'active' => $active,
                'for_repair' => $forRepair,
                'pulled_out' => $pulledOut,
            ];
        }

        $accountabilities = \App\Models\AssetAccountability::with(['asset','userObj'])->latest()->paginate(15);

        return view('admin.pages.accountability', compact('counts', 'accountabilities', 'departmentCards'));
    })->name('admin.pages.accountability');

    Route::get('/admin/pages/logs', function () {
        return view('admin.pages.logs');
    })->name('admin.pages.logs');

    Route::get('/admin/pages/qr', function () {
        // renamed admin QR view to avoid collision with user scanner view
        return view('admin.pages.unit_head_qr');
    })->name('admin.pages.qr');

    Route::get('/admin/pages/settings', function () {
        return view('admin.pages.settings');
    })->name('admin.pages.settings');

    // Unit Head dashboard
    Route::get('/unit-head-dashboard', function () {
        return view('unit_head.unit_head_dashboard');
    })->name('unit_head_dashboard');
});

require __DIR__.'/auth.php';


    // Unit Head QR scanner UI
    Route::get('/unit-head/qr', function () {
        return view('unit_head.qr_scanner');
    })->name('unit_head.qr');

    // User requests dashboard (card-style)
    Route::get('/user/requests', function () {
        $user = auth()->user();
            // Fetch via the authenticated user's relation to ensure correct linkage
            $requests = $user->assetRequests()->latest()->paginate(10);
            $counts = [
                'total' => $user->assetRequests()->count(),
                'pending' => $user->assetRequests()->where('status', 'Pending')->count(),
                'approved' => $user->assetRequests()->where('status', 'Approved')->count(),
                'rejected' => $user->assetRequests()->where('status', 'Rejected')->count(),
            ];
        return view('user.requests', compact('requests', 'counts'));
    })->name('user.requests');

    // Accept POST to create a new request (form submission with optional image)
    Route::post('/user/requests', [\App\Http\Controllers\User\RequestsController::class, 'store'])->middleware('auth')->name('user.requests.store');

    // Show a single user request
    Route::get('/user/requests/{id}', [\App\Http\Controllers\User\RequestsController::class, 'show'])->middleware('auth')->name('requests.show');

    // User report form for an asset (form UI)
    Route::get('/user/assets/{id}/report', function ($id) {
        $asset = \App\Models\Asset::with(['accountabilities.userObj','latestLocation.location'])->where('asset_id', $id)->firstOrFail();
        return view('user.report_form', ['asset' => $asset]);
    })->middleware('auth')->name('user.assets.report');

    // Submit user report for an asset
    Route::post('/user/assets/{id}/report', [\App\Http\Controllers\User\ReportsController::class, 'store'])->middleware('auth')->name('user.reports.store');


// User QR scanner (user)
Route::get('/user/qr', function () {
    $assets = Asset::latest()->get();
    return view('user.qr', compact('assets'));
})->name('qr.scanner');



// Added routes: admin assets controller (overrides placeholder closures)
Route::middleware('auth')->group(function () {
    Route::get('/admin/pages/assets', [\App\Http\Controllers\Admin\AssetsController::class, 'index'])->name('admin.pages.assets');
    Route::get('/admin/pages/assets/{id}', [\App\Http\Controllers\Admin\AssetsController::class, 'show'])->name('admin.pages.assets.show');
});

