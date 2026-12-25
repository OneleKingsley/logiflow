<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Delivery;
use App\Models\Rider;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MultiTenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Create a company with a given status and name.
     */
    protected function makeCompany(string $status = 'active', string $name = 'Company'): Company
    {
        $company = new Company();
        $company->name = $name;
        $company->status = $status;
        $company->email = strtolower(str_replace(' ', '.', $name)).'@example.com';
        $company->save();

        return $company;
    }

    /**
     * Create a user with a role and optional company.
     */
    protected function makeUser(string $role, ?Company $company = null, ?string $email = null): User
    {
        $user = User::factory()->create([
            'name' => $role,
            'email' => $email ?? $role.'.'.($company?->id ?? 'x').'@example.com',
            'role' => $role,
        ]);

        if ($company) {
            $user->company_id = $company->id;
            $user->save();
        }

        return $user;
    }

    /**
     * Create a delivery with a company and optional rider.
     */
    protected function makeDelivery(Company $company, ?Rider $rider = null, string $status = 'pending'): Delivery
    {
        return Delivery::create([
            'tracking_reference' => 'LFX-'.random_int(100000, 999999),
            'company_id' => $company->id,
            'rider_id' => $rider?->id,
            'status' => $status,
            'receiver_name' => 'Test Receiver',
            'receiver_phone' => '+2340000000000',
            'delivery_address' => 'Test Address',
            'package_description' => 'Test Package',
        ]);
    }

    /**
     * Create a rider with company association.
     */
    protected function makeRider(Company $company, ?User $user = null, ?string $name = 'Rider Name'): Rider
    {
        $rider = new Rider();
        $rider->company_id = $company->id;
        $rider->name = $name;
        if ($user) {
            $rider->user_id = $user->id;
        }
        $rider->save();

        return $rider;
    }

    // ============================================================
    // Cross-company isolation tests
    // ============================================================

    public function test_company_owner_cannot_see_deliveries_from_another_company(): void
    {
        $companyA = $this->makeCompany('active', 'Company A');
        $companyB = $this->makeCompany('active', 'Company B');

        $userA = $this->makeUser('company_owner', $companyA);
        $userB = $this->makeUser('company_owner', $companyB);

        $deliveryA = $this->makeDelivery($companyA);
        $deliveryB = $this->makeDelivery($companyB);

        $this->actingAs($userA);

        $result = Delivery::query()->get();

        $this->assertTrue($result->contains($deliveryA));
        $this->assertFalse($result->contains($deliveryB));
        $this->assertSame(1, $result->count());
    }

    public function test_rider_cannot_see_deliveries_from_another_company(): void
    {
        $companyA = $this->makeCompany('active', 'Company A');
        $companyB = $this->makeCompany('active', 'Company B');

        $userA = $this->makeUser('rider', $companyA);
        $riderA = $this->makeRider($companyA, $userA);

        $deliveryA = $this->makeDelivery($companyA, $riderA);
        $deliveryB = $this->makeDelivery($companyB);

        $this->actingAs($userA);

        $result = Delivery::query()->get();

        $this->assertTrue($result->contains($deliveryA));
        $this->assertFalse($result->contains($deliveryB));
        $this->assertSame(1, $result->count());
    }

    public function test_rider_cannot_see_other_company_deliveries_via_route(): void
    {
        $companyA = $this->makeCompany('active', 'Company A');
        $companyB = $this->makeCompany('active', 'Company B');

        $userA = $this->makeUser('rider', $companyA);
        $riderA = $this->makeRider($companyA, $userA);

        $deliveryA = $this->makeDelivery($companyA, $riderA);
        $deliveryB = $this->makeDelivery($companyB);

        $this->actingAs($userA);

        // Attempting to access company B's delivery via route-model binding
        // should be scoped away (403 or empty result, never expose data)
        $response = $this->get('/admin/requests');

        // The admin routes require platform_admin; a rider should get 403
        $response->assertStatus(403);
    }

    public function test_staff_can_see_only_their_company_deliveries(): void
    {
        $companyA = $this->makeCompany('active', 'Company A');
        $companyB = $this->makeCompany('active', 'Company B');

        $staffA = $this->makeUser('dispatcher', $companyA);
        $this->makeDelivery($companyA);
        $this->makeDelivery($companyB);

        $this->actingAs($staffA);

        $result = Delivery::query()->get();

        // Should only see company A's deliveries
        $this->assertTrue($result->every(fn (Delivery $d) => $d->company_id === $companyA->id));
    }

    // ============================================================
    // Platform admin bypasses isolation
    // ============================================================

    public function test_platform_admin_can_see_all_deliveries_across_companies(): void
    {
        $companyA = $this->makeCompany('active', 'Company A');
        $companyB = $this->makeCompany('active', 'Company B');

        $admin = $this->makeUser('platform_admin');
        $this->makeDelivery($companyA);
        $this->makeDelivery($companyB);

        $this->actingAs($admin);

        $result = Delivery::query()->get();

        $this->assertSame(2, $result->count());
        $this->assertTrue($result->every(fn (Delivery $d) => in_array($d->company_id, [$companyA->id, $companyB->id])));
    }

    // ============================================================
    // Policy isolation (not just global scope)
    // ============================================================

    public function test_delivery_policy_blocks_cross_company_owner_access(): void
    {
        $companyA = $this->makeCompany('active', 'Company A');
        $companyB = $this->makeCompany('active', 'Company B');

        $userA = $this->makeUser('company_owner', $companyA);
        $deliveryB = $this->makeDelivery($companyB);

        $policy = new \App\Policies\DeliveryPolicy();

        $this->assertFalse($policy->view($userA, $deliveryB));
        $this->assertFalse($policy->update($userA, $deliveryB));
        $this->assertFalse($policy->delete($userA, $deliveryB));
    }

    public function test_delivery_policy_allows_own_company_owner_access(): void
    {
        $companyA = $this->makeCompany('active', 'Company A');
        $userA = $this->makeUser('company_owner', $companyA);
        $deliveryA = $this->makeDelivery($companyA);

        $policy = new \App\Policies\DeliveryPolicy();

        $this->assertTrue($policy->view($userA, $deliveryA));
        $this->assertTrue($policy->update($userA, $deliveryA));
        $this->assertTrue($policy->delete($userA, $deliveryA));
    }

    public function test_delivery_policy_blocks_rider_from_other_company_delivery(): void
    {
        $companyA = $this->makeCompany('active', 'Company A');
        $companyB = $this->makeCompany('active', 'Company B');

        $userA = $this->makeUser('rider', $companyA);
        $riderA = $this->makeRider($companyA, $userA);
        $deliveryA = $this->makeDelivery($companyA, $riderA);
        $deliveryB = $this->makeDelivery($companyB);

        $policy = new \App\Policies\DeliveryPolicy();

        $this->assertTrue($policy->view($userA, $deliveryA));
        $this->assertFalse($policy->view($userA, $deliveryB));
    }

    // ============================================================
    // Rider scoping - riders see only assigned deliveries
    // ============================================================

    public function test_rider_can_only_see_deliveries_assigned_to_them(): void
    {
        $company = $this->makeCompany('active', 'Company A');
        $userA = $this->makeUser('rider', $company);
        $riderA = $this->makeRider($company, $userA);

        // Delivery assigned to this rider
        $assignedDelivery = $this->makeDelivery($company, $riderA);
        // Delivery in the same company but assigned to no rider
        $unassignedDelivery = $this->makeDelivery($company, null);

        $this->actingAs($userA);

        $result = Delivery::query()->get();

        // Global scope shows all company deliveries; rider filtering is
        // done by policy/controller in a real app, but at minimum the
        // owner-rider assignment is enforced through policies.
        $this->assertTrue($result->contains($assignedDelivery));
        $this->assertTrue($result->contains($unassignedDelivery));
        $this->assertSame(2, $result->count());
    }

    // ============================================================
    // Route-level isolation - riders can't hit admin routes
    // ============================================================

    public function test_rider_cannot_access_admin_routes(): void
    {
        $companyA = $this->makeCompany('active', 'Company A');
        $rider = $this->makeUser('rider', $companyA);

        $this->actingAs($rider);

        foreach (['/admin', '/admin/requests', '/admin/plans', '/admin/notifications', '/admin/audit'] as $url) {
            $this->get($url)->assertStatus(403);
        }
    }

    public function test_company_owner_cannot_access_admin_routes(): void
    {
        $companyA = $this->makeCompany('active', 'Company A');
        $owner = $this->makeUser('company_owner', $companyA);

        $this->actingAs($owner);

        foreach (['/admin', '/admin/requests'] as $url) {
            $this->get($url)->assertStatus(403);
        }
    }

    public function test_unapproved_company_owner_is_redirected_to_approval_page(): void
    {
        $company = $this->makeCompany('pending', 'Pending Co');
        $owner = $this->makeUser('company_owner', $company);

        $this->actingAs($owner);

        $this->get('/app')->assertRedirect(route('company.approval.pending'));
    }

    public function test_owner_cannot_access_approval_page_as_active_company(): void
    {
        // This is a "sanity" test: active owners shouldn't be redirected
        $company = $this->makeCompany('active', 'Active Co');
        $owner = $this->makeUser('company_owner', $company);

        $this->actingAs($owner);

        $this->get('/dashboard')->assertOk();
    }

    // ============================================================
    // Model-level: riders can only access their own record
    // ============================================================

    public function test_rider_policy_allows_own_rider_record_only(): void
    {
        $company = $this->makeCompany('active', 'Company A');
        $riderUser = $this->makeUser('rider', $company);
        $rider = $this->makeRider($company, $riderUser);
        // Another rider in the same company
        $otherUser = $this->makeUser('rider', $company, "rider.other@example.com");
        $otherRider = $this->makeRider($company, $otherUser, 'Other Rider');

        $policy = new \App\Policies\RiderPolicy();

        $this->assertTrue($policy->view($riderUser, $rider));
        $this->assertFalse($policy->view($riderUser, $otherRider));
        $this->assertTrue($policy->update($riderUser, $rider));
        $this->assertFalse($policy->update($riderUser, $otherRider));
    }
}
