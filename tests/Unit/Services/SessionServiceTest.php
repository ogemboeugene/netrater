<?php

namespace Tests\Unit\Services;

use App\Models\User;
use App\Models\Plan;
use App\Models\Session;
use App\Models\Router;
use App\Services\SessionService;
use App\Services\RouterService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Mockery;

class SessionServiceTest extends TestCase
{
    use RefreshDatabase;

    private SessionService $sessionService;
    private $mockRouterService;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->mockRouterService = Mockery::mock(RouterService::class);
        $this->app->instance(RouterService::class, $this->mockRouterService);
        
        $this->sessionService = app(SessionService::class);
    }

    /** @test */
    public function it_can_start_a_session()
    {
        $user = User::factory()->create();
        $plan = Plan::factory()->create(['duration_minutes' => 60]);
        $router = Router::factory()->create();

        // Mock router service
        $this->mockRouterService
            ->shouldReceive('startSession')
            ->once()
            ->andReturn(['session_id' => 'router-session-123']);

        $session = $this->sessionService->startSession($user->id, $plan->id, $router->id, '192.168.1.100');

        $this->assertInstanceOf(Session::class, $session);
        $this->assertEquals($user->id, $session->user_id);
        $this->assertEquals($plan->id, $session->plan_id);
        $this->assertEquals($router->id, $session->router_id);
        $this->assertEquals('192.168.1.100', $session->client_ip);
        $this->assertEquals('active', $session->status);
        $this->assertNotNull($session->started_at);
    }

    /** @test */
    public function it_calculates_session_expiry_correctly()
    {
        $user = User::factory()->create();
        $plan = Plan::factory()->create(['duration_minutes' => 120]);
        $router = Router::factory()->create();

        $this->mockRouterService
            ->shouldReceive('startSession')
            ->once()
            ->andReturn(['session_id' => 'router-session-123']);

        $session = $this->sessionService->startSession($user->id, $plan->id, $router->id, '192.168.1.100');

        $expectedExpiry = $session->started_at->addMinutes(120);
        $this->assertEquals($expectedExpiry->format('Y-m-d H:i'), $session->expires_at->format('Y-m-d H:i'));
    }

    /** @test */
    public function it_can_terminate_a_session()
    {
        $session = Session::factory()->create(['status' => 'active']);

        $this->mockRouterService
            ->shouldReceive('terminateSession')
            ->once()
            ->andReturn(true);

        $result = $this->sessionService->terminateSession($session->id);

        $this->assertTrue($result);
        $this->assertEquals('terminated', $session->fresh()->status);
        $this->assertNotNull($session->fresh()->ended_at);
    }

    /** @test */
    public function it_can_get_active_sessions_for_user()
    {
        $user = User::factory()->create();
        $activeSessions = Session::factory()->count(2)->create([
            'user_id' => $user->id,
            'status' => 'active',
        ]);
        
        Session::factory()->create([
            'user_id' => $user->id,
            'status' => 'terminated',
        ]);

        $sessions = $this->sessionService->getActiveSessionsForUser($user->id);

        $this->assertCount(2, $sessions);
        $this->assertTrue($sessions->every(fn($session) => $session->status === 'active'));
    }

    /** @test */
    public function it_prevents_multiple_active_sessions_per_user()
    {
        $user = User::factory()->create();
        $plan = Plan::factory()->create();
        $router = Router::factory()->create();

        // Create existing active session
        Session::factory()->create([
            'user_id' => $user->id,
            'status' => 'active',
        ]);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('User already has an active session');

        $this->sessionService->startSession($user->id, $plan->id, $router->id, '192.168.1.100');
    }

    /** @test */
    public function it_can_track_data_usage()
    {
        $session = Session::factory()->create([
            'data_used_mb' => 100,
            'status' => 'active',
        ]);

        $this->sessionService->updateDataUsage($session->id, 150);

        $this->assertEquals(150, $session->fresh()->data_used_mb);
    }

    /** @test */
    public function it_terminates_session_when_data_limit_exceeded()
    {
        $plan = Plan::factory()->create(['data_limit_mb' => 200]);
        $session = Session::factory()->create([
            'plan_id' => $plan->id,
            'data_used_mb' => 150,
            'status' => 'active',
        ]);

        $this->mockRouterService
            ->shouldReceive('terminateSession')
            ->once()
            ->andReturn(true);

        $this->sessionService->updateDataUsage($session->id, 250);

        $this->assertEquals('terminated', $session->fresh()->status);
        $this->assertEquals('data_limit_exceeded', $session->fresh()->termination_reason);
    }

    /** @test */
    public function it_can_get_session_statistics()
    {
        $user = User::factory()->create();
        Session::factory()->count(3)->create([
            'user_id' => $user->id,
            'status' => 'terminated',
            'data_used_mb' => 100,
            'started_at' => now()->subDays(5),
            'ended_at' => now()->subDays(5)->addHour(),
        ]);

        $stats = $this->sessionService->getSessionStatistics($user->id);

        $this->assertEquals(3, $stats['total_sessions']);
        $this->assertEquals(300, $stats['total_data_used_mb']);
        $this->assertGreaterThan(0, $stats['average_session_duration_minutes']);
    }

    /** @test */
    public function it_can_expire_old_sessions()
    {
        // Create expired sessions
        $expiredSessions = Session::factory()->count(3)->create([
            'status' => 'active',
            'expires_at' => now()->subHour(),
        ]);

        // Create active sessions
        $activeSessions = Session::factory()->count(2)->create([
            'status' => 'active',
            'expires_at' => now()->addHour(),
        ]);

        $this->mockRouterService
            ->shouldReceive('terminateSession')
            ->times(3)
            ->andReturn(true);

        $expiredCount = $this->sessionService->expireOldSessions();

        $this->assertEquals(3, $expiredCount);
        
        // Check that expired sessions are terminated
        foreach ($expiredSessions as $session) {
            $this->assertEquals('terminated', $session->fresh()->status);
            $this->assertEquals('expired', $session->fresh()->termination_reason);
        }

        // Check that active sessions remain active
        foreach ($activeSessions as $session) {
            $this->assertEquals('active', $session->fresh()->status);
        }
    }

    /** @test */
    public function it_handles_router_communication_failure_gracefully()
    {
        $user = User::factory()->create();
        $plan = Plan::factory()->create();
        $router = Router::factory()->create();

        $this->mockRouterService
            ->shouldReceive('startSession')
            ->once()
            ->andThrow(new \Exception('Router communication failed'));

        $this->expectException(\Exception::class);

        $this->sessionService->startSession($user->id, $plan->id, $router->id, '192.168.1.100');
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
