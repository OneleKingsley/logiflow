<?php

use App\Http\Controllers\CompanyRequestController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/track', [TrackingController::class, 'show'])->name('track');

Route::get('/request-access', [CompanyRequestController::class, 'create'])->name('request-access.create');
Route::post('/request-access', [CompanyRequestController::class, 'store'])->name('request-access.store');

Route::middleware('auth')->get('/dashboard', function (Request $request) {
    /** @var \App\Models\User $user */
    $user = $request->user();

    return match ($user->role) {
        'platform_admin' => redirect()->route('admin.dashboard'),
        'rider'          => redirect()->route('rider.today'),
        default          => redirect()->route('app.dashboard'),
    };
})->name('dashboard');

require __DIR__.'/auth.php';