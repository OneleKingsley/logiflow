<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Policy for Company model - enforces tenant isolation.
 *
 * Rules:
 * - platform_admin can access all companies.
 * - company_owner can only manage their own company.
 * - Others cannot access company records.
 */
class CompanyPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view the given company.
     *
     * @param  \App\Models\User  $authenticatedUser
     * @param  \App\Models\Company  $company
     * @return mixed
     */
    public function view(User $authenticatedUser, Company $company)
    {
        if ($authenticatedUser->role === 'platform_admin') {
            return true;
        }

        // company_owner can only view their own company (via owner_id FK)
        return $company->owner_id === $authenticatedUser->id;
    }

    /**
     * Determine whether the user can create a company.
     *
     * @param  \App\Models\User  $authenticatedUser
     * @return mixed
     */
    public function create(User $authenticatedUser)
    {
        return $authenticatedUser->role === 'platform_admin';
    }

    /**
     * Determine whether the user can update the given company.
     *
     * @param  \App\Models\User  $authenticatedUser
     * @param  \App\Models\Company  $company
     * @return mixed
     */
    public function update(User $authenticatedUser, Company $company)
    {
        if ($authenticatedUser->role === 'platform_admin') {
            return true;
        }

        return $company->owner_id === $authenticatedUser->id;
    }

    /**
     * Determine whether the user can delete the given company.
     *
     * @param  \App\Models\User  $authenticatedUser
     * @param  \App\Models\Company  $company
     * @return mixed
     */
    public function delete(User $authenticatedUser, Company $company)
    {
        if ($authenticatedUser->role === 'platform_admin') {
            return true;
        }

        return $company->owner_id === $authenticatedUser->id;
    }
}