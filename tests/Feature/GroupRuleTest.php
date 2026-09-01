<?php

namespace Tests\Feature;

use App\Models\Group;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class GroupRuleTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $chairperson;
    protected User $member;
    protected Group $group;

    protected function setUp(): void
    {
        parent::setUp();
        Role::create(['name' => 'member']);
        Role::create(['name' => 'chairperson']);

        $this->chairperson = User::factory()->create();
        $this->chairperson->roles()->attach(Role::where('name', 'chairperson')->first());

        $this->member = User::factory()->create();
        $this->member->roles()->attach(Role::where('name', 'member')->first());

        $this->group = Group::create([
            'name' => 'Test Group',
            'contribution_minimum' => 2500,
            'social_fund_amount' => 2000,
            'interest_rate' => 10,
            'status' => 'active',
        ]);

        foreach ([$this->chairperson, $this->member] as $user) {
            $this->group->users()->attach($user->id, [
                'status' => 'active',
                'joined_at' => now(),
                'role_id' => $user->roles->first()->id,
            ]);
        }

        Cache::forget('default_group');
    }

    public function test_chairperson_can_view_rules_page()
    {
        $response = $this->actingAs($this->chairperson)->get(route('admin.groups.rules'));

        $response->assertStatus(200);
        $response->assertSee(__('messages.group_rules'));
    }

    public function test_chairperson_can_edit_rules()
    {
        $response = $this->actingAs($this->chairperson)->get(route('admin.groups.rules.edit'));

        $response->assertStatus(200);
        $response->assertSee(__('messages.edit_rules'));
    }

    public function test_chairperson_can_update_rules()
    {
        $rules = "Rule 1: All members must attend weekly meetings\nRule 2: Contributions are due every Monday\nRule 3: Loan repayment must be completed within 6 months";

        $response = $this->actingAs($this->chairperson)->post(route('admin.groups.rules.update'), [
            'rules' => $rules,
        ]);

        $response->assertRedirect(route('admin.groups.rules'));

        $this->group->refresh();
        $this->assertEquals($rules, $this->group->rules);
    }

    public function test_chairperson_can_clear_rules()
    {
        $this->group->update(['rules' => 'Some old rules']);

        $response = $this->actingAs($this->chairperson)->post(route('admin.groups.rules.update'), [
            'rules' => null,
        ]);

        $response->assertRedirect(route('admin.groups.rules'));

        $this->group->refresh();
        $this->assertNull($this->group->rules);
    }

    public function test_updated_rules_appear_on_rules_page()
    {
        $rules = "Rule 1: Test rule";
        $this->group->update(['rules' => $rules]);

        $response = $this->actingAs($this->chairperson)->get(route('admin.groups.rules'));

        $response->assertStatus(200);
        $response->assertSee('Rule 1: Test rule');
    }

    public function test_member_cannot_access_rules_edit()
    {
        $response = $this->actingAs($this->member)->get(route('admin.groups.rules.edit'));

        $response->assertStatus(403);
    }

    public function test_member_can_view_rules()
    {
        $this->group->update(['rules' => 'Rule 1: Test']);
        $response = $this->actingAs($this->member)->get(route('admin.groups.rules'));

        $response->assertStatus(200);
    }
}
