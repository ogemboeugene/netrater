<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Plan;
use App\Models\Router;
use App\Models\Session;
use App\Models\Voucher;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create roles and permissions
        $this->createRolesAndPermissions();

        // Create admin user
        $admin = User::factory()->create([
            'name' => 'NetRator Admin',
            'email' => 'admin@netrater.com',
            'password' => bcrypt('admin123'),
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('admin');

        // Create operator user
        $operator = User::factory()->create([
            'name' => 'System Operator',
            'email' => 'operator@netrater.com',
            'password' => bcrypt('operator123'),
            'email_verified_at' => now(),
        ]);
        $operator->assignRole('operator');

        // Create demo regular users
        $users = User::factory()->count(50)->create();
        foreach ($users as $user) {
            $user->assignRole('customer');
        }

        // Create routers
        $routers = Router::factory()->count(5)->create();
        
        // Create a specific main router
        $mainRouter = Router::factory()->mikrotik()->create([
            'name' => 'Main Building Router',
            'ip_address' => '192.168.1.1',
            'location' => 'Main Building, Ground Floor',
            'is_active' => true,
        ]);

        // Create internet plans
        $plans = collect([
            [
                'name' => 'Quick Browse - 30min',
                'description' => 'Perfect for quick internet access and browsing',
                'price' => 2.50,
                'duration_minutes' => 30,
                'data_limit_mb' => 256,
                'speed_limit_kbps' => 1024,
                'is_active' => true,
            ],
            [
                'name' => 'Standard - 1 Hour',
                'description' => 'Good for casual browsing and social media',
                'price' => 5.00,
                'duration_minutes' => 60,
                'data_limit_mb' => 512,
                'speed_limit_kbps' => 2048,
                'is_active' => true,
            ],
            [
                'name' => 'Extended - 3 Hours',
                'description' => 'Great for work sessions and video calls',
                'price' => 12.00,
                'duration_minutes' => 180,
                'data_limit_mb' => 1024,
                'speed_limit_kbps' => 4096,
                'is_active' => true,
            ],
            [
                'name' => 'Full Day - 12 Hours',
                'description' => 'All-day access for heavy users',
                'price' => 25.00,
                'duration_minutes' => 720,
                'data_limit_mb' => 4096,
                'speed_limit_kbps' => 8192,
                'is_active' => true,
            ],
            [
                'name' => 'Premium - 24 Hours',
                'description' => 'Premium speed and unlimited data for 24 hours',
                'price' => 45.00,
                'duration_minutes' => 1440,
                'data_limit_mb' => null, // Unlimited
                'speed_limit_kbps' => 16384,
                'is_active' => true,
            ],
            [
                'name' => 'Legacy Plan',
                'description' => 'Old plan no longer available',
                'price' => 8.00,
                'duration_minutes' => 120,
                'data_limit_mb' => 512,
                'speed_limit_kbps' => 1024,
                'is_active' => false,
            ],
        ])->map(function ($planData) {
            return Plan::factory()->create($planData);
        });

        // Create vouchers for some plans
        foreach ($plans->take(3) as $plan) {
            Voucher::factory()->count(10)->create([
                'plan_id' => $plan->id,
                'is_used' => false,
            ]);
        }

        // Create some used vouchers
        Voucher::factory()->count(20)->create([
            'plan_id' => $plans->random()->id,
            'is_used' => true,
            'used_by' => $users->random()->id,
            'used_at' => fake()->dateTimeBetween('-30 days', 'now'),
        ]);

        // Assign plans to some users and create sessions
        foreach ($users->take(30) as $user) {
            $plan = $plans->where('is_active', true)->random();
            
            // Assign plan to user
            $user->plans()->attach($plan->id, [
                'activated_at' => now()->subHours(rand(1, 72)),
                'expires_at' => now()->addHours(rand(1, 24)),
            ]);

            // Create some session history
            Session::factory()->count(rand(1, 5))->create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'router_id' => $routers->random()->id,
                'status' => 'terminated',
            ]);
        }

        // Create some active sessions
        foreach ($users->take(10) as $user) {
            Session::factory()->active()->create([
                'user_id' => $user->id,
                'plan_id' => $plans->where('is_active', true)->random()->id,
                'router_id' => $mainRouter->id,
            ]);
        }

        $this->command->info('Database seeding completed successfully!');
        $this->command->info('Admin credentials: admin@netrater.com / admin123');
        $this->command->info('Operator credentials: operator@netrater.com / operator123');
    }

    /**
     * Create roles and permissions for the system.
     */
    private function createRolesAndPermissions(): void
    {
        // Create permissions
        $permissions = [
            // User management
            'view_users',
            'create_users',
            'edit_users',
            'delete_users',
            
            // Plan management
            'view_plans',
            'create_plans',
            'edit_plans',
            'delete_plans',
            
            // Session management
            'view_sessions',
            'terminate_sessions',
            'view_all_sessions',
            
            // Router management
            'view_routers',
            'create_routers',
            'edit_routers',
            'delete_routers',
            
            // Payment management
            'view_payments',
            'process_refunds',
            'view_financial_reports',
            
            // Voucher management
            'view_vouchers',
            'create_vouchers',
            'delete_vouchers',
            
            // System administration
            'view_admin_dashboard',
            'view_system_logs',
            'manage_system_settings',
            'view_analytics',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $operatorRole = Role::firstOrCreate(['name' => 'operator']);
        $customerRole = Role::firstOrCreate(['name' => 'customer']);

        // Assign permissions to admin (all permissions)
        $adminRole->syncPermissions(Permission::all());

        // Assign permissions to operator (limited permissions)
        $operatorRole->syncPermissions([
            'view_users',
            'edit_users',
            'view_plans',
            'view_sessions',
            'terminate_sessions',
            'view_all_sessions',
            'view_routers',
            'view_payments',
            'view_vouchers',
            'create_vouchers',
            'view_admin_dashboard',
            'view_analytics',
        ]);

        // Customer role has no admin permissions (just basic user access)
    }
}
