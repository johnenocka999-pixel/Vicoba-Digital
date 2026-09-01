<?php

namespace Tests\Unit;

use App\Models\Group;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RolePermissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_have_multiple_roles(): void
    {
        Role::create(['name' => 'member', 'description' => 'Member']);
        Role::create(['name' => 'treasurer', 'description' => 'Treasurer']);
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('name', 'member')->first());
        $user->roles()->attach(Role::where('name', 'treasurer')->first());
        $this->assertTrue($user->hasRole('member'));
        $this->assertTrue($user->hasRole('treasurer'));
        $this->assertFalse($user->hasRole('secretary'));
    }

    public function test_user_belongs_to_group(): void
    {
        Role::create(['name' => 'member', 'description' => 'Member']);
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('name', 'member')->first());
        $group = Group::create([
            'name' => 'Test Group',
            'contribution_minimum' => 2500,
            'social_fund_amount' => 2000,
            'interest_rate' => 10,
            'status' => 'active',
        ]);
        $group->users()->attach($user->id, [
            'status' => 'active',
            'joined_at' => now(),
            'role_id' => Role::where('name', 'member')->first()->id,
        ]);
        $this->assertTrue($user->groups->contains($group->id));
        $this->assertEquals(1, $user->groups->count());
    }

    public function test_group_has_correct_default_values(): void
    {
        $group = Group::create([
            'name' => 'Test Group',
            'contribution_minimum' => 2500,
            'social_fund_amount' => 2000,
            'interest_rate' => 10,
            'status' => 'active',
        ]);
        $this->assertEquals(2500, $group->contribution_minimum);
        $this->assertEquals(2000, $group->social_fund_amount);
        $this->assertEquals(10, $group->interest_rate);
        $this->assertEquals('active', $group->status);
    }
}
