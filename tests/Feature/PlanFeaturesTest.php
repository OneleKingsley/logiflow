<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlanFeaturesTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function test_platform_admin_can_edit_plan_name_and_price(): void
    {
        $plan = Plan::create([
            'name' => 'Test Plan',
            'slug' => 'test-plan',
            'price' => 5000,
            'active' => true,
        ]);

        $user = User::factory()->create(['role' => 'platform_admin']);

        $this->actingAs($user)
            ->patch('/admin/plans/' . $plan->id, [
                'name' => 'Updated Plan',
                'price' => 7500,
            ]);

        $this->assertDatabaseHas('plans', ['id' => $plan->id, 'name' => 'Updated Plan', 'price' => 7500]);
    }

    /** @test */
    public function test_platform_admin_can_toggle_plan_status(): void
    {
        $plan = Plan::create([
            'name' => 'Toggle Plan',
            'slug' => 'toggle-plan',
            'price' => 5000,
            'active' => true,
        ]);

        $user = User::factory()->create(['role' => 'platform_admin']);

        $this->actingAs($user)
            ->patch('/admin/plans/' . $plan->id);

        $this->assertDatabaseHas('plans', ['id' => $plan->id, 'active' => false]);

        $this->actingAs($user)
            ->patch('/admin/plans/' . $plan->id);

        $this->assertDatabaseHas('plans', ['id' => $plan->id, 'active' => true]);
    }

    /** @test */
    public function test_request_access_uses_paystack_only_no_card_fields(): void
    {
        $plan = Plan::create([
            'name' => 'Basic',
            'slug' => 'basic',
            'price' => 25000,
            'active' => true,
        ]);

        User::factory()->create(['role' => 'company_owner']);

        $response = $this->get('/request-access');

        $response->assertSee('Powered by Paystack');
        $response->assertDontSee('Card number');
        $response->assertDontSee('CVV');
        $response->assertDontSee('Expiry');
    }

    /** @test */
    public function test_request_access_reads_active_plans_dynamically(): void
    {
        Plan::create([
            'name' => 'Dynamic Plan',
            'slug' => 'dynamic-plan',
            'price' => 50000,
            'active' => true,
        ]);

        $response = $this->get('/request-access');

        $response->assertSee('Dynamic Plan');
        $response->assertSee('₦50,000');
    }
}