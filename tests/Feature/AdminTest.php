<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function loginAs(string $role = 'platform_admin'): User
    {
        $user = User::factory()->create(['role' => $role]);
        return $user;
    }

    public function test_platform_admin_can_access_dashboard(): void
    {
        $this->actingAs($this->loginAs('platform_admin'))
            ->get('/admin')
            ->assertStatus(200)
            ->assertViewIs('admin.dashboard');
    }

    public function test_platform_admin_can_access_admin_requests(): void
    {
        $this->actingAs($this->loginAs('platform_admin'))
            ->get('/admin/requests')
            ->assertOk()
            ->assertViewIs('admin.requests')
            ->assertSee('Company Access Requests');
    }

    public function test_platform_admin_can_access_admin_notifications(): void
    {
        $this->actingAs($this->loginAs('platform_admin'))
            ->get('/admin/notifications')
            ->assertOk()
            ->assertViewIs('admin.notifications')
            ->assertSee('Notifications');
    }

    public function test_platform_admin_can_see_pending_company_requests_count(): void
    {
        $this->actingAs($this->loginAs('platform_admin'))
            ->get('/admin')
            ->assertSee('Pending Requests');
    }
}
