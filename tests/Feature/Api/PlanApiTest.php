<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Plan;
use App\Models\Session;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class PlanApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate');
    }

    /** @test */
    public function it_can_list_available_plans()
    {
        Plan::factory()->count(3)->create(['is_active' => true]);
        Plan::factory()->count(2)->create(['is_active' => false]);

        $response = $this->getJson('/api/v1/plans');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        '*' => [
                            'id',
                            'name',
                            'description',
                            'price',
                            'duration_minutes',
                            'data_limit_mb',
                            'speed_limit_kbps',
                            'is_active',
                        ]
                    ]
                ])
                ->assertJsonCount(3, 'data');
    }

    /** @test */
    public function it_can_show_individual_plan()
    {
        $plan = Plan::factory()->create([
            'name' => 'Premium Plan',
            'price' => 25.00,
        ]);

        $response = $this->getJson("/api/v1/plans/{$plan->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'data' => [
                        'id' => $plan->id,
                        'name' => 'Premium Plan',
                        'price' => 25.00,
                    ]
                ]);
    }

    /** @test */
    public function it_returns_404_for_non_existent_plan()
    {
        $response = $this->getJson('/api/v1/plans/99999');

        $response->assertStatus(404)
                ->assertJson([
                    'message' => 'Plan not found'
                ]);
    }

    /** @test */
    public function authenticated_user_can_purchase_plan()
    {
        $user = User::factory()->create();
        $plan = Plan::factory()->create(['price' => 10.00]);

        Sanctum::actingAs($user);

        $response = $this->postJson("/api/v1/plans/{$plan->id}/purchase", [
            'payment_method' => 'stripe',
            'payment_token' => 'tok_test_1234',
        ]);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'data' => [
                        'user_plan_id',
                        'plan_id',
                        'status',
                        'activated_at',
                        'expires_at',
                    ]
                ]);

        $this->assertDatabaseHas('user_plans', [
            'user_id' => $user->id,
            'plan_id' => $plan->id,
        ]);
    }

    /** @test */
    public function unauthenticated_user_cannot_purchase_plan()
    {
        $plan = Plan::factory()->create();

        $response = $this->postJson("/api/v1/plans/{$plan->id}/purchase", [
            'payment_method' => 'stripe',
            'payment_token' => 'tok_test_1234',
        ]);

        $response->assertStatus(401);
    }

    /** @test */
    public function plan_purchase_validates_required_fields()
    {
        $user = User::factory()->create();
        $plan = Plan::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->postJson("/api/v1/plans/{$plan->id}/purchase", []);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['payment_method', 'payment_token']);
    }

    /** @test */
    public function admin_can_create_plan()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        Sanctum::actingAs($admin);

        $planData = [
            'name' => 'New Plan',
            'description' => 'A new test plan',
            'price' => 15.00,
            'duration_minutes' => 180,
            'data_limit_mb' => 2048,
            'speed_limit_kbps' => 4096,
            'is_active' => true,
        ];

        $response = $this->postJson('/api/v1/admin/plans', $planData);

        $response->assertStatus(201)
                ->assertJson([
                    'data' => [
                        'name' => 'New Plan',
                        'price' => 15.00,
                    ]
                ]);

        $this->assertDatabaseHas('plans', [
            'name' => 'New Plan',
            'price' => 15.00,
        ]);
    }

    /** @test */
    public function non_admin_cannot_create_plan()
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/v1/admin/plans', [
            'name' => 'Unauthorized Plan',
        ]);

        $response->assertStatus(403);
    }

    /** @test */
    public function admin_can_update_plan()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $plan = Plan::factory()->create(['name' => 'Original Name']);

        Sanctum::actingAs($admin);

        $response = $this->putJson("/api/v1/admin/plans/{$plan->id}", [
            'name' => 'Updated Name',
            'price' => 20.00,
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'data' => [
                        'name' => 'Updated Name',
                        'price' => 20.00,
                    ]
                ]);

        $this->assertDatabaseHas('plans', [
            'id' => $plan->id,
            'name' => 'Updated Name',
        ]);
    }

    /** @test */
    public function admin_can_delete_plan()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $plan = Plan::factory()->create();

        Sanctum::actingAs($admin);

        $response = $this->deleteJson("/api/v1/admin/plans/{$plan->id}");

        $response->assertStatus(204);

        $this->assertSoftDeleted('plans', [
            'id' => $plan->id,
        ]);
    }

    /** @test */
    public function it_can_get_plan_statistics()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $plan = Plan::factory()->create();

        // Create some users with this plan
        $users = User::factory()->count(5)->create();
        foreach ($users as $user) {
            $user->plans()->attach($plan->id, [
                'activated_at' => now(),
                'expires_at' => now()->addHours(2),
            ]);
        }

        Sanctum::actingAs($admin);

        $response = $this->getJson("/api/v1/admin/plans/{$plan->id}/statistics");

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        'total_purchases',
                        'active_subscriptions',
                        'total_revenue',
                        'average_rating',
                    ]
                ]);
    }

    /** @test */
    public function api_responses_include_proper_pagination()
    {
        Plan::factory()->count(25)->create(['is_active' => true]);

        $response = $this->getJson('/api/v1/plans?per_page=10');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data',
                    'links' => [
                        'first',
                        'last',
                        'prev',
                        'next',
                    ],
                    'meta' => [
                        'current_page',
                        'from',
                        'last_page',
                        'per_page',
                        'to',
                        'total',
                    ]
                ])
                ->assertJsonCount(10, 'data');
    }

    /** @test */
    public function api_responses_can_be_filtered_by_price_range()
    {
        Plan::factory()->create(['price' => 5.00, 'is_active' => true]);
        Plan::factory()->create(['price' => 15.00, 'is_active' => true]);
        Plan::factory()->create(['price' => 25.00, 'is_active' => true]);

        $response = $this->getJson('/api/v1/plans?min_price=10&max_price=20');

        $response->assertStatus(200)
                ->assertJsonCount(1, 'data');
    }

    /** @test */
    public function api_rate_limiting_works()
    {
        // Make requests beyond rate limit
        for ($i = 0; $i < 65; $i++) {
            $response = $this->getJson('/api/v1/plans');
            
            if ($i < 60) {
                $response->assertStatus(200);
            } else {
                $response->assertStatus(429); // Too Many Requests
                break;
            }
        }
    }
}
