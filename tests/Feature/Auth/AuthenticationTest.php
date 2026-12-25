<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        // Users without an approved company are routed to the pending approval
        // status page; the default factory user has no company, so this is
        // the expected destination.
        $response->assertRedirect(route('company.approval.pending'));
    }

    public function test_user_with_approved_company_redirects_to_company_dashboard(): void
    {
        $company = new \App\Models\Company();
        $company->name = 'Test Company';
        $company->status = 'active';
        $company->email = 'active-company@example.com';
        $company->save();

        $user = User::factory()->create(['role' => 'company_owner']);
        $user->company_id = $company->id;
        $user->save();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        // Approved company users land on the app dashboard (which resolves
        // to the company portal view).
        $response->assertRedirect(route('app.dashboard'));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
