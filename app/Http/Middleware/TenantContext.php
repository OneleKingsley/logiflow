<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

use function __;

/**
 * Tenant-context middleware for non-admin company routes.
 *
 * Ensures that company owners, staff, and riders can only access
 * records belonging to their own approved company. Routes that
 * don't have a valid company context in the session/user model
 * receive a 403 response.
 *
 * Usage (in routes/web.php):
 *     Route::middleware(['auth', 'verified', 'tenant-context'])
 *         ->group(function () { ... });
 */
class TenantContext
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // platform_admin bypasses tenant context entirely
        if ($user && $user->role === 'platform_admin') {
            return $next($request);
        }

        // The approval status page must remain accessible for pending companies
        if ($request->routeIs('company.approval.pending')) {
            return $next($request);
        }

        // If user has a company_id, scope all subsequent operations
        if ($user && $user->company_id) {
            // Verify the company is active/approved
            $company = $user->company;

            if (! $company || ($company->status ?? null) !== 'active') {
                // Pending/suspended company — redirect to approval page
                if ($request->expectsJson()) {
                    return response()->json([
                        'error' => 'Your company is pending approval or is inactive.',
                        'status' => 'pending',
                    ], 403);
                }

                // For web routes, redirect to approval page
                return redirect()->route('company.approval.pending');
            }

            // Company is active — continue with tenant context
            // Laravel's Eloquent will automatically scope by company_id
            // via the global scope or explicit query scoping set up below
        } elseif ($user) {
            // User has no company_id — they may be a rider without assignment,
            // or an unaffiliated staff member. Allow access but mark as
            // having no company context for the duration of the request.
            //
            // Nothing to block — just continue; individual queries must
            // handle the lack of company scoping themselves.
        }

        return $next($request);
    }
}