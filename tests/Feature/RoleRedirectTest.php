<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleRedirectTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Create a user with a role and optional company.
     */
    protected function makeUser(string $role, ?Company $company = null): User
    {
        $user = User::factory()->create([
            'name' => $role,
            'email' => "{$role}@example.com",
            'role' => $role,
        ]);

        if ($company) {
            $user->company_id = $company->id;
            $user->save();
        }

        return $user;
    }

    /**
     * Create a company with a given status.
     */
    protected function makeCompany(string $status = 'active', string $email = 'company@example.com'): Company
    {
        $company = new Company();
        $company->status = $status;
        $company->name = 'Test Company ' . $status;
        $company->email = $email;
        $company->save();

        return $company;
    }

    public function test_platform_admin_redirects_to_admin_dashboard(): void
    {
        $user = $this->makeUser('platform_admin');

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_approved_company_user_redirects_to_company_dashboard(): void
    {
        $company = $this->makeCompany('active');
        $user = $this->makeUser('company_owner', $company);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertViewIs('company.dashboard');
    }

    public function test_pending_company_user_redirected_to_pending_approval(): void
    {
        $company = $this->makeCompany('pending');
        $user = $this->makeUser('company_owner', $company);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertRedirect(route('company.approval.pending'));
    }

    public function test_unapproved_company_user_redirected_to_pending_approval(): void
    {
        $company = $this->makeCompany('inactive');
        $user = $this->makeUser('dispatcher', $company);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertRedirect(route('company.approval.pending'));
    }

    public function test_company_user_without_company_redirected_to_pending_approval(): void
    {
        $user = $this->makeUser('company_owner');

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertRedirect(route('company.approval.pending'));
    }

    public function test_rider_redirects_to_rider_or_app_dashboard(): void
    {
        $user = $this->makeUser('rider');

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertRedirect(route('app.dashboard'));
    }

    public function test_standard_user_redirected_to_app_dashboard(): void
    {
        $user = $this->makeUser('staff');

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertRedirect(route('app.dashboard'));
    }

    public function test_admin_routes_are_gated_to_platform_admin_only(): void
    {
        // Non-admin users must not access /admin.
        foreach (['staff', 'rider', 'company_owner', 'dispatcher'] as $role) {
            $company = $role === 'company_owner' ? $this->makeCompany('active') : null;
            $user = $this->makeUser($role, $company);

            $this->actingAs($user)
                ->get('/admin')
                ->assertStatus(403);
        }
    }

    public function test_platform_admin_can_access_admin_dashboard(): void
    {
        $user = $this->makeUser('platform_admin');

        $this->actingAs($user)
            ->get('/admin')
            ->assertOk()
            ->assertViewIs('admin.dashboard');
    }

    public function test_logged_in_user_can_access_approval_page(): void
    {
        $company = $this->makeCompany('pending');
        $user = $this->makeUser('company_owner', $company);

        $this->actingAs($user)
            ->get('/company/approval')
            ->assertOk()
            ->assertSee('awaiting review')
            ->assertSee('pending');
    }
}
