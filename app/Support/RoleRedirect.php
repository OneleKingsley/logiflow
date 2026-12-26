<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Route;

/**
 * Central post-login redirect policy based on user role and company approval
 * status. Keeps a single /login entry point while routing to the right
 * destination per role.
 */
final class RoleRedirect
{
    /**
     * Determine the URL a user should land on after logging in.
     */
    public static function destinationFor(?User $user): string
    {
        if (! $user) {
            return route('login');
        }

        // Super admins always go to the admin console.
        if ($user->role === 'super_admin') {
            return Route::has('admin.dashboard') ? route('admin.dashboard') : '/admin';
        }

        // Riders get their dispatch board when available.
        if ($user->role === 'rider') {
            return Route::has('rider.today') ? route('rider.today') : route('app.dashboard');
        }

        // Company users: only approved companies get a dashboard.
        if (in_array($user->role, ['admin', 'staff'], true)) {
            if ($user->company && ($user->company->status ?? null) === 'active') {
                return route('app.dashboard');
            }

            return Route::has('company.approval.pending') ? route('company.approval.pending') : route('app.dashboard');
        }

        // Fallback: standard users land on the generic app dashboard.
        return route('app.dashboard');
    }
}
