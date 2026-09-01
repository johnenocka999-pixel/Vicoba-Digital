<?php

namespace Tests\Feature;

use App\Models\Group;
use App\Models\GroupMember;
use App\Models\Role;
use App\Models\SavingsGoal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SavingsGoalTest extends TestCase
{
    use RefreshDatabase;

    protected User $member;

    protected Group $group;

    protected function setUp(): void
    {
        parent::setUp();
        Role::insert([

            ['name' => 'member', 'description' => 'Member'],
        ]);
        $this->member = User::factory()->create(['is_active' => true]);
        $this->member->roles()->attach(Role::where('name', 'member')->first());
        $this->group = Group::create([
            'name' => 'Test Group', 'description' => 'Test',
            'contribution_minimum' => 1000, 'social_fund_amount' => 500, 'interest_rate' => 10, 'status' => 'active',
        ]);
        GroupMember::create([
            'user_id' => $this->member->id, 'group_id' => $this->group->id,
            'status' => 'active', 'role_id' => Role::where('name', 'member')->first()->id, 'joined_at' => now(),
        ]);
    }

    public function test_member_can_create_savings_goal(): void
    {
        $this->actingAs($this->member);
        $response = $this->post(route('savings-goals.store'), [
            'group_id' => $this->group->id,
            'name' => 'Buy sewing machine',
            'target_amount' => 500000,
        ]);
        $response->assertRedirect(route('savings-goals.index'));
        $this->assertDatabaseHas('savings_goals', [
            'user_id' => $this->member->id,
            'name' => 'Buy sewing machine',
            'target_amount' => 500000,
            'status' => 'active',
        ]);
    }

    public function test_savings_goal_progress_calculation(): void
    {
        $goal = SavingsGoal::create([
            'group_id' => $this->group->id,
            'user_id' => $this->member->id,
            'name' => 'Test Goal',
            'target_amount' => 100000,
            'current_amount' => 25000,
        ]);
        $this->assertEquals(25.0, $goal->progress());
    }

    public function test_savings_goal_list_shows_for_member(): void
    {
        SavingsGoal::create([
            'group_id' => $this->group->id,
            'user_id' => $this->member->id,
            'name' => 'My Goal',
            'target_amount' => 200000,
        ]);
        $this->actingAs($this->member);
        $response = $this->get(route('savings-goals.index'));
        $response->assertStatus(200);
        $response->assertSee('My Goal');
    }

    public function test_member_can_delete_own_goal(): void
    {
        $goal = SavingsGoal::create([
            'group_id' => $this->group->id,
            'user_id' => $this->member->id,
            'name' => 'Delete Me',
            'target_amount' => 100000,
        ]);
        $this->actingAs($this->member);
        $response = $this->delete(route('savings-goals.destroy', $goal));
        $response->assertRedirect(route('savings-goals.index'));
        $this->assertDatabaseMissing('savings_goals', ['id' => $goal->id]);
    }
}
