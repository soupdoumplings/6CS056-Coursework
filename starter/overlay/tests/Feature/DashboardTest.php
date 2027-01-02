<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_curator_dashboard_shows_only_own_account_and_links(): void
    {
        $curator = User::factory()->create(['name' => 'Private Curator', 'email' => 'private@example.com']);
        User::factory()->create(['name' => 'Other Account', 'email' => 'other@example.com']);

        $this->actingAs($curator)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Private Curator')
            ->assertSee('private@example.com')
            ->assertSee('Explore archive')
            ->assertSee('Open atelier')
            ->assertDontSee('other@example.com')
            ->assertDontSee($curator->password);
    }

    public function test_admin_dashboard_counts_and_paginated_accounts_are_database_backed(): void
    {
        $admin = User::factory()->create(['name' => 'Museum Admin', 'role' => 'admin']);
        $old = User::factory()->create(['email' => 'oldest@example.com', 'created_at' => now()->subYears(2)]);
        User::factory()->count(10)->create(['role' => 'curator']);

        $r = $this->actingAs($admin)->get(route('admin.dashboard'));
        $r->assertOk()->assertViewHas('totalUsers', 12)->assertViewHas('curatorCount', 11)
            ->assertViewHas('adminCount', 1)->assertSee('Registered accounts')
            ->assertDontSee('oldest@example.com')
            ->assertDontSee($admin->password)
            ->assertSee('Page 1 of 2');
        $this->get(route('admin.dashboard', ['page' => 2]))
            ->assertOk()->assertSee('oldest@example.com')->assertSee('Page 2 of 2')
            ->assertDontSee($old->password);
    }

    public function test_curator_cannot_read_admin_account_directory(): void
    {
        $curator = User::factory()->create(['role' => 'curator']);
        $other = User::factory()->create(['email' => 'hidden@example.com']);
        $this->actingAs($curator)->get(route('admin.dashboard'))
            ->assertForbidden()->assertDontSee($other->email);
    }

    public function test_database_check_matches_the_configured_test_driver(): void
    {
        if (config('database.default') === 'mysql') {
            $this->artisan('aurea:check-database')
                ->expectsOutput('MySQL connection and authentication schema are ready.')
                ->assertSuccessful();
        } else {
            $this->artisan('aurea:check-database')
                ->expectsOutput('Configure a MySQL connection in .env, then run php artisan config:clear.')
                ->assertFailed();
        }
    }
}
