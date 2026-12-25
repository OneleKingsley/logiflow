<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Gate;

/**
 * Policy for User model - enforces tenant isolation.
 *
 * Rules:
 * - platform_admin can access everything across all companies.
 * - company_owner can access anything belonging to their own company.
 * - staff and dispatcher can access their own company's records.
 * - rider can only access deliveries assigned to them (if rider_id is set).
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
        // platform_admin can view any user
        if ($authenticatedUser->role === 'platform_admin') {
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
        // platform_admin can update anyone
        if ($authenticatedUser->role === 'platform_admin') {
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
        if ($authenticatedUser->role === 'platform_admin') {
            return true;
        }

        // staff/dispatcher/rider can only view users in their own company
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
        // Only platform_admin and company_owner can manage company settings
        return in_array($authenticatedUser->role, ['platform_admin', 'company_owner'], true);
    }
}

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

        // company_owner can only view their own company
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

/**
 * Policy for Delivery model - enforces tenant and rider assignment isolation.
 *
 * Rules:
 * - platform_admin can access all deliveries.
 * - company_owner can access deliveries for their own company.
 * - riders can only access deliveries assigned to them.
 * - staff/dispatcher can access deliveries in their own company.
 */
class DeliveryPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view the given delivery.
     *
     * @param  \App\Models\User  $authenticatedUser
     * @param  \App\Models\Delivery  $delivery
     * @return mixed
     */
    public function view(User $authenticatedUser, Delivery $delivery)
    {
        // platform_admin can view any delivery
        if ($authenticatedUser->role === 'platform_admin') {
            return true;
        }

        // company_owner can view deliveries for their own company
        if ($authenticatedUser->role === 'company_owner' && $delivery->company_id === $authenticatedUser->company_id) {
            return true;
        }

        // staff/dispatcher can view deliveries in their own company
        if (in_array($authenticatedUser->role, ['staff', 'dispatcher'], true) &&
            $delivery->company_id === $authenticatedUser->company_id) {
            return true;
        }

        // rider can only view deliveries assigned to them (if rider_id is set on delivery)
        if ($authenticatedUser->role === 'rider' && $delivery->rider_id === $authenticatedUser->id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can create a delivery.
     *
     * @param  \App\Models\User  $authenticatedUser
     * @return mixed
     */
    public function create(User $authenticatedUser)
    {
        // company_owner and above can create deliveries
        return in_array($authenticatedUser->role, ['platform_admin', 'company_owner', 'dispatcher'], true);
    }

    /**
     * Determine whether the user can update the given delivery.
     *
     * @param  \App\Models\User  $authenticatedUser
     * @param  \App\Models\Delivery  $delivery
     * @return mixed
     */
    public function update(User $authenticatedUser, Delivery $delivery)
    {
        // platform_admin can update any delivery
        if ($authenticatedUser->role === 'platform_admin') {
            return true;
        }

        // company_owner can update deliveries for their own company
        if ($authenticatedUser->role === 'company_owner' && $delivery->company_id === $authenticatedUser->company_id) {
            return true;
        }

        // riders can only update their own assigned deliveries
        if ($authenticatedUser->role === 'rider' && $delivery->rider_id === $authenticatedUser->id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the given delivery.
     *
     * @param  \App\Models\User  $authenticatedUser
     * @param  \App\Models\Delivery  $delivery
     * @return mixed
     */
    public function delete(User $authenticatedUser, Delivery $delivery)
    {
        // platform_admin can delete any delivery
        if ($authenticatedUser->role === 'platform_admin') {
            return true;
        }

        // company_owner can delete deliveries for their own company
        if ($authenticatedUser->role === 'company_owner' && $delivery->company_id === $authenticatedUser->company_id) {
            return true;
        }

        // riders can only delete their own assigned deliveries
        if ($authenticatedUser->role === 'rider' && $delivery->rider_id === $authenticatedUser->id) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can change the status of a delivery.
     *
     * @param  \App\Models\User  $authenticatedUser
     * @param  \App\Models\Delivery  $delivery
     * @return mixed
     */
    public function status(User $authenticatedUser, Delivery $delivery)
    {
        // platform_admin can change any delivery status
        if ($authenticatedUser->role === 'platform_admin') {
            return true;
        }

        // company_owner can change status for their own deliveries
        if ($authenticatedUser->role === 'company_owner' && $delivery->company_id === $authenticatedUser->company_id) {
            return true;
        }

        // riders can only change status of their assigned deliveries
        if ($authenticatedUser->role === 'rider' && $delivery->rider_id === $authenticatedUser->id) {
            return true;
        }

        return false;
    }
}

/**
 * Policy for Rider model - enforces rider assignment isolation.
 *
 * Rules:
 * - platform_admin can access all riders.
 * - company_owner can access riders in their own company.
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
        if ($authenticatedUser->role === 'platform_admin') {
            return true;
        }

        // company_owner can view riders in their own company
        if ($authenticatedUser->role === 'company_owner' && $rider->company_id === $authenticatedUser->company_id) {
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
        return in_array($authenticatedUser->role, ['platform_admin', 'company_owner', 'dispatcher'], true);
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
        if ($authenticatedUser->role === 'platform_admin') {
            return true;
        }

        // company_owner can update riders in their own company
        if ($authenticatedUser->role === 'company_owner' && $rider->company_id === $authenticatedUser->company_id) {
            return true;
        }

        // riders can only update their own record
        return $rider->user_id === $authenticatedUser->id;
    }

    /**
     * Determine whether the user can delete the given rider.
     *
     * @param  \App\Models\User  $authenticatedUser
     *param  \App\Models\Rider  $rider
     * @return mixed
     */
    public function delete(User $authenticatedUser, Rider $rider)
    {
        if ($authenticatedUser->role === 'platform_admin') {
            return true;
        }

        // company_owner can delete riders in their own company
        if ($authenticatedUser->role === 'company_owner' && $rider->company_id === $authenticatedUser->company_id) {
            return true;
        }

        // riders can only delete their own record
        return $rider->user_id === $authenticatedUser->id;
    }
}