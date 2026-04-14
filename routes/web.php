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
    if ($user && in_array($user->role, ['AssetOfficer', 'Facilities'])) {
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

    // User asset index and show routes (separate from admin)
    Route::get('/user/assets', [\App\Http\Controllers\User\AssetsController::class, 'index'])->name('user.assets');

    Route::get('/user/assets/{id}', function ($id) {
        return view('user.asset_show', ['id' => $id]);
    })->name('user.assets.show');

    Route::get('/admin/pages/requests', [\App\Http\Controllers\Admin\RequestsController::class, 'index'])->name('admin.pages.requests');
    Route::get('/admin/pages/requests/{id}', [\App\Http\Controllers\Admin\RequestsController::class, 'show'])->name('admin.pages.requests.show');
    Route::post('/admin/pages/requests/{id}/approve', [\App\Http\Controllers\Admin\RequestsController::class, 'approve'])->name('admin.pages.requests.approve');
    Route::post('/admin/pages/requests/{id}/reject', [\App\Http\Controllers\Admin\RequestsController::class, 'reject'])->name('admin.pages.requests.reject');
    Route::get('/admin/pages/requests/{id}/edit', [\App\Http\Controllers\Admin\RequestsController::class, 'edit'])->name('admin.pages.requests.edit');
    Route::patch('/admin/pages/requests/{id}', [\App\Http\Controllers\Admin\RequestsController::class, 'update'])->name('admin.pages.requests.update');

    Route::get('/admin/pages/disposal', function () {
        return view('admin.pages.disposal');
    })->name('admin.pages.disposal');

    Route::get('/admin/pages/accountability', function () {
        return view('admin.pages.accountability');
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
        $requests = \App\Models\AssetRequest::where('user', $user->id)->latest()->paginate(10);
        $counts = [
            'total' => $requests->total(),
            'pending' => \App\Models\AssetRequest::where('user', $user->id)->where('status', 'Pending')->count(),
            'approved' => \App\Models\AssetRequest::where('user', $user->id)->where('status', 'Approved')->count(),
            'rejected' => \App\Models\AssetRequest::where('user', $user->id)->where('status', 'Rejected')->count(),
        ];
        return view('user.requests', compact('requests', 'counts'));
    })->name('user.requests');

    // Accept POST to create a new request (form submission with optional image)
    Route::post('/user/requests', [\App\Http\Controllers\User\RequestsController::class, 'store'])->middleware('auth')->name('user.requests.store');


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

