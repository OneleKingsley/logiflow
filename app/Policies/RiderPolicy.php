<?php

namespace App\Policies;

use App\Models\Rider;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Policy for Rider model - enforces rider assignment isolation.
 *
 * Rules:
 * - super_admin can access all riders.
 * - admin can access riders in their own company.
 * - staff can access riders in their own company.
 * - riders can only access their own record.
 */
class RiderPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view the given rider.
     *
     * @param  \App\Models\User  $authenticatedUser
     * @param  \App\Models\Rider  $rider
     * @return mixed
     */
    public function view(User $authenticatedUser, Rider $rider)
    {
        if ($authenticatedUser->is('super_admin')) {
            return true;
        }

        // admin can view riders in their own company
        if ($authenticatedUser->is('admin') && $rider->company_id === $authenticatedUser->company_id) {
            return true;
        }

        // staff can view riders in their own company
        if ($authenticatedUser->is('staff') && $rider->company_id === $authenticatedUser->company_id) {
            return true;
        }

        // riders can only view their own record
        return $rider->user_id === $authenticatedUser->id;
    }

    /**
     * Determine whether the user can create a rider.
     *
     * @param  \App\Models\User  $authenticatedUser
     * @return mixed
     */
    public function create(User $authenticatedUser)
    {
        return in_array($authenticatedUser->role(), ['super_admin', 'admin', 'staff', 'rider']);
    }

    /**
     * Determine whether the user can update the given rider.
     *
     * @param  \App\Models\User  $authenticatedUser
     * @param  \App\Models\Rider  $rider
     * @return mixed
     */
    public function update(User $authenticatedUser, Rider $rider)
    {
        if ($authenticatedUser->is('super_admin')) {
            return true;
        }

        // admin can update riders in their own company
        if ($authenticatedUser->is('admin') && $rider->company_id === $authenticatedUser->company_id) {
            return true;
        }

        // staff can update riders in their own company
        if ($authenticatedUser->is('staff') && $rider->company_id === $authenticatedUser->company_id) {
            return true;
        }

        // riders can only update their own record
        return $rider->user_id === $authenticatedUser->id;
    }

    /**
     * Determine whether the user can delete the given rider.
     *
     * @param  \App\Models\User  $authenticatedUser
     * @param  \App\Models\Rider  $rider
     * @return mixed
     */
    public function delete(User $authenticatedUser, Rider $rider)
    {
        if ($authenticatedUser->is('super_admin')) {
            return true;
        }

        // admin can delete riders in their own company
        if ($authenticatedUser->is('admin') && $rider->company_id === $authenticatedUser->company_id) {
            return true;
        }

        // staff can delete riders in their own company
        if ($authenticatedUser->is('staff') && $rider->company_id === $authenticatedUser->company_id) {
            return true;
        }

        // riders can only delete their own record
        return $rider->user_id === $authenticatedUser->id;
    }
}