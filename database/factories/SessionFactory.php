<?php

namespace Database\Factories;

use App\Models\Session;
use App\Models\User;
use App\Models\Plan;
use App\Models\Router;
use Illuminate\Database\Eloquent\Factories\Factory;

class SessionFactory extends Factory
{
    protected $model = Session::class;

    public function definition(): array
    {
        $startedAt = $this->faker->dateTimeBetween('-30 days', 'now');
        $endedAt = $this->faker->boolean(70) ? 
            $this->faker->dateTimeBetween($startedAt, 'now') : null;

        return [
            'user_id' => User::factory(),
            'plan_id' => Plan::factory(),
            'router_id' => Router::factory(),
            'client_ip' => $this->faker->ipv4(),
            'client_mac' => $this->faker->macAddress(),
            'status' => $endedAt ? 'terminated' : 'active',
            'started_at' => $startedAt,
            'ended_at' => $endedAt,
            'expires_at' => $endedAt ? 
                $this->faker->dateTimeBetween($startedAt, $endedAt) :
                $this->faker->dateTimeBetween('now', '+24 hours'),
            'data_used_mb' => $this->faker->numberBetween(10, 2048),
            'termination_reason' => $endedAt ? 
                $this->faker->randomElement(['user_logout', 'expired', 'data_limit_exceeded', 'admin_terminated']) : 
                null,
            'configuration' => [
                'user_agent' => $this->faker->userAgent(),
                'device_type' => $this->faker->randomElement(['mobile', 'desktop', 'tablet']),
                'location' => [
                    'country' => $this->faker->country(),
                    'city' => $this->faker->city(),
                ],
            ],
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
            'ended_at' => null,
            'expires_at' => $this->faker->dateTimeBetween('now', '+24 hours'),
            'termination_reason' => null,
        ]);
    }

    public function terminated(): static
    {
        $startedAt = $this->faker->dateTimeBetween('-30 days', '-1 hour');
        $endedAt = $this->faker->dateTimeBetween($startedAt, 'now');

        return $this->state(fn (array $attributes) => [
            'status' => 'terminated',
            'started_at' => $startedAt,
            'ended_at' => $endedAt,
            'expires_at' => $this->faker->dateTimeBetween($startedAt, $endedAt),
            'termination_reason' => $this->faker->randomElement([
                'user_logout', 'expired', 'data_limit_exceeded', 'admin_terminated'
            ]),
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'terminated',
            'expires_at' => $this->faker->dateTimeBetween('-24 hours', '-1 hour'),
            'termination_reason' => 'expired',
        ]);
    }

    public function forUser(User $user): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => $user->id,
        ]);
    }

    public function forPlan(Plan $plan): static
    {
        return $this->state(fn (array $attributes) => [
            'plan_id' => $plan->id,
        ]);
    }

    public function forRouter(Router $router): static
    {
        return $this->state(fn (array $attributes) => [
            'router_id' => $router->id,
        ]);
    }
}
