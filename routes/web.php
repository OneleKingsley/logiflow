<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\CompanyRequestController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TrackingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/track', [TrackingController::class, 'show'])->name('track');

Route::get('/request-access', [CompanyRequestController::class, 'create'])->name('request-access.create');
Route::post('/request-access', [CompanyRequestController::class, 'store'])->name('request-access.store');

// Authenticated entrypoints
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', fn (Request $request) => $request->user()?->role === 'platform_admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('app.dashboard')
    )->name('dashboard');

    Route::get('/app', fn (Request $request) => $request->user()?->role === 'platform_admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('app.dashboard')
    )->name('app.dashboard');

    Route::get('/admin', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/profile', fn (Request $request) => $request->user()?->role === 'platform_admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('app.dashboard')
    )->name('profile.edit');
});

require __DIR__.'/auth.php';