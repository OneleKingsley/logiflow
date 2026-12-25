<?php

namespace App\Policies;

use App\Models\Delivery;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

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