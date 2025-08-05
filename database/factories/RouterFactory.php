<?php

namespace Database\Factories;

use App\Models\Router;
use Illuminate\Database\Eloquent\Factories\Factory;

class RouterFactory extends Factory
{
    protected $model = Router::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->company() . ' Router',
            'type' => $this->faker->randomElement(['mikrotik', 'ubiquiti', 'cisco', 'tp-link']),
            'ip_address' => $this->faker->localIpv4(),
            'location' => $this->faker->city() . ', ' . $this->faker->country(),
            'is_active' => $this->faker->boolean(85), // 85% chance of being active
            'last_seen_at' => $this->faker->dateTimeBetween('-1 week', 'now'),
            'configuration' => [
                'port' => $this->faker->numberBetween(8080, 8090),
                'username' => $this->faker->userName(),
                'password' => $this->faker->password(),
                'api_version' => $this->faker->randomElement(['v1', 'v2', 'v3']),
                'max_sessions' => $this->faker->numberBetween(100, 1000),
                'timezone' => $this->faker->timezone(),
                'capabilities' => [
                    'bandwidth_control' => $this->faker->boolean(90),
                    'user_isolation' => $this->faker->boolean(80),
                    'captive_portal' => $this->faker->boolean(95),
                    'vpn_support' => $this->faker->boolean(60),
                ],
            ],
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
            'last_seen_at' => now(),
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
            'last_seen_at' => $this->faker->dateTimeBetween('-1 month', '-1 week'),
        ]);
    }

    public function mikrotik(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'mikrotik',
            'configuration' => array_merge($attributes['configuration'] ?? [], [
                'port' => 8728,
                'api_version' => 'v2',
            ]),
        ]);
    }

    public function ubiquiti(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'ubiquiti',
            'configuration' => array_merge($attributes['configuration'] ?? [], [
                'port' => 8443,
                'api_version' => 'v1',
            ]),
        ]);
    }
}
