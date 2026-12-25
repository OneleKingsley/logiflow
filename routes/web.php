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
Route::middleware(['auth', 'verified', 'tenant-context'])->group(function () {
    // Single dashboard entry point; redirects centrally by role + approval status.
    Route::get('/dashboard', function (Request $request) {
        $user = $request->user();

        if ($user?->role === 'platform_admin') {
            return redirect()->route('admin.dashboard');
        }

        if (in_array($user?->role, ['company_owner', 'dispatcher', 'company_user'], true)) {
            if (! $user->company || ($user->company->status ?? null) !== 'active') {
                return redirect()->route('company.approval.pending');
            }

            return view('company.dashboard');
        }

        return match ($user?->role) {
            'rider' => Route::has('rider.today')
                ? redirect()->route('rider.today')
                : redirect()->route('app.dashboard'),
            default => redirect()->route('app.dashboard'),
        };
    })->name('dashboard');

    Route::get('/app', function (Request $request) {
        $user = $request->user();

        if ($user?->role === 'platform_admin') {
            return redirect()->route('admin.dashboard');
        }

        if (in_array($user?->role, ['company_owner', 'dispatcher', 'company_user'], true)) {
            if (! $user->company || ($user->company->status ?? null) !== 'active') {
                return redirect()->route('company.approval.pending');
            }
        }

        return view('company.dashboard');
    })->name('app.dashboard');

    Route::get('/profile', function (Request $request) {
        return $request->user()?->role === 'platform_admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('app.dashboard');
    })->name('profile.edit');

    // Pending/rejected company approval status page.
    Route::get('/company/approval', function () {
        abort_unless(auth()->check(), 403);

        $user = auth()->user();

        $approved = $user->company && ($user->company->status ?? null) === 'active';

        return view('company.approval', [
            'user' => $user,
            'approved' => (bool) $approved,
        ]);
    })->name('company.approval.pending');

    // Platform Admin routes (match layouts/admin.blade.php)
    Route::middleware('role:platform_admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
            Route::get('/companies', [AdminDashboardController::class, 'companies'])->name('companies.index');
            Route::get('/requests', [AdminDashboardController::class, 'requests'])->name('requests.index');
            Route::post('/requests/{requestId}/approve', [AdminDashboardController::class, 'approveRequest'])->name('requests.approve');
            Route::post('/requests/{requestId}/reject', [AdminDashboardController::class, 'rejectRequest'])->name('requests.reject');
            Route::get('/plans', [AdminDashboardController::class, 'plans'])->name('plans.index');
            Route::post('/plans', [AdminDashboardController::class, 'storePlan'])->name('plans.store');
            Route::patch('/plans/{planId}/toggle', [AdminDashboardController::class, 'togglePlan'])->name('plans.toggle');

    // Plan CRUD routes
    Route::get('/admin/plans', [AdminDashboardController::class, 'plans'])->name('plans.index');
    Route::post('/admin/plans', [AdminDashboardController::class, 'storePlan'])->name('plans.store');
    Route::patch('/admin/plans/{planId}', [AdminDashboardController::class, 'updatePlan'])->name('plans.update');
            Route::get('/notifications', [AdminDashboardController::class, 'notifications'])->name('notifications.index');
            Route::get('/audit', [AdminDashboardController::class, 'audit'])->name('audit.index');
        });
});

require __DIR__.'/auth.php';