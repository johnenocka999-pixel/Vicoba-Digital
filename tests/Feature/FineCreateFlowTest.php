<?php

namespace Tests\Feature;

use App\Models\Fine;
use App\Models\Group;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FineCreateFlowTest extends TestCase
{
    use RefreshDatabase;

    protected User $treasurer;

    protected User $member;

    protected Group $group;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'member', 'description' => 'Member']);
        Role::create(['name' => 'treasurer', 'description' => 'Treasurer']);
        $this->treasurer = User::factory()->create(['name' => 'Treasurer User']);
        $this->treasurer->roles()->attach(Role::where('name', 'treasurer')->first());
        $this->member = User::factory()->create(['name' => 'Member User']);
        $this->member->roles()->attach(Role::where('name', 'member')->first());
        $this->group = Group::create([
            'name' => 'Test Group',
            'contribution_minimum' => 2500,
            'social_fund_amount' => 2000,
            'interest_rate' => 10,
            'status' => 'active',
        ]);
        $this->group->users()->attach($this->treasurer->id, [
            'status' => 'active', 'joined_at' => now(),
            'role_id' => Role::where('name', 'treasurer')->first()->id,
        ]);
        $this->group->users()->attach($this->member->id, [
            'status' => 'active', 'joined_at' => now(),
            'role_id' => Role::where('name', 'member')->first()->id,
        ]);
    }

    public function test_treasurer_can_view_fines_page(): void
    {
        $response = $this->actingAs($this->treasurer)->get(route('fines.index'));
        $response->assertStatus(200);
        $response->assertSee('Issue Fine');
    }

    public function test_treasurer_can_create_fine_via_http(): void
    {
        $response = $this->actingAs($this->treasurer)
            ->withHeaders(['Referer' => route('fines.index')])
            ->post(route('fines.store'), [
                'group_id' => $this->group->id,
                'user_id' => $this->member->id,
                'type' => 'late_contribution',
                'amount' => 5000,
                'reason' => 'Late contribution test',
            ]);
        $response->assertRedirect(route('fines.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('fines', [
            'group_id' => $this->group->id,
            'user_id' => $this->member->id,
            'type' => 'late_contribution',
            'amount' => 5000,
            'status' => 'pending',
        ]);
    }

    public function test_create_fine_requires_authentication(): void
    {
        $response = $this->post(route('fines.store'), [
            'group_id' => $this->group->id,
            'user_id' => $this->member->id,
            'type' => 'late_contribution',
            'amount' => 5000,
        ]);
        $response->assertRedirect(route('login'));
    }

    public function test_create_fine_validates_required_fields(): void
    {
        $response = $this->actingAs($this->treasurer)->post(route('fines.store'), []);
        $response->assertSessionHasErrors(['user_id', 'type', 'amount']);
    }

    public function test_create_fine_allows_all_fine_types(): void
    {
        foreach (['late_contribution', 'missed_meeting', 'late_loan'] as $type) {
            $fine = Fine::create([
                'group_id' => $this->group->id,
                'user_id' => $this->member->id,
                'type' => $type,
                'amount' => 1000,
                'status' => 'pending',
            ]);
            $this->assertEquals($type, $fine->type);
            $this->assertDatabaseHas('fines', ['id' => $fine->id, 'type' => $type]);
        }
    }

    public function test_fines_page_shows_only_group_members_in_modal(): void
    {
        $otherGroup = Group::create([
            'name' => 'Other Group',
            'contribution_minimum' => 1000,
            'social_fund_amount' => 500,
            'interest_rate' => 5,
            'status' => 'active',
        ]);
        $otherMember = User::factory()->create(['name' => 'Other Member']);
        $otherMember->roles()->attach(Role::where('name', 'member')->first());
        $otherGroup->users()->attach($otherMember->id, [
            'status' => 'active', 'joined_at' => now(),
            'role_id' => Role::where('name', 'member')->first()->id,
        ]);
        $response = $this->actingAs($this->treasurer)->get(route('fines.index'));
        $response->assertStatus(200);
        $response->assertSee($this->member->name);
        $response->assertDontSee($otherMember->name);
    }
}
