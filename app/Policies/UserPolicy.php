<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Policy for User model - enforces tenant isolation.
 *
 * Rules:
 * - super_admin can access everything across all companies.
 * - admin can access anything belonging to their own company.
 * - staff and rider can only access their own records.
 */
class UserPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view the given user.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\User  $authenticatedUser
     * @return mixed
     */
    public function view(User $user, User $authenticatedUser)
    {
        // super_admin can view any user
        if ($authenticatedUser->role === 'super_admin') {
            return true;
        }

        // users can only view themselves
        return $user->id === $authenticatedUser->id;
    }

    /**
     * Determine whether the user can update the given user.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\User  $authenticatedUser
     * @return mixed
     */
    public function update(User $user, User $authenticatedUser)
    {
        // super_admin can update anyone
        if ($authenticatedUser->role === 'super_admin') {
            return true;
        }

        // users can only update themselves
        return $user->id === $authenticatedUser->id;
    }

    /**
     * Determine whether the user can view any users for a given company.
     *
     * @param  \App\Models\User  $authenticatedUser
     * @param  string|null  $companyId
     * @return \Illuminate\Auth\Access\Authorization|bool
     */
    public function viewCompanyUsers(User $authenticatedUser, $companyId = null)
    {
        if ($authenticatedUser->role === 'super_admin') {
            return true;
        }

        // staff/rider can only view users in their own company
        if ($companyId && $authenticatedUser->company_id == $companyId) {
            return true;
        }

        // if no companyId specified and not admin, deny
        return false;
    }

    /**
     * Determine whether the user can manage company settings.
     *
     * @param  \App\Models\User  $authenticatedUser
     * @return \Illuminate\Auth\Access\Authorization|bool
     */
    public function manageCompany(User $authenticatedUser)
    {
        // Only super_admin and admin can manage company settings
        return in_array($authenticatedUser->role, ['super_admin', 'admin'], true);
    }
}
