<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Admin đăng nhập thành công.
     */
    public function test_admin_can_login_successfully(): void
    {
        $role = Role::create([
            'name' => 'Admin',
            'description' => 'Quản trị viên hệ thống',
        ]);

        $user = User::factory()->create([
            'role_id' => $role->id,
            'email' => 'admin@test.com',
            'password' => 'password',
            'is_active' => true,
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@test.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    /**
     * Staff đăng nhập thành công.
     */
    public function test_staff_can_login_successfully(): void
    {
        $role = Role::create([
            'name' => 'Staff',
            'description' => 'Nhân viên nhà hàng',
        ]);

        $user = User::factory()->create([
            'role_id' => $role->id,
            'email' => 'staff@test.com',
            'password' => 'password',
            'is_active' => true,
        ]);

        $response = $this->post('/login', [
            'email' => 'staff@test.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('staff.dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    /**
     * Không cho phép đăng nhập khi sai mật khẩu.
     */
    public function test_user_cannot_login_with_wrong_password(): void
    {
        $role = Role::create([
            'name' => 'Admin',
        ]);

        User::factory()->create([
            'role_id' => $role->id,
            'email' => 'admin@test.com',
            'password' => 'password',
            'is_active' => true,
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'admin@test.com',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    /**
     * Không cho phép tài khoản bị khóa đăng nhập.
     */
    public function test_inactive_user_cannot_login(): void
    {
        $role = Role::create([
            'name' => 'Admin',
        ]);

        User::factory()->create([
            'role_id' => $role->id,
            'email' => 'inactive@test.com',
            'password' => 'password',
            'is_active' => false,
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'inactive@test.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
