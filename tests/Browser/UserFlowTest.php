<?php

namespace Tests\Browser;

use App\Models\User;
use App\Models\Plan;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use Illuminate\Foundation\Testing\DatabaseMigrations;

class UserFlowTest extends DuskTestCase
{
    use DatabaseMigrations;

    /** @test */
    public function user_can_complete_registration_flow()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/register')
                    ->assertSee('Create Account')
                    ->type('name', 'John Doe')
                    ->type('email', 'john@example.com')
                    ->type('phone', '+1234567890')
                    ->type('password', 'password123')
                    ->type('password_confirmation', 'password123')
                    ->press('Register')
                    ->waitForLocation('/dashboard')
                    ->assertSee('Welcome, John Doe')
                    ->assertSee('Dashboard');
        });
    }

    /** @test */
    public function user_can_complete_login_flow()
    {
        $user = User::factory()->create([
            'email' => 'john@example.com',
            'password' => bcrypt('password123'),
        ]);

        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->assertSee('Sign In')
                    ->type('email', 'john@example.com')
                    ->type('password', 'password123')
                    ->press('Sign In')
                    ->waitForLocation('/dashboard')
                    ->assertSee('Dashboard')
                    ->assertAuthenticated();
        });
    }

    /** @test */
    public function user_can_view_and_select_plans()
    {
        $plans = Plan::factory()->count(3)->create(['is_active' => true]);
        $user = User::factory()->create();

        $this->browse(function (Browser $browser) use ($user, $plans) {
            $browser->loginAs($user)
                    ->visit('/plans')
                    ->assertSee('Internet Plans')
                    ->assertSeeIn('.plan-card', $plans[0]->name)
                    ->assertSeeIn('.plan-card', '$' . number_format($plans[0]->price, 2))
                    ->click('.plan-card:first-child .select-plan-btn')
                    ->waitForText('Plan Selected')
                    ->assertSee('Proceed to Payment');
        });
    }

    /** @test */
    public function user_can_view_dashboard_with_active_plan()
    {
        $user = User::factory()->create();
        $plan = Plan::factory()->create();
        
        // Assign plan to user
        $user->plans()->attach($plan->id, [
            'activated_at' => now(),
            'expires_at' => now()->addHours(2),
        ]);

        $this->browse(function (Browser $browser) use ($user, $plan) {
            $browser->loginAs($user)
                    ->visit('/dashboard')
                    ->assertSee('Active Plan')
                    ->assertSee($plan->name)
                    ->assertSee('Expires at')
                    ->within('.usage-chart', function ($browser) {
                        $browser->assertVisible('.progress-circle');
                    });
        });
    }

    /** @test */
    public function user_can_navigate_through_main_sections()
    {
        $user = User::factory()->create();

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                    ->visit('/dashboard')
                    ->assertSee('Dashboard')
                    
                    // Navigate to Plans
                    ->clickLink('Plans')
                    ->waitForLocation('/plans')
                    ->assertSee('Internet Plans')
                    
                    // Navigate to Profile
                    ->click('.user-menu-trigger')
                    ->waitFor('.user-menu')
                    ->clickLink('Profile')
                    ->waitForLocation('/profile')
                    ->assertSee('Profile Settings')
                    
                    // Navigate back to Dashboard
                    ->clickLink('Dashboard')
                    ->waitForLocation('/dashboard')
                    ->assertSee('Dashboard');
        });
    }

    /** @test */
    public function user_can_update_profile_information()
    {
        $user = User::factory()->create([
            'name' => 'Original Name',
            'email' => 'original@example.com',
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                    ->visit('/profile')
                    ->assertInputValue('name', 'Original Name')
                    ->assertInputValue('email', 'original@example.com')
                    ->clear('name')
                    ->type('name', 'Updated Name')
                    ->press('Save Changes')
                    ->waitForText('Profile updated successfully')
                    ->assertInputValue('name', 'Updated Name');
        });
    }

    /** @test */
    public function user_can_view_session_history()
    {
        $user = User::factory()->create();
        // Create some session history
        \App\Models\Session::factory()->count(5)->create([
            'user_id' => $user->id,
            'status' => 'terminated',
            'ended_at' => now()->subDays(rand(1, 30)),
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                    ->visit('/sessions')
                    ->assertSee('Session History')
                    ->within('.sessions-table', function ($browser) {
                        $browser->assertSeeIn('tbody tr:first-child', 'terminated');
                    })
                    ->assertSee('Data Used')
                    ->assertSee('Duration');
        });
    }

    /** @test */
    public function user_sees_proper_error_messages_for_invalid_login()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('email', 'invalid@example.com')
                    ->type('password', 'wrongpassword')
                    ->press('Sign In')
                    ->waitForText('These credentials do not match our records')
                    ->assertSee('These credentials do not match our records');
        });
    }

    /** @test */
    public function user_can_logout_successfully()
    {
        $user = User::factory()->create();

        $this->browse(function (Browser $browser) use ($user) {
            $browser->loginAs($user)
                    ->visit('/dashboard')
                    ->assertSee('Dashboard')
                    ->click('.user-menu-trigger')
                    ->waitFor('.user-menu')
                    ->press('Logout')
                    ->waitForLocation('/')
                    ->assertGuest()
                    ->assertSee('Welcome to NetRator');
        });
    }

    /** @test */
    public function responsive_design_works_on_mobile()
    {
        $user = User::factory()->create();

        $this->browse(function (Browser $browser) use ($user) {
            $browser->resize(375, 667) // iPhone 6/7/8 size
                    ->loginAs($user)
                    ->visit('/dashboard')
                    ->assertVisible('.mobile-menu-button')
                    ->click('.mobile-menu-button')
                    ->waitFor('.mobile-menu')
                    ->assertVisible('.mobile-menu')
                    ->within('.mobile-menu', function ($browser) {
                        $browser->assertSeeLink('Dashboard')
                                ->assertSeeLink('Plans')
                                ->assertSeeLink('Profile');
                    });
        });
    }

    /** @test */
    public function plan_selection_shows_loading_states()
    {
        $plan = Plan::factory()->create(['is_active' => true]);
        $user = User::factory()->create();

        $this->browse(function (Browser $browser) use ($user, $plan) {
            $browser->loginAs($user)
                    ->visit('/plans')
                    ->click('.select-plan-btn')
                    ->assertVisible('.loading-spinner')
                    ->waitForText('Plan Selected', 10)
                    ->assertMissing('.loading-spinner');
        });
    }
}
