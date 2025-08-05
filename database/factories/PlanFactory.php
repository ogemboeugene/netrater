<?php

namespace Database\Factories;

use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;

class PlanFactory extends Factory
{
    protected $model = Plan::class;

    public function definition(): array
    {
        $durations = [30, 60, 120, 180, 360, 720, 1440]; // minutes
        $dataLimits = [256, 512, 1024, 2048, 4096, 8192]; // MB
        $speedLimits = [512, 1024, 2048, 4096, 8192]; // kbps

        return [
            'name' => $this->faker->randomElement([
                'Basic Plan',
                'Standard Plan',
                'Premium Plan',
                'Ultra Plan',
                'Express Plan',
                'Power Plan',
            ]) . ' ' . $this->faker->randomNumber(2),
            'description' => $this->faker->sentence(8),
            'price' => $this->faker->randomFloat(2, 1, 100),
            'duration_minutes' => $this->faker->randomElement($durations),
            'data_limit_mb' => $this->faker->randomElement($dataLimits),
            'speed_limit_kbps' => $this->faker->randomElement($speedLimits),
            'is_active' => $this->faker->boolean(80), // 80% chance of being active
            'configuration' => [
                'auto_renew' => $this->faker->boolean(30),
                'trial_period_days' => $this->faker->randomElement([0, 3, 7, 14]),
                'max_concurrent_sessions' => $this->faker->numberBetween(1, 5),
            ],
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    public function premium(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Premium Plan',
            'price' => $this->faker->randomFloat(2, 50, 200),
            'duration_minutes' => 1440, // 24 hours
            'data_limit_mb' => 8192, // 8GB
            'speed_limit_kbps' => 8192, // 8 Mbps
        ]);
    }

    public function basic(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Basic Plan',
            'price' => $this->faker->randomFloat(2, 1, 10),
            'duration_minutes' => 60, // 1 hour
            'data_limit_mb' => 512, // 512MB
            'speed_limit_kbps' => 1024, // 1 Mbps
        ]);
    }
}
