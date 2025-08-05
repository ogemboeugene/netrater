<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'id' => Str::uuid(),
            'name' => 'Admin User',
            'email' => 'admin@netrater.com',
            'phone' => '+1234567890',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'status' => 'active',
        ]);

        // Create test user
        User::create([
            'id' => Str::uuid(),
            'name' => 'Test User',
            'email' => 'test@netrater.com',
            'phone' => '+0987654321',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'status' => 'active',
        ]);
    }
}
