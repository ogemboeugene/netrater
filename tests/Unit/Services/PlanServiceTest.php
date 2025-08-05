<?php

namespace Tests\Unit\Services;

use App\Models\User;
use App\Models\Plan;
use App\Services\PlanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlanServiceTest extends TestCase
{
    use RefreshDatabase;

    private PlanService $planService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->planService = app(PlanService::class);
    }

    /** @test */
    public function it_can_create_a_plan()
    {
        $planData = [
            'name' => 'Basic Plan',
            'description' => 'Basic internet access',
            'price' => 5.00,
            'duration_minutes' => 60,
            'data_limit_mb' => 1024,
            'speed_limit_kbps' => 2048,
            'is_active' => true,
        ];

        $plan = $this->planService->createPlan($planData);

        $this->assertInstanceOf(Plan::class, $plan);
        $this->assertEquals('Basic Plan', $plan->name);
        $this->assertEquals(5.00, $plan->price);
        $this->assertEquals(60, $plan->duration_minutes);
        $this->assertTrue($plan->is_active);
    }

    /** @test */
    public function it_validates_plan_data_before_creation()
    {
        $this->expectException(\Illuminate\Validation\ValidationException::class);

        $invalidData = [
            'name' => '', // Required field
            'price' => -1, // Must be positive
            'duration_minutes' => 0, // Must be greater than 0
        ];

        $this->planService->createPlan($invalidData);
    }

    /** @test */
    public function it_can_update_a_plan()
    {
        $plan = Plan::factory()->create([
            'name' => 'Original Plan',
            'price' => 10.00,
        ]);

        $updateData = [
            'name' => 'Updated Plan',
            'price' => 15.00,
        ];

        $updatedPlan = $this->planService->updatePlan($plan->id, $updateData);

        $this->assertEquals('Updated Plan', $updatedPlan->name);
        $this->assertEquals(15.00, $updatedPlan->price);
    }

    /** @test */
    public function it_can_assign_plan_to_user()
    {
        $user = User::factory()->create();
        $plan = Plan::factory()->create();

        $assignment = $this->planService->assignPlanToUser($user->id, $plan->id);

        $this->assertDatabaseHas('user_plans', [
            'user_id' => $user->id,
            'plan_id' => $plan->id,
        ]);
        
        $this->assertEquals($plan->id, $assignment->plan_id);
        $this->assertEquals($user->id, $assignment->user_id);
        $this->assertNotNull($assignment->activated_at);
    }

    /** @test */
    public function it_calculates_plan_expiry_correctly()
    {
        $plan = Plan::factory()->create(['duration_minutes' => 120]);
        $user = User::factory()->create();

        $assignment = $this->planService->assignPlanToUser($user->id, $plan->id);
        
        $expectedExpiry = $assignment->activated_at->addMinutes(120);
        $this->assertEquals($expectedExpiry->format('Y-m-d H:i'), $assignment->expires_at->format('Y-m-d H:i'));
    }

    /** @test */
    public function it_can_check_if_user_has_active_plan()
    {
        $user = User::factory()->create();
        $plan = Plan::factory()->create(['duration_minutes' => 60]);

        // User has no plan initially
        $this->assertFalse($this->planService->userHasActivePlan($user->id));

        // Assign active plan
        $this->planService->assignPlanToUser($user->id, $plan->id);
        $this->assertTrue($this->planService->userHasActivePlan($user->id));
    }

    /** @test */
    public function it_recognizes_expired_plans_as_inactive()
    {
        $user = User::factory()->create();
        $plan = Plan::factory()->create(['duration_minutes' => 60]);

        $assignment = $this->planService->assignPlanToUser($user->id, $plan->id);
        
        // Manually set expiry to past
        $assignment->update(['expires_at' => now()->subHour()]);

        $this->assertFalse($this->planService->userHasActivePlan($user->id));
    }

    /** @test */
    public function it_can_get_available_plans()
    {
        Plan::factory()->count(3)->create(['is_active' => true]);
        Plan::factory()->count(2)->create(['is_active' => false]);

        $availablePlans = $this->planService->getAvailablePlans();

        $this->assertCount(3, $availablePlans);
        $this->assertTrue($availablePlans->every(fn($plan) => $plan->is_active));
    }

    /** @test */
    public function it_can_deactivate_plan()
    {
        $plan = Plan::factory()->create(['is_active' => true]);

        $this->planService->deactivatePlan($plan->id);

        $this->assertFalse($plan->fresh()->is_active);
    }

    /** @test */
    public function it_prevents_assigning_inactive_plan()
    {
        $user = User::factory()->create();
        $plan = Plan::factory()->create(['is_active' => false]);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Cannot assign inactive plan');

        $this->planService->assignPlanToUser($user->id, $plan->id);
    }

    /** @test */
    public function it_calculates_plan_statistics_correctly()
    {
        $plan = Plan::factory()->create();
        $users = User::factory()->count(5)->create();

        // Assign plan to users
        foreach ($users as $user) {
            $this->planService->assignPlanToUser($user->id, $plan->id);
        }

        $stats = $this->planService->getPlanStatistics($plan->id);

        $this->assertEquals(5, $stats['total_assignments']);
        $this->assertEquals(5, $stats['active_assignments']);
        $this->assertGreaterThan(0, $stats['total_revenue']);
    }
}
