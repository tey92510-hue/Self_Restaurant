<?php

namespace Tests\Unit;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Một Role có thể có nhiều User.
     */
    public function test_role_can_have_many_users(): void
    {
        $role = Role::create([
            'name' => 'Admin',
            'description' => 'Quản trị viên hệ thống',
        ]);

        User::factory()->count(2)->create([
            'role_id' => $role->id,
            'is_active' => true,
        ]);

        $this->assertCount(2, $role->users);
    }

    /**
     * Một User thuộc về đúng một Role.
     */
    public function test_user_belongs_to_a_role(): void
    {
        $role = Role::create([
            'name' => 'Chef',
            'description' => 'Đầu bếp nhà hàng',
        ]);

        $user = User::factory()->create([
            'role_id' => $role->id,
            'is_active' => true,
        ]);

        $this->assertEquals($role->id, $user->role->id);
        $this->assertEquals('Chef', $user->role->name);
    }
}
