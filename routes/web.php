<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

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

    // Unit Head dashboard
    Route::get('/unit-head-dashboard', function () {
        return view('unit_head.unit_head_dashboard');
    })->name('unit_head_dashboard');
});

require __DIR__.'/auth.php';

