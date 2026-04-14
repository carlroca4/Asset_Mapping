<?php

namespace App\Http\Controllers\User;


use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Http\Controllers\User\QrController;

Route::get('/user/qr', [QrController::class, 'index'])->middleware('auth')->name('qr.scanner');
Route::get('/scan/{qr}', [QrController::class, 'show'])->middleware('auth')->name('assets.scan');

class QrController extends Controller
{
    public function index()
  {
    $assets = \App\Models\Asset::latest()->get();
    return view('user.qr', compact('assets'));
}

    public function show($qr)
    {
        $asset = Asset::where('qr_code_value', $qr)->firstOrFail();
        return view('user.qr-result', compact('asset'));
    }
}