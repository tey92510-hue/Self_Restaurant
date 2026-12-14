<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect(route('login'));
    }

    public function test_staff_cannot_access_admin_dashboard(): void
    {
        $role = Role::create(['name' => 'Staff']);

        $user = User::factory()->create([
            'role_id' => $role->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get('/admin/dashboard');

        $response->assertForbidden();
    }

    public function test_chef_cannot_access_admin_dashboard(): void
    {
        $role = Role::create(['name' => 'Chef']);

        $user = User::factory()->create([
            'role_id' => $role->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get('/admin/dashboard');

        $response->assertForbidden();
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $role = Role::create(['name' => 'Admin']);

        $user = User::factory()->create([
            'role_id' => $role->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get('/admin/dashboard');

        $response->assertOk();
    }

    public function test_staff_can_access_staff_dashboard(): void
    {
        $role = Role::create(['name' => 'Staff']);

        $user = User::factory()->create([
            'role_id' => $role->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get('/staff/dashboard');

        $response->assertOk();
    }

    public function test_chef_can_access_chef_dashboard(): void
    {
        $role = Role::create(['name' => 'Chef']);

        $user = User::factory()->create([
            'role_id' => $role->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get('/chef/dashboard');

        $response->assertOk();
    }

    public function test_staff_cannot_access_chef_dashboard(): void
    {
        $role = Role::create(['name' => 'Staff']);

        $user = User::factory()->create([
            'role_id' => $role->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get('/chef/dashboard');

        $response->assertForbidden();
    }

    public function test_chef_cannot_access_staff_dashboard(): void
    {
        $role = Role::create(['name' => 'Chef']);

        $user = User::factory()->create([
            'role_id' => $role->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get('/staff/dashboard');

        $response->assertForbidden();
    }

    public function test_inactive_staff_cannot_access_staff_dashboard(): void
    {
        $role = Role::create(['name' => 'Staff']);

        $user = User::factory()->create([
            'role_id' => $role->id,
            'is_active' => false,
        ]);

        $response = $this->actingAs($user)->get('/staff/dashboard');

        $response->assertRedirect(route('login'));

        $this->assertGuest();
    }
    public function test_inactive_chef_cannot_access_chef_dashboard(): void
{
    $role = Role::create(['name' => 'Chef']);

    $user = User::factory()->create([
        'role_id' => $role->id,
        'is_active' => false,
    ]);

    $response = $this->actingAs($user)->get('/chef/dashboard');

    $response->assertRedirect(route('login'));

    $this->assertGuest();
}
public function test_guest_cannot_access_staff_dashboard(): void
{
    $response = $this->get('/staff/dashboard');

    $response->assertRedirect(route('login'));
}

public function test_guest_cannot_access_chef_dashboard(): void
{
    $response = $this->get('/chef/dashboard');

    $response->assertRedirect(route('login'));
}

}
