<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_each_role_can_open_its_own_dashboard(): void
    {
        $this->actingAs($this->user('admin'))->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($this->user('rental'))->get(route('rental.dashboard'))->assertOk();
        $this->actingAs($this->user('fleet'))->get(route('fleet.dashboard'))->assertOk();
        $this->actingAs($this->user('maintenance'))->get(route('maintenance.dashboard'))->assertOk();
        $this->actingAs($this->user('finance'))->get(route('finance.dashboard'))->assertOk();
        $this->actingAs($this->user('customer'))->get(route('portal.dashboard'))->assertOk();
    }

    public function test_roles_cannot_access_other_role_areas(): void
    {
        $this->actingAs($this->user('rental'))->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($this->user('finance'))->get(route('fleet.dashboard'))->assertForbidden();
        $this->actingAs($this->user('fleet'))->get(route('finance.dashboard'))->assertForbidden();
        $this->actingAs($this->user('customer'))->get(route('rental.dashboard'))->assertForbidden();
        $this->actingAs($this->user('customer'))->get(route('reports.revenue'))->assertForbidden();
        $this->actingAs($this->user('admin'))->get(route('portal.dashboard'))->assertForbidden();
    }

    public function test_internal_roles_can_access_reports(): void
    {
        foreach (['admin', 'rental', 'fleet', 'maintenance', 'finance'] as $username) {
            $this->actingAs($this->user($username))->get(route('reports.availability'))->assertOk();
            $this->actingAs($this->user($username))->get(route('reports.tracking'))->assertOk();
        }
    }

    public function test_inactive_user_is_logged_out(): void
    {
        $user = $this->user('rental');
        $user->update(['is_active' => false]);

        $this->actingAs($user)->get(route('rental.dashboard'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    private function user(string $username): User
    {
        return User::where('username', $username)->firstOrFail();
    }
}
